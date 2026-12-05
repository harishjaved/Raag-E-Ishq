<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\EventSetting;
use App\Models\InventoryHold;
use App\Models\PaymentAttempt;
use App\Services\InventoryService;
use App\Services\PaymentScreenshotService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(
        string $reference,
        RazorpayService $razorpayService,
        InventoryService $inventoryService,
        PaymentScreenshotService $screenshotService
    ): View|RedirectResponse {
        $inventoryService->releaseExpiredHolds();

        $booking = Booking::with(['items.category', 'contact', 'tickets'])
            ->where('booking_reference', $reference)
            ->first();

        if (!$booking) {
            return redirect()->route('event.show')->withErrors([
                'quantity' => "Booking reference '{$reference}' not found or has expired. Please select your seats below to submit a new reservation request."
            ]);
        }

        if ($booking->isConfirmed()) {
            return redirect()->route('booking.confirmed', ['reference' => $reference]);
        }

        $holdMinutes = max(1, (int) EventSetting::get('hold_duration_minutes', 30));

        if ($booking->status === Booking::STATUS_HOLD_EXPIRED) {
            return redirect()->route('event.show')->withErrors([
                'quantity' => "Your {$holdMinutes}-minute seat hold for {$booking->booking_reference} expired before payment was completed. Released seats have returned to availability; please submit a fresh reservation below."
            ]);
        }

        $paymentAttempt = $razorpayService->createPaymentAttempt($booking);
        $qrSvg = $razorpayService->generatePaymentQrSvg($paymentAttempt);

        $remainingSeconds = $booking->hold_expires_at
            ? max(0, (int) Carbon::now()->diffInSeconds($booking->hold_expires_at, false))
            : ($holdMinutes * 60);

        $rupeesFormatted = $booking->total_amount_paise % 100 === 0
            ? number_format($booking->total_amount_paise / 100, 0)
            : number_format($booking->total_amount_paise / 100, 2);

        $itemsSummary = $booking->items->map(function ($item) {
            $seats = is_array($item->seat_codes) && !empty($item->seat_codes)
                ? ' (' . implode(', ', $item->seat_codes) . ')'
                : '';

            return ($item->category?->name ?? 'Ticket') . ' × ' . $item->quantity . $seats;
        })->implode(', ');

        $whatsappDeskPhone = preg_replace('/[^0-9]/', '', (string) config('services.razorpay.whatsapp_desk', '919895126810'));
        if (strlen($whatsappDeskPhone) === 10) {
            $whatsappDeskPhone = '91' . $whatsappDeskPhone;
        }

        $whatsappScreenshotUrl = $screenshotService->buildPaymentScreenshotWhatsAppUrl(
            reference: $booking->booking_reference,
            payerName: $booking->contact?->full_name ?? 'Guest',
            formattedAmount: '₹' . $rupeesFormatted,
            utr: $booking->utr_reference,
            summaryLabel: $itemsSummary ?: ($booking->is_attending ? 'Concert Seats' : 'Cause Supporter'),
            statusUrl: route('booking.payment', ['reference' => $booking->booking_reference]),
            deskPhone: $whatsappDeskPhone
        );

        return view('public.payment', [
            'booking' => $booking,
            'paymentAttempt' => $paymentAttempt,
            'qrSvg' => $qrSvg,
            'remainingSeconds' => $remainingSeconds,
            'holdMinutes' => $holdMinutes,
            'rupeesFormatted' => $rupeesFormatted,
            'itemsSummary' => $itemsSummary ?: ($booking->is_attending ? 'Concert Seats' : 'Cause Supporter'),
            'whatsappDeskPhone' => $whatsappDeskPhone,
            'whatsappScreenshotUrl' => $whatsappScreenshotUrl,
            'upiVpa' => config('services.razorpay.merchant_vpa', 'mujammilibrahim007@okhdfcbank'),
            'upiPayee' => config('services.razorpay.merchant_name', 'Joygivers Event Desk'),
        ]);
    }

    public function submitPaymentProof(
        Request $request,
        string $reference,
        InventoryService $inventoryService,
        PaymentScreenshotService $screenshotService
    ): RedirectResponse|JsonResponse {
        $inventoryService->releaseExpiredHolds();

        $validated = $request->validate([
            'utr_reference' => ['required_without_all:payment_screenshot,payment_screenshot_data_client', 'nullable', 'string', 'min:6', 'max:35', 'regex:/^[A-Za-z0-9\-_]+$/'],
            'payment_screenshot_reference' => ['nullable', 'string', 'max:80'],
            'payment_screenshot' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'payment_screenshot_data_client' => ['nullable', 'string', 'max:2200000'],
            'payment_screenshot_name_client' => ['nullable', 'string', 'max:160'],
        ], [
            'utr_reference.min' => 'UTR / Transaction Reference must be at least 6 characters.',
            'utr_reference.max' => 'UTR / Transaction Reference must not exceed 35 characters.',
            'utr_reference.regex' => 'UTR / Transaction Reference can only contain letters, numbers, hyphens (-), or underscores (_).',
            'payment_screenshot_reference.max' => 'Payment App / Note must not exceed 80 characters.',
        ]);

        $booking = Booking::where('booking_reference', $reference)->firstOrFail();

        if ($booking->isConfirmed()) {
            return redirect()->route('booking.confirmed', ['reference' => $reference]);
        }

        if ($booking->status === Booking::STATUS_HOLD_EXPIRED || $booking->status === Booking::STATUS_CANCELLED) {
            return redirect()->route('event.show')->withErrors([
                'quantity' => "This reservation ({$booking->booking_reference}) has expired or been cancelled. Please place a new reservation request."
            ]);
        }

        $encodedScreenshot = null;
        if ($request->hasFile('payment_screenshot')) {
            $encodedScreenshot = $screenshotService->encodeUploadedScreenshot($request->file('payment_screenshot'));
        } elseif (! empty($validated['payment_screenshot_data_client'])) {
            $encodedScreenshot = $screenshotService->encodeClientDataUri(
                $validated['payment_screenshot_data_client'],
                $validated['payment_screenshot_name_client'] ?? null
            );
        }

        $rawUtr = trim(strip_tags((string) ($validated['utr_reference'] ?? '')));
        $utr = $rawUtr !== ''
            ? $rawUtr
            : ($booking->utr_reference ?: 'SCREENSHOT-' . substr(strtoupper(md5($booking->booking_reference . microtime(true))), 0, 8));

        $screenshotRef = !empty($validated['payment_screenshot_reference'])
            ? trim(strip_tags((string) $validated['payment_screenshot_reference']))
            : ($encodedScreenshot ? ('Uploaded: ' . $encodedScreenshot['name']) : $booking->payment_screenshot_reference);

        $oldStatus = $booking->status;
        // Extend hold while payment proof is under manual verification so held seats are never released back to pool
        $verificationHoldUntil = Carbon::now()->addHours(24);
        $effectiveHoldUntil = $booking->hold_expires_at && $booking->hold_expires_at->greaterThan($verificationHoldUntil)
            ? $booking->hold_expires_at
            : $verificationHoldUntil;

        $updatePayload = [
            'status' => Booking::STATUS_PAYMENT_SUBMITTED,
            'utr_reference' => $utr,
            'payment_screenshot_reference' => $screenshotRef,
            'payment_submitted_at' => $booking->payment_submitted_at ?? Carbon::now(),
            'hold_expires_at' => $effectiveHoldUntil,
        ];
        if ($encodedScreenshot !== null) {
            $updatePayload['payment_screenshot_data'] = $encodedScreenshot['data'];
            $updatePayload['payment_screenshot_name'] = $encodedScreenshot['name'];
        }

        $booking->update($updatePayload);

        InventoryHold::where('booking_id', $booking->id)
            ->where('status', InventoryHold::STATUS_ACTIVE)
            ->update(['expires_at' => $effectiveHoldUntil]);

        $paymentAttempt = $booking->paymentAttempts()->latest()->first();
        if ($paymentAttempt) {
            $paymentAttempt->update([
                'provider_payment_id' => $utr,
                'status' => PaymentAttempt::STATUS_AWAITING_PAYMENT,
            ]);
        }

        AuditLog::log(
            action: 'PAYMENT_PROOF_SUBMITTED',
            targetType: 'Booking',
            targetId: $booking->id,
            oldValues: ['status' => $oldStatus],
            newValues: [
                'status' => Booking::STATUS_PAYMENT_SUBMITTED,
                'booking_reference' => $booking->booking_reference,
                'utr_reference' => $utr,
                'payment_screenshot_reference' => $screenshotRef,
                'has_screenshot' => (bool) ($encodedScreenshot || $booking->payment_screenshot_data),
            ]
        );

        $msg = $encodedScreenshot
            ? "Payment proof (UTR: {$utr}) & screenshot uploaded! Our finance desk will verify and issue your QR Entry Passes shortly."
            : "Payment proof (UTR: {$utr}) submitted! Our finance desk is verifying payment before confirming and issuing your QR Entry Passes.";

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'booking_status' => $booking->status,
                'utr_reference' => $utr,
                'screenshot_uploaded' => (bool) $booking->payment_screenshot_data,
                'screenshot_data' => $booking->payment_screenshot_data,
                'screenshot_name' => $booking->payment_screenshot_name,
                'message' => $msg,
            ]);
        }

        return back()->with('success', $msg);
    }

    public function status(string $reference, InventoryService $inventoryService): JsonResponse
    {
        $inventoryService->releaseExpiredHolds();

        $booking = Booking::where('booking_reference', $reference)->firstOrFail();
        $remainingSeconds = $booking->hold_expires_at
            ? max(0, (int) Carbon::now()->diffInSeconds($booking->hold_expires_at, false))
            : 0;

        return response()->json([
            'booking_reference' => $booking->booking_reference,
            'status' => $booking->status,
            'confirmed' => $booking->isConfirmed(),
            'payment_submitted' => $booking->isPaymentSubmitted(),
            'hold_expired' => $booking->status === Booking::STATUS_HOLD_EXPIRED,
            'reconciliation' => $booking->status === Booking::STATUS_RECONCILIATION_REQUIRED,
            'remaining_seconds' => $remainingSeconds,
            'utr_reference' => $booking->utr_reference,
        ]);
    }

    public function simulatePayment(string $reference, RazorpayService $razorpayService, \App\Services\TicketService $ticketService): RedirectResponse|JsonResponse
    {
        if (config('services.razorpay.live_payments_enabled') || config('app.env') === 'production') {
            abort(403, 'Payment simulation is strictly forbidden when live payments are active.');
        }

        $booking = Booking::with(['items.category', 'contact'])->where('booking_reference', $reference)->firstOrFail();

        if ($booking->isConfirmed()) {
            return redirect()->route('booking.confirmed', ['reference' => $reference]);
        }

        $providerEventId = 'evt_sim_' . \Illuminate\Support\Str::random(16);
        $paymentId = 'pay_sim_' . \Illuminate\Support\Str::random(14);
        $payload = [
            'event' => 'payment.captured',
            'payload' => [
                'payment' => [
                    'entity' => [
                        'id' => $paymentId,
                        'amount' => $booking->total_amount_paise,
                        'currency' => 'INR',
                        'status' => 'captured',
                        'notes' => ['booking_reference' => $booking->booking_reference],
                        'method' => 'upi',
                    ],
                ],
            ],
        ];

        $rawBody = json_encode($payload);
        $secret = config('services.razorpay.webhook_secret') ?: 'whsec_test_dummy';
        config(['services.razorpay.webhook_secret' => $secret]);
        $signature = hash_hmac('sha256', $rawBody, $secret);

        $razorpayService->handleWebhook($providerEventId, 'payment.captured', $payload, $rawBody, $signature);

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'redirect' => route('booking.confirmed', ['reference' => $reference])]);
        }

        return redirect()->route('booking.confirmed', ['reference' => $reference]);
    }
}
