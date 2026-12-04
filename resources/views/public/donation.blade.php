@extends('layouts.app')

@section('title', 'Contribution Acknowledgement — Joygivers Cause')

@section('content')
@php
    $isPaidOrSubmitted = in_array($donation->status, ['PAYMENT_SUBMITTED', 'ACKNOWLEDGED'], true);
@endphp
<div class="bg-[#0D141F] bg-[radial-gradient(ellipse_90%_55%_at_50%_-5%,rgba(37,99,235,0.28),transparent_68%),radial-gradient(circle_at_85%_85%,rgba(29,78,216,0.16),transparent_55%)] text-[#F5F3EE] py-10 sm:py-14 lg:py-16 px-5 sm:px-8 lg:px-10">
<div class="max-w-2xl mx-auto space-y-6">
    <div class="relative p-6 sm:p-8 rounded-xl bg-[#162030] bg-gradient-to-br from-[#0F2752] via-[#13294B] to-[#162030] text-[#F5F3EE] border border-[#D4AF37]/50 shadow-lg shadow-blue-950/40 text-center space-y-3.5">
        <a href="{{ route('home') }}"
            aria-label="Close acknowledgement and return to main page"
            title="Return to Main Page"
            class="no-print absolute top-4 right-4 w-9 h-9 rounded-full bg-[#0D141F] hover:bg-[#D4AF37] text-[#F5F3EE] hover:text-[#0B0D10] border border-[#D4AF37]/40 flex items-center justify-center transition">
            &times;
        </a>
        <div class="leading-none pt-1">
            <img src="{{ asset('images/raag-e-ishq-logo.png') }}?v={{ @filemtime(public_path('images/raag-e-ishq-logo.png')) ?: '20261204' }}"
                 alt="Raag-E-Ishq"
                 width="1024"
                 height="237"
                 class="h-9 sm:h-11 w-auto mx-auto object-contain" />
            <p class="text-[11px] sm:text-xs uppercase tracking-[0.2em] font-semibold text-[#E2B96F] pt-1.5">Music for Education</p>
        </div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#111927] border border-[#D4AF37]/40 text-[#E2B96F] text-[11px] font-semibold uppercase tracking-wider">
            <span>{{ $donation->status === 'ACKNOWLEDGED' ? 'Payment Verified & Contribution Acknowledged' : ($donation->status === 'PAYMENT_SUBMITTED' ? 'Payment Reference Received — Thank You' : 'Awaiting UPI Payment') }}</span>
        </div>
        <h1 class="font-serif-display text-3xl font-semibold text-[#F5F3EE] leading-[1.36]">
            {{ $isPaidOrSubmitted ? 'Thank You for Supporting Education' : 'Complete Your Cause Contribution' }}
        </h1>
        <p class="text-xs text-[#9BA3B0] max-w-md mx-auto pt-0.5 leading-relaxed">
            @if ($isPaidOrSubmitted)
                Your standalone contribution goes directly towards Joygivers educational initiatives without deducting any hall seating.
            @else
                Scan the UPI QR code below or transfer to our UPI ID, then submit your 12-digit UTR reference to receive your thank-you acknowledgement.
            @endif
        </p>
        <div class="pt-1 text-xs text-[#E2B96F] font-mono">
            Donation Reference: <strong>{{ $donation->donation_reference }}</strong>
        </div>
    </div>

    <div class="p-6 sm:p-7 rounded-xl bg-[#162030] border border-white/[0.1] space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-white/[0.08]">
            <div>
                <div class="text-[11px] uppercase tracking-wider text-[#E2B96F] font-semibold">Donor Details</div>
                <div class="text-base font-semibold text-[#F5F3EE]">{{ $donation->contact->full_name }}</div>
                <div class="text-xs text-[#9BA3B0]">{{ $donation->contact->phone }} &bull; {{ $donation->contact->email }}</div>
            </div>
            <div class="text-right">
                <div class="text-[11px] uppercase tracking-wider text-[#E2B96F] font-semibold">Amount</div>
                <div class="text-2xl font-serif-display font-semibold text-[#E2B96F]">{{ $donation->formatted_amount }}</div>
            </div>
        </div>

        @if ($donation->status !== 'ACKNOWLEDGED')
            <div class="p-5 rounded-xl bg-[#111927] border border-white/[0.08] space-y-4 text-xs">
                <div class="grid sm:grid-cols-12 gap-5 items-center">
                    <div class="sm:col-span-5 text-center space-y-2">
                        <div class="inline-block p-2.5 bg-white rounded-lg border border-[#D4AF37]/45 shadow-sm max-w-[180px] [&>svg]:w-full [&>svg]:h-auto">
                            {!! $qrSvg !!}
                        </div>
                        <div class="text-[10px] uppercase tracking-wider text-[#E2B96F] font-semibold">Scan with Any UPI App</div>
                    </div>
                    <div class="sm:col-span-7 space-y-3">
                        <div class="font-semibold text-[#F5F3EE] text-sm">Complete UPI Transfer &amp; Submit Reference</div>
                        <p class="text-[#9BA3B0]">UPI ID: <strong class="font-mono text-[#F5F3EE]">{{ $upiVpa }}</strong> ({{ $upiPayee }})</p>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ $upiUri }}" class="btn-antique-gold px-4 py-2 rounded-lg text-xs font-semibold">Open UPI App on Mobile &rarr;</a>
                            <a id="donation_wa_screenshot_btn" href="{{ $whatsappScreenshotUrl }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#16A34A] hover:bg-[#15803D] text-white text-xs font-semibold transition shadow-sm">
                                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                <span>Send Screenshot on WhatsApp &rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                @if ($donation->status === 'PAYMENT_SUBMITTED')
                    <div class="p-3 rounded-lg bg-[#162030] border border-[#D4AF37]/45 text-xs text-[#F5F3EE] space-y-2">
                        <div>Payment UTR <span class="font-mono font-semibold text-[#E2B96F]">{{ $donation->utr_reference }}</span> recorded — thank you! Our desk will issue final verification shortly.</div>
                        @if ($donation->payment_screenshot_data)
                            <div class="flex items-center gap-3 pt-1">
                                <img src="{{ $donation->payment_screenshot_data }}" alt="Uploaded donation payment screenshot" class="w-12 h-12 object-cover rounded border border-white/10">
                                <span class="text-[11px] text-emerald-300 font-semibold">Screenshot Uploaded &check; ({{ $donation->payment_screenshot_name ?? 'payment-screenshot.jpg' }})</span>
                            </div>
                        @endif
                    </div>
                @endif

                <form id="donation_proof_form" action="{{ route('donation.submit-payment', $donation->donation_reference) }}" method="POST" enctype="multipart/form-data" class="space-y-3 pt-2 border-t border-white/[0.08]">
                    @csrf
                    <input type="hidden" id="donation_screenshot_data_client" name="payment_screenshot_data_client" value="">
                    <input type="hidden" id="donation_screenshot_name_client" name="payment_screenshot_name_client" value="">
                    <div class="flex flex-wrap gap-2">
                        <input type="text" id="donation_utr_input" name="utr_reference" value="{{ old('utr_reference', $donation->utr_reference) }}" required
                            minlength="6" maxlength="35" pattern="[A-Za-z0-9\-_]{6,35}"
                            title="6–35 alphanumeric characters or dashes (e.g. 12-digit UPI UTR)"
                            placeholder="Enter 12-digit UTR / UPI Ref (6–35 chars)"
                            class="w-full sm:w-auto sm:flex-grow sm:min-w-[200px] px-3 py-2 rounded-lg bg-[#1C283B] border border-white/[0.14] text-xs font-mono text-[#F5F3EE] placeholder:text-[#727C8C] focus:outline-none focus:border-[#D4AF37]">
                        <button type="submit" class="btn-obsidian-outline px-4 py-2 rounded-lg text-xs font-semibold">
                            {{ $donation->status === 'PAYMENT_SUBMITTED' ? 'Update Proof / Screenshot' : 'Confirm Payment & Submit Proof' }}
                        </button>
                    </div>
                    <div class="space-y-1">
                        <label for="donation_payment_screenshot" class="block text-[11px] font-semibold text-[#F5F3EE]">Upload UPI Screenshot (Optional &bull; Auto-Optimized JPG/PNG)</label>
                        <input type="file" id="donation_payment_screenshot" name="payment_screenshot" accept="image/jpeg,image/png,image/webp"
                            class="w-full text-xs text-[#9BA3B0] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-[#D4AF37]/40 file:text-[11px] file:font-semibold file:bg-[#111927] file:text-[#E2B96F] bg-[#1C283B] border border-white/[0.14] rounded-lg p-1.5 cursor-pointer">
                        <div id="donation_screenshot_status" class="text-[10px] text-[#9BA3B0]"></div>
                    </div>
                </form>
            </div>
        @else
            <div class="p-4 rounded-lg bg-[#111927] border border-[#D4AF37]/45 text-xs text-[#F5F3EE]">
                Official Acknowledgement confirmed on {{ $donation->acknowledged_at?->format('d M Y, h:i A') }}
                @if ($donation->utr_reference)
                    &bull; UTR: <span class="font-mono font-semibold text-[#E2B96F]">{{ $donation->utr_reference }}</span>
                @endif
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 no-print">
            @if ($isPaidOrSubmitted)
                <button onclick="window.print()" class="btn-obsidian-outline px-4 py-2 rounded-lg text-xs font-semibold">Print Acknowledgement</button>
            @else
                <span class="text-[11px] text-[#9BA3B0]">Submit UTR or screenshot above to unlock printable receipt</span>
            @endif
            <a href="{{ route('home') }}" class="text-xs font-semibold text-[#E2B96F] hover:underline">&larr; Return to Main Page</a>
        </div>
    </div>
