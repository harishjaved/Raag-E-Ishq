<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\DonationRequest;
use App\Models\AuditLog;
use App\Models\Donation;
use App\Models\Event;
use App\Services\InventoryService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function store(DonationRequest $request, InventoryService $inventoryService, RazorpayService $razorpayService): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();
        if (empty($validated['email'])) {
            $validated['email'] = 'donor+' . ($validated['phone'] ?? uniqid()) . '@joygivers.local';
        }
        if (empty($validated['phone'])) {
            $validated['phone'] = '0000000000';
        }

        $donation = $inventoryService->createStandaloneDonation($validated, $request->ip());
        $vpa = config('services.razorpay.merchant_vpa', 'mujammilibrahim007@okhdfcbank');
        $merchantName = config('services.razorpay.merchant_name', 'Joygivers');
        $rupees = number_format($donation->amount_paise / 100, 2, '.', '');
        $upiUri = "upi://pay?pa={$vpa}&pn=" . urlencode($merchantName) . "&am={$rupees}&cu=INR&tr={$donation->donation_reference}&tn=" . urlencode("Joygivers Cause - {$donation->donation_reference}");
        $qrSvg = $razorpayService->generateQrSvgFromPayload($upiUri, 200);

        $donation->loadMissing('event');
        $donationProgress = $inventoryService->getDonationProgress($donation->event);

        $pendingNotice = "Contribution pledge for {$donation->formatted_amount} is registered under reference {$donation->donation_reference} (zero hall seats affected). Complete UPI payment below and submit your UTR reference to receive your thank-you acknowledgement.";

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'donation_reference' => $donation->donation_reference,
                'donation_status' => $donation->status,
                'formatted_amount' => $donation->formatted_amount,
                'amount_paise' => $donation->amount_paise,
                'upi_vpa' => $vpa,
                'payee_name' => $merchantName,
                'upi_uri' => $upiUri,
                'qr_svg' => $qrSvg,
                'acknowledgement_url' => route('donation.show', ['reference' => $donation->donation_reference]),
                'submit_payment_url' => route('donation.submit-payment', ['reference' => $donation->donation_reference], false),
                'donation_progress' => $donationProgress,
                'message' => $pendingNotice,
            ], 201);
        }

        return redirect()->route('donation.show', ['reference' => $donation->donation_reference])
            ->with('success', $pendingNotice);
    }

    public function show(string $reference, RazorpayService $razorpayService): View|RedirectResponse
    {
        $donation = Donation::with('contact')->where('donation_reference', $reference)->first();
        if (!$donation) {
            return redirect()->route('event.show')->withErrors([
                'amount_rupees' => "Donation reference '{$reference}' could not be found.",
            ]);
        }

        $vpa = config('services.razorpay.merchant_vpa', 'mujammilibrahim007@okhdfcbank');
        $merchantName = config('services.razorpay.merchant_name', 'Joygivers');
        $rupees = number_format($donation->amount_paise / 100, 2, '.', '');
        $upiUri = "upi://pay?pa={$vpa}&pn=" . urlencode($merchantName) . "&am={$rupees}&cu=INR&tr={$donation->donation_reference}&tn=" . urlencode("Joygivers Cause - {$donation->donation_reference}");
        $qrSvg = $razorpayService->generateQrSvgFromPayload($upiUri, 240);

        return view('public.donation', [
            'donation' => $donation,
            'upiVpa' => $vpa,
            'upiPayee' => $merchantName,
            'upiUri' => $upiUri,
            'qrSvg' => $qrSvg,
        ]);
    }

    public function progress(InventoryService $inventoryService): JsonResponse
    {
        $event = Event::where('slug', 'sagar-kinare-2026')->firstOrFail();

        return response()->json([
            'status' => 'success',
            'donation_progress' => $inventoryService->getDonationProgress($event),
        ]);
    }

    public function submitPaymentProof(Request $request, string $reference, InventoryService $inventoryService): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'utr_reference' => ['required', 'string', 'min:4', 'max:120'],
        ]);

        $donation = Donation::with(['contact', 'event'])->where('donation_reference', $reference)->firstOrFail();

        $donation->update([
            'utr_reference' => trim($validated['utr_reference']),
            'status' => $donation->status === Donation::STATUS_ACKNOWLEDGED
                ? Donation::STATUS_ACKNOWLEDGED
                : Donation::STATUS_PAYMENT_SUBMITTED,
        ]);

        AuditLog::log(
            action: 'DONATION_UTR_SUBMITTED',
            targetType: 'Donation',
            targetId: $donation->id,
            newValues: [
                'donation_reference' => $donation->donation_reference,
                'utr_reference' => $donation->utr_reference,
            ]
        );

        $thankYouMsg = "Thank you, {$donation->contact->full_name}! Your payment of {$donation->formatted_amount} (UTR: {$donation->utr_reference}) has been received for verification.";

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'donation_reference' => $donation->donation_reference,
                'donation_status' => $donation->status,
                'formatted_amount' => $donation->formatted_amount,
                'utr_reference' => $donation->utr_reference,
                'acknowledgement_url' => route('donation.show', ['reference' => $donation->donation_reference]),
                'donation_progress' => $inventoryService->getDonationProgress($donation->event),
                'message' => $thankYouMsg,
            ]);
        }

        return back()->with('success', $thankYouMsg);
    }
}
