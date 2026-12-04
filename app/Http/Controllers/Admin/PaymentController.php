<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Donation;
use App\Models\InventoryHold;
use App\Models\PaymentAttempt;
use App\Services\InventoryService;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request, InventoryService $inventoryService): View
    {
        $inventoryService->releaseExpiredHolds();

        $query = PaymentAttempt::with(['booking.contact'])->latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $payments = $query->paginate(20)->withQueryString();

        $donationsQuery = Donation::with('contact')->latest('id');
        if ($status === 'CAPTURED') {
            $donationsQuery->where('status', Donation::STATUS_ACKNOWLEDGED);
        } elseif ($status === 'AWAITING_PAYMENT') {
            $donationsQuery->whereIn('status', [Donation::STATUS_PENDING_PAYMENT, Donation::STATUS_PAYMENT_SUBMITTED]);
        } elseif (in_array($status, ['EXPIRED', 'RECONCILIATION_REQUIRED'], true)) {
            $donationsQuery->whereRaw('1 = 0');
        }
        $donations = $donationsQuery->limit(25)->get();

        return view('admin.payments.index', [
            'payments' => $payments,
            'donations' => $donations,
            'currentStatus' => $status,
        ]);
    }

    public function reconcile(int $id, Request $request, TicketService $ticketService): RedirectResponse
    {
        $validated = $request->validate([
            'resolution_action' => ['required', 'in:FORCE_CONFIRM,REFUND,DISMISS'],
            'notes' => ['required', 'string', 'min:5'],
        ]);

        $payment = PaymentAttempt::with('booking')->findOrFail($id);
        $action = $validated['resolution_action'];
        $notes = $validated['notes'];
        $adminId = auth()->id();

        DB::transaction(function () use ($payment, $action, $notes, $adminId, $ticketService) {
            $booking = Booking::where('id', $payment->booking_id)->lockForUpdate()->firstOrFail();
            $lockedPayment = PaymentAttempt::where('id', $payment->id)->lockForUpdate()->firstOrFail();
            $now = now();

            if ($action === 'FORCE_CONFIRM') {
                $booking->update([
                    'status' => Booking::STATUS_CONFIRMED,
                    'confirmed_at' => $booking->confirmed_at ?? $now,
                    'payment_verified_at' => $booking->payment_verified_at ?? $now,
                    'verified_by_user_id' => $booking->verified_by_user_id ?? $adminId,
                ]);
                $lockedPayment->update([
                    'status' => PaymentAttempt::STATUS_CAPTURED,
                    'captured_at' => $lockedPayment->captured_at ?? $now,
                ]);
                InventoryHold::where('booking_id', $booking->id)
                    ->where('status', InventoryHold::STATUS_ACTIVE)
                    ->update(['status' => InventoryHold::STATUS_CONVERTED]);
                $ticketService->issueTicketsForBooking($booking);
            } elseif ($action === 'REFUND') {
                $booking->update([
                    'status' => Booking::STATUS_REFUNDED,
                    'cancellation_reason' => $notes,
                ]);
                InventoryHold::where('booking_id', $booking->id)
                    ->where('status', InventoryHold::STATUS_ACTIVE)
                    ->update(['status' => InventoryHold::STATUS_RELEASED]);
                $lockedPayment->update(['status' => PaymentAttempt::STATUS_FAILED]);
            } else {
                $booking->update([
                    'status' => Booking::STATUS_CANCELLED,
                    'cancelled_at' => $booking->cancelled_at ?? $now,
                    'cancellation_reason' => $notes,
                ]);
                InventoryHold::where('booking_id', $booking->id)
                    ->where('status', InventoryHold::STATUS_ACTIVE)
                    ->update(['status' => InventoryHold::STATUS_RELEASED]);
                $lockedPayment->update(['status' => PaymentAttempt::STATUS_FAILED]);
            }

            AuditLog::log(
                action: 'PAYMENT_MANUAL_RECONCILIATION',
                targetType: 'PaymentAttempt',
                targetId: $lockedPayment->id,
                newValues: [
                    'action' => $action,
                    'notes' => $notes,
                    'resolved_by' => auth()->user()?->name ?? 'Admin',
                ],
                userId: $adminId
            );
        }, 3);

        return back()->with('success', "Payment #{$payment->id} successfully resolved ({$action}).");
    }
}
