<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\GatewayWebhookEvent;
use App\Models\InventoryHold;
use App\Models\PaymentAttempt;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RazorpayService
{
    protected InventoryService $inventoryService;
    protected TicketService $ticketService;

    public function __construct(InventoryService $inventoryService, TicketService $ticketService)
    {
        $this->inventoryService = $inventoryService;
        $this->ticketService = $ticketService;
    }

    /**
     * Create or reuse an active booking payment attempt for the approved BharatPe QR.
     */
    public function createPaymentAttempt(Booking $booking): PaymentAttempt
    {
        return DB::transaction(function () use ($booking) {
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            $payload = config('booking-payment.payload');

            return $lockedBooking->paymentAttempts()
                ->whereIn('status', [PaymentAttempt::STATUS_CREATED, PaymentAttempt::STATUS_AWAITING_PAYMENT])
                ->where('expires_at', '>', Carbon::now())
                ->firstOrCreate([
                    'provider' => 'bharatpe',
                    'qr_payload' => $payload,
                ], [
                    'amount_paise' => $lockedBooking->total_amount_paise,
                    'currency' => 'INR',
                    'method' => 'upi_qr',
                    'status' => PaymentAttempt::STATUS_AWAITING_PAYMENT,
                    'expires_at' => $lockedBooking->hold_expires_at,
                ]);
        });
    }

    /**
     * Generate SVG QR code for the UPI payment payload.
     */
    public function generatePaymentQrSvg(PaymentAttempt $paymentAttempt, int $size = 280): string
    {
        return $this->generateQrSvgFromPayload($paymentAttempt->qr_payload, $size);
    }

    /**
     * Generate SVG QR code for any UPI or ticket payload string.
     */
    public function generateQrSvgFromPayload(string $payload, int $size = 280): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, 1),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        return $writer->writeString($payload);
    }

    /**
     * Verify the raw webhook signature using HMAC-SHA256 with constant-time equality check.
     */
    public function verifyWebhookSignature(string $rawBody, ?string $signature): bool
    {
        if (empty($signature)) {
            return false;
        }

        $secret = config('services.razorpay.webhook_secret');
        if (empty($secret)) {
            return false;
        }

        $expected = hash_hmac('sha256', $rawBody, $secret);
        return hash_equals($expected, $signature);
    }

    /**
     * Idempotently process incoming Razorpay webhooks with deduplication and state verification.
     */
    public function handleWebhook(
        string $providerEventId,
        string $eventType,
        array $payload,
        string $rawBody,
        ?string $signature
    ): array {
        // 1. Verify cryptographic signature
        if (!$this->verifyWebhookSignature($rawBody, $signature)) {
            AuditLog::log(
                action: 'WEBHOOK_SIGNATURE_FAILED',
                targetType: 'GatewayWebhookEvent',
                newValues: ['provider_event_id' => $providerEventId, 'event_type' => $eventType]
            );
            return [
                'status' => 'error',
                'code' => 400,
                'message' => 'Invalid webhook signature',
            ];
        }

        // 2. Deduplicate using gateway_webhook_events table
        $webhookRecord = GatewayWebhookEvent::firstOrCreate(
            ['provider_event_id' => $providerEventId],
            [
                'provider' => 'razorpay',
                'event_type' => $eventType,
                'raw_payload' => $rawBody,
                'signature' => $signature,
                'processing_status' => GatewayWebhookEvent::STATUS_PENDING,
            ]
        );

        if ($webhookRecord->processing_status === GatewayWebhookEvent::STATUS_PROCESSED) {
            return [
                'status' => 'duplicate',
                'code' => 200,
                'message' => 'Webhook event already processed',
            ];
        }

        // 3. Process capture / payment credit events
        if (in_array($eventType, ['payment.captured', 'qr_code.credited', 'order.paid'], true)) {
            return $this->processPaymentSuccess($webhookRecord, $payload);
        }

        if ($eventType === 'payment.failed') {
            return $this->processPaymentFailure($webhookRecord, $payload);
        }

        $webhookRecord->update([
            'processing_status' => GatewayWebhookEvent::STATUS_PROCESSED,
            'processed_at' => Carbon::now(),
        ]);

        return [
            'status' => 'ignored',
            'code' => 200,
            'message' => "Event type {$eventType} ignored",
        ];
    }

    protected function processPaymentSuccess(GatewayWebhookEvent $webhookRecord, array $payload): array
    {
        $entity = $payload['payload']['payment']['entity']
            ?? $payload['payload']['qr_code']['entity']
            ?? [];

        $bookingRef = $entity['notes']['booking_reference']
            ?? $entity['description']
            ?? null;

        // Attempt lookup by notes or provider IDs
        $booking = null;
        if ($bookingRef) {
            $booking = Booking::where('booking_reference', $bookingRef)->first();
        }

        $providerIdentifiers = array_filter([
            'provider_payment_id' => $entity['id'] ?? null,
            'provider_order_id' => $entity['order_id'] ?? null,
            'provider_qr_id' => $entity['qr_code_id'] ?? null,
        ]);
        if (!$booking && $providerIdentifiers !== []) {
            $paymentAttempt = PaymentAttempt::where('provider', 'razorpay')
                ->where(function ($query) use ($providerIdentifiers) {
                    foreach ($providerIdentifiers as $column => $value) {
                        $query->orWhere($column, $value);
                    }
                })->first();
            $booking = $paymentAttempt?->booking;
        }

        if (!$booking) {
            $webhookRecord->update([
                'processing_status' => GatewayWebhookEvent::STATUS_FAILED,
                'error_message' => 'Associated booking reference could not be resolved from payload.',
            ]);

            return [
                'status' => 'error',
                'code' => 422,
                'message' => 'Unresolvable booking reference',
            ];
        }

        return DB::transaction(function () use ($webhookRecord, $booking, $entity) {
            // Lock booking for update
            $booking = Booking::where('id', $booking->id)->lockForUpdate()->first();

            // Idempotent: If already confirmed, mark webhook processed and exit
            if ($booking->status === Booking::STATUS_CONFIRMED) {
                $webhookRecord->update([
                    'processing_status' => GatewayWebhookEvent::STATUS_PROCESSED,
                    'processed_at' => Carbon::now(),
                ]);

                return [
                    'status' => 'already_confirmed',
                    'code' => 200,
                    'message' => 'Booking was already confirmed',
                ];
            }

            $amountReceived = (int) ($entity['amount'] ?? 0);
            $currency = $entity['currency'] ?? 'INR';

            // Amount and Currency Integrity Check
            if ($amountReceived !== $booking->total_amount_paise || $currency !== 'INR') {
                $booking->update([
                    'status' => Booking::STATUS_RECONCILIATION_REQUIRED,
                ]);

                $webhookRecord->update([
                    'processing_status' => GatewayWebhookEvent::STATUS_FAILED,
                    'error_message' => "Amount mismatch: expected {$booking->total_amount_paise}, received {$amountReceived}",
                ]);

                AuditLog::log(
                    action: 'PAYMENT_AMOUNT_MISMATCH',
                    targetType: 'Booking',
                    targetId: $booking->id,
                    newValues: ['expected' => $booking->total_amount_paise, 'received' => $amountReceived]
                );

                return [
                    'status' => 'reconciliation_required',
                    'code' => 200,
                    'message' => 'Amount mismatch routed to reconciliation',
                ];
            }

            // Check if hold has expired (Late payment arrival) for attending bookings
            if ($booking->is_attending && ($booking->status === Booking::STATUS_HOLD_EXPIRED || ($booking->hold_expires_at && $booking->hold_expires_at->isPast()))) {
                $bookingItems = $booking->items()->orderBy('ticket_category_id')->get();
                $capacityExhausted = false;

                foreach ($bookingItems as $bookingItem) {
                    $category = $bookingItem->category()->lockForUpdate()->first();
                    if ($category && $this->inventoryService->getAvailableCapacity($category) < $bookingItem->quantity) {
                        $capacityExhausted = true;
                        break;
                    }
                }

                if (!$capacityExhausted && $booking->event) {
                    $totalNeeded = (int) $bookingItems->sum('quantity');
                    if ($this->inventoryService->getGlobalRemainingCapacity($booking->event) < $totalNeeded) {
                        $capacityExhausted = true;
                    }
                }

                if ($capacityExhausted) {
                    // CAPACITY EXHAUSTED: ROUTE TO RECONCILIATION - NEVER OVERSELL 451ST SEAT!
                    $booking->update([
                        'status' => Booking::STATUS_RECONCILIATION_REQUIRED,
                    ]);

                    $paymentAttempt = $booking->paymentAttempts()->latest()->first();
                    $paymentAttempt?->update([
                        'status' => PaymentAttempt::STATUS_RECONCILIATION_REQUIRED,
                        'provider_payment_id' => $entity['id'] ?? null,
                    ]);

                    $webhookRecord->update([
                        'processing_status' => GatewayWebhookEvent::STATUS_PROCESSED,
                        'processed_at' => Carbon::now(),
                        'error_message' => 'Payment received after hold expiry and category is full. Requires manual refund/reassignment.',
                    ]);

                    AuditLog::log(
                        action: 'LATE_PAYMENT_CAPACITY_EXHAUSTED',
                        targetType: 'Booking',
                        targetId: $booking->id,
                        newValues: ['reason' => 'Late payment arrived after stock was reallocated. Reconcile required.']
                    );

                    return [
                        'status' => 'reconciliation_required',
                        'code' => 200,
                        'message' => 'Late payment with exhausted capacity routed to reconciliation',
                    ];
                }
            }

            // Valid payment: Verify payment, Confirm booking, and issue QR Entry Passes
            $now = Carbon::now();
            $booking->update([
                'status' => Booking::STATUS_CONFIRMED,
                'payment_submitted_at' => $booking->payment_submitted_at ?? $now,
                'payment_verified_at' => $now,
                'confirmed_at' => $now,
                'verified_by_user_id' => $booking->verified_by_user_id ?? auth()->id(),
            ]);

            // Update Payment Attempt
            $paymentAttempt = $booking->paymentAttempts()->latest()->first();
            if ($paymentAttempt) {
                $paymentAttempt->update([
                    'status' => PaymentAttempt::STATUS_CAPTURED,
                    'provider_payment_id' => $entity['id'] ?? $paymentAttempt->provider_payment_id,
                    'captured_at' => Carbon::now(),
                ]);
            }

            // Convert hold to permanent allocation
            InventoryHold::where('booking_id', $booking->id)->update([
                'status' => InventoryHold::STATUS_CONVERTED,
            ]);

            // Issue Tickets via TicketService
            $this->ticketService->issueTicketsForBooking($booking);

            $webhookRecord->update([
                'processing_status' => GatewayWebhookEvent::STATUS_PROCESSED,
                'processed_at' => Carbon::now(),
            ]);

            AuditLog::log(
                action: 'PAYMENT_VERIFIED_CONFIRMED',
                targetType: 'Booking',
                targetId: $booking->id,
                newValues: [
                    'payment_id' => $entity['id'] ?? null,
                    'amount_paise' => $amountReceived,
                ]
            );

            return [
                'status' => 'confirmed',
                'code' => 200,
                'message' => 'Payment verified and tickets issued',
            ];
        });
    }

    protected function processPaymentFailure(GatewayWebhookEvent $webhookRecord, array $payload): array
    {
        $entity = $payload['payload']['payment']['entity'] ?? [];
        $bookingRef = $entity['notes']['booking_reference'] ?? null;

        if ($bookingRef) {
            $booking = Booking::where('booking_reference', $bookingRef)->first();
            if ($booking && in_array($booking->status, [Booking::STATUS_REQUEST_SUBMITTED, Booking::STATUS_PAYMENT_PENDING, Booking::STATUS_PAYMENT_SUBMITTED], true)) {
                $booking->update([
                    'status' => Booking::STATUS_PAYMENT_FAILED,
                    'cancellation_reason' => $entity['error_description'] ?? 'Payment declined by gateway/bank',
                ]);
            }
        }

        $webhookRecord->update([
            'processing_status' => GatewayWebhookEvent::STATUS_PROCESSED,
            'processed_at' => Carbon::now(),
        ]);

        return [
            'status' => 'failed_recorded',
            'code' => 200,
            'message' => 'Payment failure recorded',
        ];
    }
}