</div>
</div>
<script>
    (function () {
        const meta = {
            deskPhone: @json($whatsappDeskPhone),
            ref: @json($donation->donation_reference),
            name: @json($donation->contact?->full_name ?? 'Supporter'),
            amount: @json($donation->formatted_amount),
            statusUrl: @json(route('donation.show', ['reference' => $donation->donation_reference]))
        };
        const proofForm = document.getElementById('donation_proof_form');
        const utrEl = document.getElementById('donation_utr_input');
        const fileEl = document.getElementById('donation_payment_screenshot');
        const clientDataEl = document.getElementById('donation_screenshot_data_client');
        const clientNameEl = document.getElementById('donation_screenshot_name_client');
        const statusEl = document.getElementById('donation_screenshot_status');
        const waBtn = document.getElementById('donation_wa_screenshot_btn');
        let compressionPromise = null;

        function syncWaLink() {
            if (!waBtn) return;
            const liveUtr = (utrEl?.value || '').trim();
            const text = [
                '*Joygivers • Raag-E-Ishq Payment Screenshot*',
                '',
                `• *Reference:* ${meta.ref}`,
                `• *Name:* ${meta.name}`,
                '• *Details:* Cause Donation (Zero Seats)',
                `• *Amount Paid:* ${meta.amount}`,
                `• *UTR / Ref:* ${liveUtr || 'Attached in screenshot below'}`,
                `• *Verification Link:* ${meta.statusUrl}`,
                '',
                'Attaching my UPI payment screenshot here for quick verification.'
            ].join('\n');
            waBtn.href = `https://wa.me/${meta.deskPhone}?text=${encodeURIComponent(text)}`;
        }

        utrEl?.addEventListener('input', syncWaLink);
        fileEl?.addEventListener('change', () => {
            const file = fileEl.files && fileEl.files[0];
            if (utrEl) {
                utrEl.required = !file;
            }
            if (!file) {
                compressionPromise = null;
                if (clientDataEl) clientDataEl.value = '';
                if (clientNameEl) clientNameEl.value = '';
                if (statusEl) statusEl.textContent = '';
                return;
            }
            if (statusEl) statusEl.textContent = 'Optimizing screenshot...';
            compressionPromise = window.joygiversCompressScreenshot(file).then((result) => {
                if (!result) return;
                if (clientNameEl) clientNameEl.value = result.name;
                if (result.dataUrl && result.dataUrl.startsWith('data:image/')) {
                    if (clientDataEl) clientDataEl.value = result.dataUrl;
                    fileEl.value = '';
                } else {
                    window.joygiversSwapInputFile(fileEl, result.file);
                    if (clientDataEl) clientDataEl.value = '';
                }
                if (statusEl) {
                    const kb = Math.max(1, Math.round((result.file?.size || 0) / 1024));
                    statusEl.textContent = `Ready (${kb} KB compressed)`;
                }
            });
        });

        proofForm?.addEventListener('submit', async (ev) => {
            if (compressionPromise) {
                ev.preventDefault();
                const btn = proofForm.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.textContent = 'Preparing screenshot...';
                }
                try { await compressionPromise; } finally { compressionPromise = null; }
                proofForm.submit();
            }
        });
    })();
</script>
@include('public.partials.screenshot-compressor-script')
@endsection
