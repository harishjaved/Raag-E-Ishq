<?php

namespace App\Services;

use App\Exceptions\OutOfStockException;
use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Contact;
use App\Models\Donation;
use App\Models\Event;
use App\Models\EventSetting;
use App\Models\InventoryHold;
use App\Models\PaymentAttempt;
use App\Models\Ticket;
use App\Models\TicketAllocation;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventoryService
{
    public function __construct(
        protected ?HallLayoutService $hallLayoutService = null
    ) {
        $this->hallLayoutService = $hallLayoutService ?? app(HallLayoutService::class);
    }
    /**
     * Compute real-time remaining capacity for a specific category within a transaction or snapshot.
     */
    public function getAvailableCapacity(TicketCategory $category): int
    {
        $issuedCount = Ticket::where('ticket_category_id', $category->id)
            ->whereHas('booking', fn ($q) => $q->where('is_attending', true))
            ->whereIn('status', [Ticket::STATUS_ISSUED, Ticket::STATUS_CHECKED_IN])
            ->count();

        $activeHoldsCount = InventoryHold::where('ticket_category_id', $category->id)
            ->whereHas('booking', fn ($q) => $q->where('is_attending', true))
            ->where('status', InventoryHold::STATUS_ACTIVE)
            ->where('expires_at', '>', Carbon::now())
            ->sum('quantity');

        $allocationsCount = TicketAllocation::where('ticket_category_id', $category->id)
            ->whereNull('booking_id')
            ->sum('quantity');

        $allocatedTotal = $issuedCount + $activeHoldsCount + $allocationsCount;
        $remaining = $category->capacity - $allocatedTotal;

        return max(0, $remaining);
    }

    /**
     * Compute real-time global remaining capacity across the entire 450 capacity pool.
     */
    public function getGlobalRemainingCapacity(Event $event): int
    {
        $categoryIds = $event->categories()->pluck('id');

        $issuedCount = Ticket::whereIn('ticket_category_id', $categoryIds)
            ->whereHas('booking', fn ($q) => $q->where('is_attending', true))
            ->whereIn('status', [Ticket::STATUS_ISSUED, Ticket::STATUS_CHECKED_IN])
            ->count();

        $activeHoldsCount = InventoryHold::whereIn('ticket_category_id', $categoryIds)
            ->whereHas('booking', fn ($q) => $q->where('is_attending', true))
            ->where('status', InventoryHold::STATUS_ACTIVE)
            ->where('expires_at', '>', Carbon::now())
            ->sum('quantity');

        $allocationsCount = TicketAllocation::whereIn('ticket_category_id', $categoryIds)
            ->whereNull('booking_id')
            ->sum('quantity');

        $totalAllocated = $issuedCount + $activeHoldsCount + $allocationsCount;
        $remaining = $event->total_capacity - $totalAllocated;

        return max(0, $remaining);
    }

    /**
     * Fetch batched inventory counts per category and global remaining capacity.
     *
     * @return array{
     *     per_category: array<int, array{issued: int, active_holds: int, unlinked_allocations: int, available: int}>,
     *     global_remaining: int,
     *     total_allocated: int
     * }
     */
    public function getEventInventorySnapshot(Event $event): array
    {
        $categories = $event->relationLoaded('categories')
            ? $event->categories
            : $event->categories()->orderBy('display_order')->get();

        $allCategoryIds = $event->categories()->pluck('id');
        if ($allCategoryIds->isEmpty()) {
            return [
                'per_category' => [],
                'global_remaining' => (int) $event->total_capacity,
                'total_allocated' => 0,
            ];
        }

        $now = Carbon::now();

        $issuedByCat = Ticket::query()
            ->selectRaw('ticket_category_id, COUNT(*) as total')
            ->whereIn('ticket_category_id', $allCategoryIds)
            ->whereHas('booking', fn ($q) => $q->where('is_attending', true))
            ->whereIn('status', [Ticket::STATUS_ISSUED, Ticket::STATUS_CHECKED_IN])
            ->groupBy('ticket_category_id')
            ->pluck('total', 'ticket_category_id');

        $holdsByCat = InventoryHold::query()
            ->selectRaw('ticket_category_id, COALESCE(SUM(quantity), 0) as total')
            ->whereIn('ticket_category_id', $allCategoryIds)
            ->whereHas('booking', fn ($q) => $q->where('is_attending', true))
            ->where('status', InventoryHold::STATUS_ACTIVE)
            ->where('expires_at', '>', $now)
            ->groupBy('ticket_category_id')
            ->pluck('total', 'ticket_category_id');

        $allocsByCat = TicketAllocation::query()
            ->selectRaw('ticket_category_id, COALESCE(SUM(quantity), 0) as total')
            ->whereIn('ticket_category_id', $allCategoryIds)
            ->whereNull('booking_id')
            ->groupBy('ticket_category_id')
            ->pluck('total', 'ticket_category_id');

        $perCategory = [];
        foreach ($categories as $cat) {
            $issued = (int) ($issuedByCat[$cat->id] ?? 0);
            $holds = (int) ($holdsByCat[$cat->id] ?? 0);
            $allocs = (int) ($allocsByCat[$cat->id] ?? 0);
            $perCategory[$cat->id] = [
                'issued' => $issued,
                'active_holds' => $holds,
                'unlinked_allocations' => $allocs,
                'available' => max(0, (int) $cat->capacity - ($issued + $holds + $allocs)),
            ];
        }

        $totalAllocated = (int) $issuedByCat->sum() + (int) $holdsByCat->sum() + (int) $allocsByCat->sum();

        return [
            'per_category' => $perCategory,
            'global_remaining' => max(0, (int) $event->total_capacity - $totalAllocated),
            'total_allocated' => $totalAllocated,
        ];
    }

    /**
     * Atomically create a reservation request & temporary seat hold (default 30 min) under row-level locking.
     *
     * @throws OutOfStockException
     */
    public function createBookingWithHold(array $data, ?string $ipAddress = null, ?string $userAgent = null): Booking
    {
        $holdTtlMinutes = max(1, (int) EventSetting::get('hold_duration_minutes', 30));
        $holdExpiresAt = Carbon::now()->addMinutes($holdTtlMinutes);

        $isAttending = !isset($data['attending']) || in_array(strtolower((string) $data['attending']), ['yes', 'true', '1'], true);

        return $this->runLockedTransaction(function () use ($data, $isAttending, $holdExpiresAt, $ipAddress, $userAgent) {
            $normalizedItems = [];
            $requestedSeatsByCat = [];

            if (!empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $entry) {
                    $catId = (int) ($entry['ticket_category_id'] ?? 0);
                    $qty = (int) ($entry['quantity'] ?? 0);
                    if ($catId > 0 && $qty > 0) {
                        $normalizedItems[$catId] = ($normalizedItems[$catId] ?? 0) + $qty;
                        if (!empty($entry['seat_codes']) && is_array($entry['seat_codes'])) {
                            $requestedSeatsByCat[$catId] = array_merge(
                                $requestedSeatsByCat[$catId] ?? [],
                                array_map(fn ($s) => strtoupper(trim((string) $s)), $entry['seat_codes'])
                            );
                        }
                    }
                }
            } elseif (!empty($data['ticket_category_id'])) {
                $catId = (int) $data['ticket_category_id'];
                $qty = (int) ($data['quantity'] ?? 0);
                if ($catId > 0 && $qty > 0) {
                    $normalizedItems[$catId] = $qty;
                    if (!empty($data['seat_codes']) && is_array($data['seat_codes'])) {
                        $requestedSeatsByCat[$catId] = array_map(
                            fn ($s) => strtoupper(trim((string) $s)),
                            $data['seat_codes']
                        );
                    }
                }
            }

            if (empty($normalizedItems)) {
                throw new \InvalidArgumentException('At least one ticket category and quantity is required.');
            }

            $categoryIds = array_keys($normalizedItems);
            sort($categoryIds);

            $lockedCategories = TicketCategory::whereIn('id', $categoryIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($lockedCategories->count() !== count($categoryIds)) {
                throw new \Illuminate\Database\Eloquent\ModelNotFoundException('Selected ticket category not found.');
            }

            $eventId = $lockedCategories->first()->event_id;
            $event = Event::where('id', $eventId)->lockForUpdate()->firstOrFail();

            $totalRequestedQuantity = array_sum($normalizedItems);
            $assignedSeatsByCat = [];

            if ($isAttending) {
                $occupiedMap = $this->hallLayoutService->getOccupiedSeatMap($event);

                foreach ($categoryIds as $catId) {
                    $category = $lockedCategories->get($catId);
                    $qty = $normalizedItems[$catId];
                    $categoryAvailable = $this->getAvailableCapacity($category);
                    if ($categoryAvailable < $qty) {
                        throw new OutOfStockException(
                            "Only {$categoryAvailable} ticket(s) remaining in {$category->display_name}.",
                            $categoryAvailable
                        );
                    }

                    $assignedSeatsByCat[$catId] = $this->allocateCategorySeats(
                        event: $event,
                        category: $category,
                        quantity: $qty,
                        requestedCodes: $requestedSeatsByCat[$catId] ?? [],
                        occupiedMap: $occupiedMap
                    );
                }

                $globalAvailable = $this->getGlobalRemainingCapacity($event);
                if ($globalAvailable < $totalRequestedQuantity) {
                    throw new OutOfStockException(
                        "Only {$globalAvailable} ticket(s) remaining for the entire event.",
                        $globalAvailable
                    );
                }
            }

            $contact = $this->upsertContact($data);

            $totalAmountPaise = 0;
            $auditItems = [];
            foreach ($categoryIds as $catId) {
                $category = $lockedCategories->get($catId);
                $qty = $normalizedItems[$catId];
                $subtotal = $category->price_paise * $qty;
                $totalAmountPaise += $subtotal;
                $auditItems[] = [
                    'category' => $category->name,
                    'quantity' => $qty,
                    'seat_codes' => $assignedSeatsByCat[$catId] ?? [],
                    'subtotal_paise' => $subtotal,
                ];
            }

            $bookingReference = $this->generateUniqueBookingReference();

            $booking = Booking::create([
                'booking_reference' => $bookingReference,
                'event_id' => $event->id,
                'contact_id' => $contact->id,
                'is_attending' => $isAttending,
                'is_donation' => !$isAttending,
                'total_amount_paise' => $totalAmountPaise,
                'currency' => 'INR',
                'status' => Booking::STATUS_PAYMENT_PENDING,
                'hold_expires_at' => $isAttending ? $holdExpiresAt : null,
                'payment_channel' => 'UPI_ONLINE',
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
            ]);

            foreach ($categoryIds as $catId) {
                $category = $lockedCategories->get($catId);
                $qty = $normalizedItems[$catId];
                $subtotal = $category->price_paise * $qty;
                $seatCodes = $assignedSeatsByCat[$catId] ?? null;

                BookingItem::create([
                    'booking_id' => $booking->id,
                    'ticket_category_id' => $category->id,
                    'quantity' => $qty,
                    'unit_price_paise' => $category->price_paise,
                    'subtotal_paise' => $subtotal,
                    'seat_codes' => !empty($seatCodes) ? $seatCodes : null,
                ]);

                if ($isAttending) {
                    InventoryHold::create([
                        'booking_id' => $booking->id,
                        'ticket_category_id' => $category->id,
                        'quantity' => $qty,
                        'seat_codes' => !empty($seatCodes) ? $seatCodes : null,
                        'expires_at' => $holdExpiresAt,
                        'status' => InventoryHold::STATUS_ACTIVE,
                    ]);
                }
            }

            AuditLog::log(
                action: $isAttending ? 'BOOKING_HOLD_CREATED' : 'DONATION_BOOKING_CREATED',
                targetType: 'Booking',
                targetId: $booking->id,
                newValues: [
                    'stage' => Booking::STATUS_REQUEST_SUBMITTED . ' -> ' . Booking::STATUS_PAYMENT_PENDING,
                    'booking_reference' => $bookingReference,
                    'items' => $auditItems,
                    'total_quantity' => $totalRequestedQuantity,
                    'total_amount_paise' => $totalAmountPaise,
                    'hold_expires_at' => $holdExpiresAt->toIso8601String(),
                ]
            );

            return $booking;
        });
    }

    /**
     * Execute a database transaction with bounded backoff retries on transient lock/deadlock errors.
     *
     * @template TReturn
     * @param callable(): TReturn $callback
     * @return TReturn
     */
    protected function runLockedTransaction(callable $callback, int $maxAttempts = 5): mixed
    {
        $attempt = 0;

        while (true) {
            $attempt++;
            try {
                return DB::transaction($callback, $maxAttempts);
            } catch (\Illuminate\Database\QueryException $e) {
                $message = strtolower($e->getMessage());
                $isTransientLock = str_contains($message, 'database is locked')
                    || str_contains($message, 'database table is locked')
                    || str_contains($message, 'deadlock')
                    || str_contains($message, 'could not serialize')
                    || str_contains($message, 'general error: 5');

                if (! $isTransientLock || $attempt >= $maxAttempts) {
                    throw $e;
                }

                usleep(random_int(20000, 75000));
            }
        }
    }

    /**
     * Allow authorized admins to enter offline / cash / bank / VIP bookings into the live 450-seat pool.
     *
     * @throws OutOfStockException
     */
    public function createOfflineBooking(array $data, User $adminUser, TicketService $ticketService, ?string $ipAddress = null): Booking
    {
        $holdTtlMinutes = max(1, (int) EventSetting::get('hold_duration_minutes', 30));
        $holdExpiresAt = Carbon::now()->addMinutes($holdTtlMinutes);
        $markPaid = !empty($data['mark_paid']);
        $channel = strtoupper((string) ($data['payment_channel'] ?? 'CASH'));

        return $this->runLockedTransaction(function () use ($data, $adminUser, $ticketService, $holdExpiresAt, $markPaid, $channel, $ipAddress) {
            $category = TicketCategory::where('id', $data['ticket_category_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $event = $category->event()->lockForUpdate()->firstOrFail();
            $requestedQuantity = (int) $data['quantity'];

            $categoryAvailable = $this->getAvailableCapacity($category);
            if ($categoryAvailable < $requestedQuantity) {
                throw new OutOfStockException(
                    "Only {$categoryAvailable} ticket(s) remaining in {$category->display_name}.",
                    $categoryAvailable
                );
            }

            $globalAvailable = $this->getGlobalRemainingCapacity($event);
            if ($globalAvailable < $requestedQuantity) {
                throw new OutOfStockException(
                    "Only {$globalAvailable} ticket(s) remaining for the entire event.",
                    $globalAvailable
                );
            }

            $occupiedMap = $this->hallLayoutService->getOccupiedSeatMap($event);
            $requestedCodes = !empty($data['seat_codes']) && is_array($data['seat_codes'])
                ? array_map(fn ($s) => strtoupper(trim((string) $s)), $data['seat_codes'])
                : [];
            $assignedSeatCodes = $this->allocateCategorySeats(
                event: $event,
                category: $category,
                quantity: $requestedQuantity,
                requestedCodes: $requestedCodes,
                occupiedMap: $occupiedMap
            );

            $contact = $this->upsertContact($data);
            $unitPricePaise = $channel === 'COMPLIMENTARY' ? 0 : $category->price_paise;
            $totalAmountPaise = $unitPricePaise * $requestedQuantity;
            $bookingReference = $this->generateUniqueBookingReference();
            $utr = !empty($data['utr_reference']) ? trim((string) $data['utr_reference']) : null;
            $now = Carbon::now();

            $booking = Booking::create([
                'booking_reference' => $bookingReference,
                'event_id' => $event->id,
                'contact_id' => $contact->id,
                'is_attending' => true,
                'is_donation' => false,
                'total_amount_paise' => $totalAmountPaise,
                'currency' => 'INR',
                'status' => $markPaid ? Booking::STATUS_CONFIRMED : Booking::STATUS_PAYMENT_PENDING,
                'hold_expires_at' => $holdExpiresAt,
                'payment_submitted_at' => $markPaid ? $now : null,
                'payment_verified_at' => $markPaid ? $now : null,
                'confirmed_at' => $markPaid ? $now : null,
                'utr_reference' => $utr,
                'is_offline_booking' => true,
                'payment_channel' => $channel,
                'created_by_user_id' => $adminUser->id,
                'verified_by_user_id' => $markPaid ? $adminUser->id : null,
                'ip_address' => $ipAddress,
                'user_agent' => 'Back Office Manual Entry',
            ]);

            BookingItem::create([
                'booking_id' => $booking->id,
                'ticket_category_id' => $category->id,
                'quantity' => $requestedQuantity,
                'unit_price_paise' => $unitPricePaise,
                'subtotal_paise' => $totalAmountPaise,
                'seat_codes' => !empty($assignedSeatCodes) ? $assignedSeatCodes : null,
            ]);

            InventoryHold::create([
                'booking_id' => $booking->id,
                'ticket_category_id' => $category->id,
                'quantity' => $requestedQuantity,
                'seat_codes' => !empty($assignedSeatCodes) ? $assignedSeatCodes : null,
                'expires_at' => $holdExpiresAt,
                'status' => $markPaid ? InventoryHold::STATUS_CONVERTED : InventoryHold::STATUS_ACTIVE,
            ]);

            if ($markPaid) {
                PaymentAttempt::create([
                    'booking_id' => $booking->id,
                    'provider' => 'offline_desk',
                    'provider_payment_id' => $utr ?: ('OFFLINE-' . $bookingReference),
                    'amount_paise' => $totalAmountPaise,
                    'currency' => 'INR',
                    'method' => strtolower($channel),
                    'status' => PaymentAttempt::STATUS_CAPTURED,
                    'captured_at' => $now,
                ]);

                $ticketService->issueTicketsForBooking($booking);
            }

            AuditLog::log(
                action: 'OFFLINE_BOOKING_CREATED',
                targetType: 'Booking',
                targetId: $booking->id,
                newValues: [
                    'booking_reference' => $bookingReference,
                    'category' => $category->name,
                    'quantity' => $requestedQuantity,
                    'channel' => $channel,
                    'mark_paid' => $markPaid,
                    'utr_reference' => $utr,
                    'created_by' => $adminUser->name,
                ],
                userId: $adminUser->id
            );

            return $booking;
        });
    }

    /**
     * Create a standalone Support-the-Cause donation without reserving or deducting hall seats.
     */
    public function createStandaloneDonation(array $data, ?string $ipAddress = null): Donation
    {
        return $this->runLockedTransaction(function () use ($data, $ipAddress) {
            $event = Event::where('slug', 'sagar-kinare-2026')->firstOrFail();
            $contact = $this->upsertContact($data);

            $amountRupees = (int) round((float) $data['amount_rupees']);
            $amountPaise = $amountRupees * 100;
            $utr = !empty($data['utr_reference']) ? trim((string) $data['utr_reference']) : null;
            $hasProof = $utr !== null && $utr !== '';

            $donation = Donation::create([
                'donation_reference' => Donation::generateUniqueReference(),
                'event_id' => $event->id,
                'contact_id' => $contact->id,
                'amount_paise' => $amountPaise,
                'currency' => 'INR',
                'status' => $hasProof ? Donation::STATUS_PAYMENT_SUBMITTED : Donation::STATUS_PENDING_PAYMENT,
                'payment_method' => strtoupper((string) ($data['payment_method'] ?? 'UPI')),
                'utr_reference' => $utr,
                'donor_note' => !empty($data['donor_note']) ? trim((string) $data['donor_note']) : null,
                'ip_address' => $ipAddress,
            ]);

            AuditLog::log(
                action: 'CAUSE_DONATION_CREATED',
                targetType: 'Donation',
                targetId: $donation->id,
                newValues: [
                    'donation_reference' => $donation->donation_reference,
                    'amount_paise' => $amountPaise,
                    'status' => $donation->status,
                    'utr_reference' => $utr,
                ]
            );

            return $donation;
        });
    }

    protected function upsertContact(array $data): Contact
    {
        $email = strtolower(trim((string) $data['email']));
        $phone = preg_replace('/[^0-9]/', '', (string) $data['phone']);
        $attributes = [
            'full_name' => trim((string) $data['full_name']),
            'country_code' => $data['country_code'] ?? '+91',
            'marketing_opt_in' => (bool) ($data['marketing_opt_in'] ?? false),
            'utm_source' => $data['utm_source'] ?? null,
            'utm_medium' => $data['utm_medium'] ?? null,
            'utm_campaign' => $data['utm_campaign'] ?? null,
            'utm_content' => $data['utm_content'] ?? null,
        ];

        $contact = Contact::where('email', $email)
            ->where('phone', $phone)
            ->lockForUpdate()
            ->first();

        if ($contact) {
            $contact->update($attributes);

            return $contact;
        }

        return Contact::create(array_merge([
            'email' => $email,
            'phone' => $phone,
        ], $attributes));
    }

    /**
     * Atomically cancel a booking and release its inventory holds back to the available pool.
     */
    public function cancelBooking(Booking $booking, string $reason = 'Cancelled by administrator', ?int $userId = null): Booking
    {
        return DB::transaction(function () use ($booking, $reason, $userId) {
            $booking = Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();

            if ($booking->isConfirmed()) {
                throw new \InvalidArgumentException('Confirmed booking with issued tickets cannot be directly cancelled here.');
            }

            $oldStatus = $booking->status;

            InventoryHold::where('booking_id', $booking->id)
                ->where('status', InventoryHold::STATUS_ACTIVE)
                ->update(['status' => InventoryHold::STATUS_RELEASED]);

            $booking->update([
                'status' => Booking::STATUS_CANCELLED,
                'cancelled_at' => Carbon::now(),
                'cancellation_reason' => $reason,
            ]);

            PaymentAttempt::where('booking_id', $booking->id)
                ->whereIn('status', [PaymentAttempt::STATUS_CREATED, PaymentAttempt::STATUS_AWAITING_PAYMENT])
                ->update(['status' => PaymentAttempt::STATUS_EXPIRED]);

            AuditLog::log(
                action: 'BOOKING_CANCELLED',
                targetType: 'Booking',
                targetId: $booking->id,
                oldValues: ['status' => $oldStatus],
                newValues: [
                    'status' => Booking::STATUS_CANCELLED,
                    'booking_reference' => $booking->booking_reference,
                    'reason' => $reason,
                ],
                userId: $userId
            );

            return $booking;
        });
    }

    /**
     * Sweep and release expired inventory holds, updating associated bookings and payment attempts.
     */
    public function releaseExpiredHolds(): int
    {
        $now = Carbon::now();
        $ttlMinutes = max(1, (int) EventSetting::get('hold_duration_minutes', 30));
        $count = 0;

        $expiredHolds = InventoryHold::where('status', InventoryHold::STATUS_ACTIVE)
            ->where('expires_at', '<=', $now)
            ->whereHas('booking', fn ($q) => $q->whereIn('status', [
                Booking::STATUS_REQUEST_SUBMITTED,
                Booking::STATUS_PAYMENT_PENDING,
                Booking::STATUS_PENDING,
            ]))
            ->get();

        foreach ($expiredHolds as $hold) {
            $this->runLockedTransaction(function () use ($hold, $ttlMinutes, &$count) {
                $lockedHold = InventoryHold::where('id', $hold->id)->lockForUpdate()->first();
                if (! $lockedHold || $lockedHold->status !== InventoryHold::STATUS_ACTIVE) {
                    return;
                }

                $lockedHold->update(['status' => InventoryHold::STATUS_RELEASED]);

                $booking = $lockedHold->booking()->lockForUpdate()->first();
                if ($booking && in_array($booking->status, [Booking::STATUS_REQUEST_SUBMITTED, Booking::STATUS_PAYMENT_PENDING, Booking::STATUS_PENDING], true)) {
                    $oldStatus = $booking->status;
                    $booking->update([
                        'status' => Booking::STATUS_HOLD_EXPIRED,
                        'cancellation_reason' => "Inventory hold expired after {$ttlMinutes} minutes without verified payment",
                    ]);

                    AuditLog::log(
                        action: 'BOOKING_HOLD_EXPIRED',
                        targetType: 'Booking',
                        targetId: $booking->id,
                        oldValues: ['status' => $oldStatus],
                        newValues: [
                            'status' => Booking::STATUS_HOLD_EXPIRED,
                            'booking_reference' => $booking->booking_reference,
                            'reason' => "{$ttlMinutes}-minute hold window elapsed without payment",
                        ]
                    );
                }
                $count++;
            });
        }

        $expiredPendingBookings = Booking::whereIn('status', [
                Booking::STATUS_REQUEST_SUBMITTED,
                Booking::STATUS_PAYMENT_PENDING,
                Booking::STATUS_PENDING,
            ])
            ->whereNotNull('hold_expires_at')
            ->where('hold_expires_at', '<=', $now)
            ->get();

        foreach ($expiredPendingBookings as $booking) {
            $this->runLockedTransaction(function () use ($booking, $ttlMinutes, &$count) {
                $lockedBooking = Booking::where('id', $booking->id)->lockForUpdate()->first();
                if (! $lockedBooking || ! in_array($lockedBooking->status, [
                    Booking::STATUS_REQUEST_SUBMITTED,
                    Booking::STATUS_PAYMENT_PENDING,
                    Booking::STATUS_PENDING,
                ], true)) {
                    return;
                }

                $oldStatus = $lockedBooking->status;
                $lockedBooking->update([
                    'status' => Booking::STATUS_HOLD_EXPIRED,
                    'cancellation_reason' => "Inventory hold expired after {$ttlMinutes} minutes without verified payment",
                ]);

                AuditLog::log(
                    action: 'BOOKING_HOLD_EXPIRED',
                    targetType: 'Booking',
                    targetId: $lockedBooking->id,
                    oldValues: ['status' => $oldStatus],
                    newValues: [
                        'status' => Booking::STATUS_HOLD_EXPIRED,
                        'booking_reference' => $lockedBooking->booking_reference,
                        'reason' => "{$ttlMinutes}-minute hold window elapsed without payment",
                    ]
                );
                $count++;
            });
        }

        $expiredPaymentAttempts = PaymentAttempt::with('booking')
            ->where('status', PaymentAttempt::STATUS_AWAITING_PAYMENT)
            ->where(function ($q) use ($now) {
                $q->where(function ($sub) use ($now) {
                    $sub->whereNotNull('expires_at')->where('expires_at', '<=', $now);
                })->orWhereHas('booking', function ($sub) {
                    $sub->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_CANCELLED, Booking::STATUS_HOLD_EXPIRED]);
                });
            })
            ->get();

        foreach ($expiredPaymentAttempts as $payment) {
            DB::transaction(function () use ($payment, $ttlMinutes, &$count) {
                $payment->update(['status' => PaymentAttempt::STATUS_EXPIRED]);

                AuditLog::log(
                    action: 'PAYMENT_EXPIRED',
                    targetType: 'PaymentAttempt',
                    targetId: $payment->id,
                    oldValues: ['status' => PaymentAttempt::STATUS_AWAITING_PAYMENT],
                    newValues: [
                        'status' => PaymentAttempt::STATUS_EXPIRED,
                        'booking_reference' => $payment->booking?->booking_reference,
                        'amount_rupees' => number_format($payment->amount_paise / 100, 2),
                        'reason' => "{$ttlMinutes}-minute payment session expired without payment confirmation",
                    ]
                );
                $count++;
            });
        }

        return $count;
    }

    /**
     * Validate explicitly selected seats or deterministically auto-assign available unreserved seats.
     *
     * @param array<int, string> $requestedCodes
     * @param array<string, string> $occupiedMap
     * @return array<int, string>
     *
     * @throws OutOfStockException
     */
    protected function allocateCategorySeats(
        Event $event,
        TicketCategory $category,
        int $quantity,
        array $requestedCodes,
        array &$occupiedMap
    ): array {
        $requestedCodes = array_values(array_filter(array_map(
            fn ($c) => strtoupper(trim((string) $c)),
            $requestedCodes
        )));

        $categorySeats = \App\Models\HallSeat::where('event_id', $event->id)
            ->where('ticket_category_id', $category->id)
            ->orderBy('display_order')
            ->lockForUpdate()
            ->get();

        if ($categorySeats->isEmpty()) {
            if (!empty($requestedCodes)) {
                throw new OutOfStockException("Seat selection is unavailable for {$category->name}.");
            }
            return [];
        }

        $seatsByCode = $categorySeats->keyBy('seat_code');

        if (!empty($requestedCodes)) {
            $uniqueCodes = array_values(array_unique($requestedCodes));
            if (count($uniqueCodes) !== count($requestedCodes) || count($uniqueCodes) !== $quantity) {
                throw new OutOfStockException(
                    "Selected seat count must match the requested quantity ({$quantity}) in {$category->name}."
                );
            }

            foreach ($uniqueCodes as $code) {
                $seat = $seatsByCode->get($code);
                if (!$seat) {
                    throw new OutOfStockException(
                        "Seat {$code} is not valid for the {$category->name} section."
                    );
                }
                if ($seat->is_reserved) {
                    throw new OutOfStockException(
                        "Seat {$code} is VIP / Organiser reserved and not available for booking."
                    );
                }
                if (isset($occupiedMap[$code])) {
                    throw new OutOfStockException(
                        "Seat {$code} has already been booked or temporarily held by another guest. Please select another seat."
                    );
                }
            }

            foreach ($uniqueCodes as $code) {
                $occupiedMap[$code] = 'HELD';
            }

            return $uniqueCodes;
        }

        $picked = [];
        foreach ($categorySeats as $seat) {
            if ($seat->is_reserved || isset($occupiedMap[$seat->seat_code])) {
                continue;
            }
            $picked[] = $seat->seat_code;
            $occupiedMap[$seat->seat_code] = 'HELD';
            if (count($picked) === $quantity) {
                break;
            }
        }

        if (count($picked) < $quantity) {
            throw new OutOfStockException(
                "Only " . count($picked) . " assignable seat(s) remaining in {$category->display_name}.",
                count($picked)
            );
        }

        return $picked;
    }

    /**
     * Format an amount in paise using Indian numbering commas (e.g. ₹15,00,000).
     */
    public static function formatInr(int $paise): string
    {
        $rupees = intdiv(max(0, $paise), 100);
        $str = (string) $rupees;
        if (strlen($str) <= 3) {
            return '₹' . $str;
        }
        $lastThree = substr($str, -3);
        $rest = substr($str, 0, -3);
        $formattedRest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        return '₹' . $formattedRest . ',' . $lastThree;
    }

    /**
     * Compute confirmed donation progress toward the Science Lab goal.
     */
    public function getDonationProgress(Event $event): array
    {
        $targetPaise = max(100, (int) EventSetting::get('donation_target_paise', 150_000_000));

        $standaloneStats = Donation::query()
            ->where('event_id', $event->id)
            ->where('status', Donation::STATUS_ACKNOWLEDGED)
            ->selectRaw('COUNT(*) as donors_count')
            ->selectRaw('COALESCE(SUM(amount_paise), 0) as total_paise')
            ->first();

        $bookingDonationStats = Booking::query()
            ->where('event_id', $event->id)
            ->where('is_donation', true)
            ->whereIn('status', [
                Booking::STATUS_CONFIRMED,
                Booking::STATUS_BOOKING_CONFIRMED,
                Booking::STATUS_TICKETS_ISSUED,
            ])
            ->selectRaw('COUNT(*) as donors_count')
            ->selectRaw('COALESCE(SUM(total_amount_paise), 0) as total_paise')
            ->first();

        $raisedPaise = (int) ($standaloneStats->total_paise ?? 0) + (int) ($bookingDonationStats->total_paise ?? 0);
        $contributorsCount = (int) ($standaloneStats->donors_count ?? 0) + (int) ($bookingDonationStats->donors_count ?? 0);
        $remainingPaise = max(0, $targetPaise - $raisedPaise);
        $percentage = round(min(100, ($raisedPaise / $targetPaise) * 100), 1);

        return [
            'target_paise' => $targetPaise,
            'target_rupees' => intdiv($targetPaise, 100),
            'raised_paise' => $raisedPaise,
            'raised_rupees' => intdiv($raisedPaise, 100),
            'remaining_paise' => $remainingPaise,
            'remaining_rupees' => intdiv($remainingPaise, 100),
            'formatted_target' => self::formatInr($targetPaise),
            'formatted_raised' => self::formatInr($raisedPaise),
            'formatted_remaining' => self::formatInr($remainingPaise),
            'percentage' => $percentage,
            'contributors_count' => $contributorsCount,
        ];
    }

    protected function generateUniqueBookingReference(): string
    {
        $datePrefix = date('Ymd');
        do {
            $random = strtoupper(Str::random(5));
            $reference = "REI-{$datePrefix}-{$random}";
        } while (Booking::where('booking_reference', $reference)->exists());

        return $reference;
    }
}
