<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\DonationRequest;
use App\Models\AuditLog;
use App\Models\Donation;
use App\Models\Event;
use App\Services\InventoryService;
use App\Services\PaymentScreenshotService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function store(
        DonationRequest $request,
        InventoryService $inventoryService,
        RazorpayService $razorpayService,
        PaymentScreenshotService $screenshotService
    ): RedirectResponse|JsonResponse {
        $validated = $request->validated();
        if (empty($validated['email'])) {
            $validated['email'] = 'donor+' . ($validated['phone'] ?? uniqid()) . '@joygivers.local';
        }
        if (empty($validated['phone'])) {
            $validated['phone'] = '0000000000';
        }

        $donation = $inventoryService->createStandaloneDonation($validated, $request->ip());
        $paymentPath = route('donation.show', ['reference' => $donation->donation_reference], false);
        $pendingNotice = "Contribution pledge for {$donation->formatted_amount} is registered under reference {$donation->donation_reference} (zero hall seats affected). Complete UPI payment below and submit your UTR reference or screenshot to receive your thank-you acknowledgement.";
        if (! $request->expectsJson()) {
            $request->session()->flash('success', $pendingNotice);

            return new RedirectResponse($paymentPath, 303);
        }

        $vpa = config('services.razorpay.merchant_vpa', 'mujammilibrahim007@okhdfcbank');
        $merchantName = config('services.razorpay.merchant_name', 'Joygivers');
        $rupees = number_format($donation->amount_paise / 100, 2, '.', '');
        $upiUri = "upi://pay?pa={$vpa}&pn=" . urlencode($merchantName) . "&am={$rupees}&cu=INR&tr={$donation->donation_reference}&tn=" . urlencode("Joygivers Cause - {$donation->donation_reference}");
        $qrSvg = $razorpayService->generateQrSvgFromPayload($upiUri, 200);

        $donation->loadMissing(['event', 'contact']);
        $donationProgress = $inventoryService->getDonationProgress($donation->event);

        $whatsappDeskPhone = preg_replace('/[^0-9]/', '', (string) config('services.razorpay.whatsapp_desk', '919895126810'));
        if (strlen($whatsappDeskPhone) === 10) {
            $whatsappDeskPhone = '91' . $whatsappDeskPhone;
        }
        $whatsappScreenshotUrl = $screenshotService->buildPaymentScreenshotWhatsAppUrl(
            reference: $donation->donation_reference,
            payerName: $donation->contact?->full_name ?? 'Supporter',
            formattedAmount: $donation->formatted_amount,
            utr: $donation->utr_reference,
            summaryLabel: 'Cause Donation (Zero Seats)',
            statusUrl: route('donation.show', ['reference' => $donation->donation_reference]),
            deskPhone: $whatsappDeskPhone
        );

        return response()->json([
                'status' => 'success',
                'donation_reference' => $donation->donation_reference,
                'donation_status' => $donation->status,
                'donor_name' => $donation->contact?->full_name ?? 'Supporter',
                'formatted_amount' => $donation->formatted_amount,
                'amount_paise' => $donation->amount_paise,
                'upi_vpa' => $vpa,
                'payee_name' => $merchantName,
                'upi_uri' => $upiUri,
                'qr_svg' => $qrSvg,
                'whatsapp_desk_phone' => $whatsappDeskPhone,
                'whatsapp_screenshot_url' => $whatsappScreenshotUrl,
                'acknowledgement_url' => route('donation.show', ['reference' => $donation->donation_reference]),
                'submit_payment_url' => route('donation.submit-payment', ['reference' => $donation->donation_reference], false),
                'donation_progress' => $donationProgress,
                'message' => $pendingNotice,
        ], 201);
    }

    public function show(string $reference, RazorpayService $razorpayService, PaymentScreenshotService $screenshotService): View|RedirectResponse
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

        $whatsappDeskPhone = preg_replace('/[^0-9]/', '', (string) config('services.razorpay.whatsapp_desk', '919895126810'));
        if (strlen($whatsappDeskPhone) === 10) {
            $whatsappDeskPhone = '91' . $whatsappDeskPhone;
        }
        $whatsappScreenshotUrl = $screenshotService->buildPaymentScreenshotWhatsAppUrl(
            reference: $donation->donation_reference,
            payerName: $donation->contact?->full_name ?? 'Supporter',
            formattedAmount: $donation->formatted_amount,
            utr: $donation->utr_reference,
            summaryLabel: 'Cause Donation (Zero Seats)',
            statusUrl: route('donation.show', ['reference' => $donation->donation_reference]),
            deskPhone: $whatsappDeskPhone
        );

        return view('public.donation', [
            'donation' => $donation,
            'upiVpa' => $vpa,
            'upiPayee' => $merchantName,
            'upiUri' => $upiUri,
            'qrSvg' => $qrSvg,
            'whatsappDeskPhone' => $whatsappDeskPhone,
            'whatsappScreenshotUrl' => $whatsappScreenshotUrl,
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

    public function submitPaymentProof(
        Request $request,
        string $reference,
        InventoryService $inventoryService,
        PaymentScreenshotService $screenshotService
    ): RedirectResponse|JsonResponse {
        $validated = $request->validate([
            'utr_reference' => ['required_without_all:payment_screenshot,payment_screenshot_data_client', 'nullable', 'string', 'min:6', 'max:35', 'regex:/^[A-Za-z0-9\-_]+$/'],
            'payment_screenshot' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'payment_screenshot_data_client' => ['nullable', 'string', 'max:2200000'],
            'payment_screenshot_name_client' => ['nullable', 'string', 'max:160'],
        ], [
            'utr_reference.min' => 'UTR / Transaction Reference must be at least 6 characters.',
            'utr_reference.max' => 'UTR / Transaction Reference must not exceed 35 characters.',
            'utr_reference.regex' => 'UTR / Transaction Reference can only contain letters, numbers, hyphens (-), or underscores (_).',
        ]);

        $donation = Donation::with(['contact', 'event'])->where('donation_reference', $reference)->firstOrFail();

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
            : ($donation->utr_reference ?: 'SCREENSHOT-' . substr(strtoupper(md5($donation->donation_reference . microtime(true))), 0, 8));

        $updatePayload = [
            'utr_reference' => $utr,
            'status' => $donation->status === Donation::STATUS_ACKNOWLEDGED
                ? Donation::STATUS_ACKNOWLEDGED
                : Donation::STATUS_PAYMENT_SUBMITTED,
        ];
        if ($encodedScreenshot !== null) {
            $updatePayload['payment_screenshot_data'] = $encodedScreenshot['data'];
            $updatePayload['payment_screenshot_name'] = $encodedScreenshot['name'];
        }

        $donation->update($updatePayload);

        AuditLog::log(
            action: 'DONATION_UTR_SUBMITTED',
            targetType: 'Donation',
            targetId: $donation->id,
            newValues: [
                'donation_reference' => $donation->donation_reference,
                'utr_reference' => $donation->utr_reference,
                'has_screenshot' => (bool) $donation->payment_screenshot_data,
            ]
        );

        $thankYouMsg = $encodedScreenshot
            ? "Thank you, {$donation->contact->full_name}! Your payment of {$donation->formatted_amount} (UTR: {$donation->utr_reference}) & screenshot have been received for verification."
            : "Thank you, {$donation->contact->full_name}! Your payment of {$donation->formatted_amount} (UTR: {$donation->utr_reference}) has been received for verification.";

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'donation_reference' => $donation->donation_reference,
                'donation_status' => $donation->status,
                'formatted_amount' => $donation->formatted_amount,
                'utr_reference' => $donation->utr_reference,
                'has_screenshot' => (bool) $donation->payment_screenshot_data,
                'acknowledgement_url' => route('donation.show', ['reference' => $donation->donation_reference]),
                'donation_progress' => $inventoryService->getDonationProgress($donation->event),
                'message' => $thankYouMsg,
            ]);
        }

        return back()->with('success', $thankYouMsg);
    }
}
