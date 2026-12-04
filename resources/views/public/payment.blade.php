@extends('layouts.app')

@section('title', 'Reservation Hold & Payment — ' . $booking->booking_reference . ' | Raag-E-Ishq')

@section('content')
<div class="bg-[#0D141F] bg-[radial-gradient(ellipse_90%_55%_at_50%_-5%,rgba(37,99,235,0.28),transparent_68%),radial-gradient(circle_at_85%_85%,rgba(29,78,216,0.16),transparent_55%)] text-[#F5F3EE] py-10 sm:py-14 lg:py-16 px-5 sm:px-8 lg:px-10">
    <div class="max-w-3xl mx-auto space-y-6">
        <!-- Top Countdown Banner (Explicit Hold Timer + Expiry Warning) -->
        @if ($booking->is_attending)
            <div id="hold_countdown_banner" class="relative p-4 sm:p-5 pr-14 sm:pr-14 rounded-xl bg-[#162030] bg-gradient-to-br from-[#0F2752] via-[#13294B] to-[#162030] text-[#F5F3EE] border border-[#D4AF37]/50 shadow-lg shadow-blue-950/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <a href="{{ route('home') }}"
                    aria-label="Close and return to main page"
                    title="Close &amp; return to main page"
                    class="no-print absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-[#09152B] hover:bg-[#D4AF37] text-[#F5F3EE] hover:text-[#0B0D10] border border-[#D4AF37]/45 flex items-center justify-center transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
                <div class="space-y-2.5">
                    <div class="text-[11px] uppercase tracking-[0.16em] text-[#E2B96F] font-semibold">
                        {{ $booking->isPaymentSubmitted() ? 'Stage 3 of 6 • Payment Proof Under Review' : 'Stage 2 of 6 • Temporary Seat Hold Active' }}
                    </div>
                    <h2 class="font-serif-display text-lg sm:text-xl font-semibold text-[#F5F3EE] leading-[1.38]">
                        @if ($booking->isPaymentSubmitted())
                            Payment Proof Received — Verification Pending
                        @else
                            Your seats are held for {{ $holdMinutes }} minutes while awaiting payment
                        @endif
                    </h2>
                    <p class="text-xs text-[#9BA3B0] pt-0.5 leading-relaxed">
                        @if ($booking->isPaymentSubmitted())
                            Your selected seats remain reserved while Joygivers Finance Desk verifies your payment. Steps 4–6 (<strong class="text-[#E2B96F]">Payment Verified &rarr; Booking Confirmed &rarr; Tickets Issued</strong>) unlock automatically once approved.
                        @else
                            Unpaid holds automatically release at <strong class="text-[#E2B96F]">{{ $booking->hold_expires_at?->format('h:i A') ?? 'expiry' }}</strong> back into public inventory.
                        @endif
                    </p>
                </div>
                <div class="flex-shrink-0 text-left sm:text-right bg-[#111927] border border-[#D4AF37]/40 rounded-lg px-4 py-2.5 min-w-[140px]">
                    @if ($booking->isPaymentSubmitted())
                        <div class="text-[10px] uppercase tracking-wider text-emerald-300 font-semibold">Verification Window</div>
                        <div class="font-mono text-lg font-semibold text-[#E2B96F] tracking-wide">Seats Held</div>
                    @else
                        <div class="text-[10px] uppercase tracking-wider text-[#9BA3B0]">Remaining Hold Time</div>
                        <div id="countdown_clock" class="font-mono text-2xl font-semibold text-[#E2B96F] tracking-wider">
                            {{ str_pad((string) floor($remainingSeconds / 60), 2, '0', STR_PAD_LEFT) }}:{{ str_pad((string) ($remainingSeconds % 60), 2, '0', STR_PAD_LEFT) }}
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Header -->
        <div class="text-center space-y-3.5">
            <div class="leading-none">
                <img src="{{ asset('images/raag-e-ishq-logo.png') }}?v={{ @filemtime(public_path('images/raag-e-ishq-logo.png')) ?: '20261204' }}"
                     alt="Raag-E-Ishq"
                     width="1024"
                     height="237"
                     class="h-9 sm:h-11 w-auto mx-auto object-contain" />
                <p class="text-[11px] sm:text-xs uppercase tracking-[0.2em] font-semibold text-[#E2B96F] pt-1.5">Music for Education</p>
            </div>
            <span class="inline-block px-3 py-1 rounded-lg bg-[#162030] border border-[#D4AF37]/40 text-[#E2B96F] text-xs font-semibold uppercase tracking-wider">
                {{ $booking->isPaymentSubmitted() ? 'Payment Submitted — Awaiting Admin Verification' : 'Reservation Request — Awaiting Payment' }}
            </span>
            <h1 class="text-3xl sm:text-4xl font-semibold text-[#F5F3EE] font-serif-display leading-[1.36]">
                Complete Payment for Your Reservation
            </h1>
            <p class="text-xs text-[#9BA3B0]">
                Booking Reference: <span class="font-mono text-[#E2B96F] font-bold text-sm bg-[#162030] px-2.5 py-0.5 rounded border border-[#D4AF37]/40">{{ $booking->booking_reference }}</span>
                <span class="block mt-1.5 text-[11px] text-[#9BA3B0]">(Your reservation is only confirmed once payment verification completes.)</span>
            </p>
        </div>

        <!-- 6-Stage Reservation Lifecycle Progress -->
        <div class="p-5 sm:p-6 rounded-xl bg-[#162030] border border-white/[0.1] space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/[0.08] pb-2.5">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-[#F5F3EE]">Reservation &amp; Verification Status</h2>
                <span class="text-[11px] font-medium text-[#E2B96F]" id="polling_status">Checking verification status automatically...</span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
                @foreach ($booking->lifecycle_stages as $idx => $stage)
                    <div class="p-2.5 rounded-lg border text-left {{ $stage['state'] === 'completed' ? 'bg-[#111927] border-[#D4AF37]/50' : ($stage['state'] === 'active' ? 'bg-[#1C283B] text-[#F5F3EE] border-[#D4AF37] shadow-sm shadow-[#D4AF37]/15' : 'bg-[#0D141F]/80 border-white/[0.08] text-[#9BA3B0]') }}">
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="w-4 h-4 rounded-full text-[10px] font-bold flex items-center justify-center {{ $stage['state'] === 'completed' ? 'bg-[#D4AF37] text-[#0B0D10]' : ($stage['state'] === 'active' ? 'bg-[#E2B96F] text-[#0B0D10]' : 'bg-[#162030] text-[#9BA3B0] border border-white/[0.1]') }}">
                                {{ $stage['state'] === 'completed' ? '✓' : ($idx + 1) }}
                            </span>
                            <span class="text-[10px] font-mono opacity-80">STEP {{ $idx + 1 }}</span>
                        </div>
                        <div class="text-[11px] font-semibold leading-snug {{ $stage['state'] === 'active' ? 'text-[#F5F3EE]' : ($stage['state'] === 'completed' ? 'text-[#E2B96F]' : 'text-[#9BA3B0]') }}">
                            {{ $stage['label'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Two-Column UPI QR + UTR Proof Submission -->
        <div class="grid md:grid-cols-12 gap-6 items-start">
            <!-- Left: UPI QR & Payment Instructions -->
            <div class="md:col-span-6 p-6 rounded-xl bg-[#162030] border border-white/[0.1] space-y-4 text-center">
                <div class="text-xs font-semibold uppercase tracking-wider text-[#E2B96F]">Scan &amp; Pay via UPI</div>
                <div class="inline-block p-3 bg-white rounded-lg border border-[#D4AF37]/45 shadow-sm">
                    {!! $qrSvg !!}
                </div>
                <div class="space-y-1 text-xs">
                    <div class="text-lg font-serif-display font-semibold text-[#F5F3EE]">Pay <span class="text-[#E2B96F]">{{ $booking->formatted_total }}</span></div>
                    <div class="text-[#9BA3B0]">UPI ID: <strong class="font-mono text-[#F5F3EE]">{{ $upiVpa }}</strong></div>
                    <div class="text-[#9BA3B0]">Payee: <span class="text-[#F5F3EE]">{{ $upiPayee }}</span></div>
                </div>
                <div class="flex flex-wrap justify-center gap-2 pt-1">
                    <a href="{{ $paymentAttempt->qr_payload }}"
                        class="btn-antique-gold px-4 py-2 rounded-lg text-xs font-semibold transition">
                        Open UPI App to Pay &rarr;
                    </a>
                    <a id="wa_screenshot_btn_left" href="{{ $whatsappScreenshotUrl }}"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#16A34A] hover:bg-[#15803D] text-white text-xs font-semibold transition shadow-sm">
                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>Send Payment Screenshot on WhatsApp &rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Right: Submit UTR / Screenshot Proof + Booking Summary -->
            <div class="md:col-span-6 space-y-5">
                <div class="p-6 rounded-xl bg-[#162030] border border-white/[0.1] space-y-4">
                    <div class="space-y-2">
                        <h3 class="font-serif-display text-xl font-semibold text-[#F5F3EE] leading-[1.35]">Submit UTR / Payment Screenshot</h3>
                        <p class="text-xs text-[#9BA3B0] leading-relaxed">After completing your UPI payment, enter your 12-digit UTR and optionally upload a screenshot here or share it directly with our WhatsApp Payment Desk for instant verification.</p>
                    </div>

                    <form id="payment_proof_form" action="{{ route('booking.submit-payment', $booking->booking_reference) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <input type="hidden" id="payment_screenshot_data_client" name="payment_screenshot_data_client" value="">
                        <input type="hidden" id="payment_screenshot_name_client" name="payment_screenshot_name_client" value="">
                        <div class="space-y-1">
                            <label for="utr_reference" class="block text-xs font-semibold text-[#F5F3EE]">UTR / Transaction Reference <span id="utr_required_star" class="text-[#D4AF37]">*</span></label>
                            <input type="text" id="utr_reference" name="utr_reference" value="{{ old('utr_reference', $booking->utr_reference) }}" required
                                minlength="6" maxlength="35" pattern="[A-Za-z0-9\-_]{6,35}"
                                title="6–35 alphanumeric characters or dashes (e.g. 12-digit UPI UTR)"
                                placeholder="e.g. 432918273645 (6–35 chars)"
                                class="w-full px-3.5 py-2.5 rounded-lg bg-[#1C283B] border border-white/[0.14] text-sm font-mono text-[#F5F3EE] placeholder:text-[#727C8C] focus:outline-none focus:border-[#D4AF37]">
                            <p class="text-[10px] text-[#9BA3B0]">Standard 12-digit UPI UTR or bank ref (6–35 chars, no spaces).</p>
                        </div>
                        <div class="space-y-1.5">
                            <label for="payment_screenshot" class="block text-xs font-semibold text-[#F5F3EE]">Upload UPI Screenshot (Optional &bull; Auto-Optimized JPG/PNG)</label>
                            <input type="file" id="payment_screenshot" name="payment_screenshot" accept="image/jpeg,image/png,image/webp"
                                class="w-full text-xs text-[#9BA3B0] file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border file:border-[#D4AF37]/40 file:text-xs file:font-semibold file:bg-[#111927] file:text-[#E2B96F] hover:file:bg-[#1C283B] bg-[#1C283B] border border-white/[0.14] rounded-lg p-1.5 cursor-pointer">
                            <div id="payment_screenshot_preview_wrap" class="hidden pt-1.5">
                                <div class="inline-flex items-center gap-3 p-2 rounded-lg bg-[#111927] border border-[#D4AF37]/40">
                                    <img id="payment_screenshot_preview_img" src="" alt="Selected payment screenshot" class="w-14 h-14 object-cover rounded border border-white/10">
                                    <div class="text-[11px] space-y-1">
                                        <div id="payment_screenshot_preview_name" class="font-mono text-[#E2B96F] max-w-[180px] truncate"></div>
                                        <div id="payment_screenshot_status" class="text-[10px] text-[#9BA3B0]"></div>
                                        <button type="button" id="clear_payment_screenshot_btn" class="text-rose-300 hover:underline font-semibold">Remove</button>
                                    </div>
                                </div>
                            </div>
                            <div id="saved_screenshot_card" class="{{ $booking->payment_screenshot_data ? '' : 'hidden' }} flex items-center gap-3 p-2.5 rounded-lg bg-[#111927] border border-emerald-500/35">
                                <img id="saved_screenshot_img" src="{{ $booking->payment_screenshot_data ?? '' }}" alt="Uploaded payment screenshot" class="w-14 h-14 object-cover rounded border border-white/10">
                                <div class="text-[11px] space-y-0.5">
                                    <div class="text-emerald-300 font-semibold">Screenshot Uploaded &amp; Saved in CRM &check;</div>
                                    <div id="saved_screenshot_name" class="text-[#9BA3B0] font-mono">{{ $booking->payment_screenshot_name ?? 'payment-screenshot.jpg' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <label for="payment_screenshot_reference" class="block text-xs font-semibold text-[#F5F3EE]">Payment App / Note (Optional &bull; max 80 chars)</label>
                            <input type="text" id="payment_screenshot_reference" name="payment_screenshot_reference" value="{{ old('payment_screenshot_reference', $booking->payment_screenshot_reference) }}"
                                maxlength="80"
                                placeholder="e.g. GPay from +91 98... or sent screenshot on WhatsApp"
                                class="w-full px-3.5 py-2.5 rounded-lg bg-[#1C283B] border border-white/[0.14] text-xs text-[#F5F3EE] placeholder:text-[#727C8C] focus:outline-none focus:border-[#D4AF37]">
                        </div>
                        <button type="submit" class="btn-antique-gold w-full py-2.5 px-5 rounded-lg text-xs font-semibold transition">
                            {{ $booking->isPaymentSubmitted() ? 'Update Payment Proof / Screenshot' : 'Submit Payment Proof & Notify Desk' }}
                        </button>
                        <a id="wa_screenshot_btn_form" href="{{ $whatsappScreenshotUrl }}"
                            target="_blank" rel="noopener noreferrer"
                            class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-lg bg-[#111927] hover:bg-[#16A34A]/15 border border-[#16A34A]/55 text-[#4ADE80] text-xs font-semibold transition">
                            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            <span>Send Screenshot &amp; UTR on WhatsApp Desk &rarr;</span>
                        </a>
                    </form>
                </div>

                <!-- Summary Card -->
                <div class="p-5 rounded-xl bg-[#162030] border border-white/[0.1] space-y-3 text-xs">
                    <div class="flex justify-between items-start gap-3 pb-2.5 border-b border-white/[0.08]">
                        <div class="min-w-0">
                            <div class="text-[#E2B96F] uppercase tracking-wider text-[10px] font-semibold">Guest</div>
                            <div class="font-semibold text-[#F5F3EE] text-sm truncate">{{ $booking->contact->full_name }}</div>
                            <div class="text-[#9BA3B0] font-mono break-words">{{ $booking->contact->phone }} &bull; {{ $booking->contact->email }}</div>
                        </div>
                        <span class="flex-shrink-0 px-2.5 py-0.5 rounded bg-[#111927] border border-[#D4AF37]/40 text-[#E2B96F] font-semibold">
                            {{ $booking->is_attending ? 'In-Person' : 'Supporter' }}
                        </span>
                    </div>

                    @foreach ($booking->items as $item)
                        <div class="p-2.5 rounded-lg bg-[#111927] border border-white/[0.06] space-y-1">
                            <div class="flex justify-between text-[#9BA3B0]">
                                <span>{{ $item->category->name }} &times; {{ $item->quantity }}</span>
                                <span class="font-semibold text-[#F5F3EE]">{{ '₹' . number_format($item->subtotal_paise / 100, 0) }}</span>
                            </div>
                            @if (is_array($item->seat_codes) && !empty($item->seat_codes))
                                <div class="text-[11px] font-mono text-[#E2B96F]">
                                    Seats: {{ implode(', ', $item->seat_codes) }}
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <div class="pt-2 border-t border-white/[0.08] flex justify-between items-center text-sm font-semibold text-[#F5F3EE]">
                        <span>Total Amount</span>
                        <span class="font-serif-display text-xl text-[#E2B96F]">₹{{ $rupeesFormatted }}</span>
                    </div>

                    <p class="pt-2 border-t border-white/[0.08] text-[11px] leading-relaxed text-[#9BA3B0]">
                        As this is a charitable fundraising event, all confirmed and paid bookings are non-refundable. Ticket transfers to another guest are permitted prior to the event.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        let remaining = {{ (int) $remainingSeconds }};
        const clockEl = document.getElementById('countdown_clock');
        const statusEndpoint = "{{ route('booking.status', ['reference' => $booking->booking_reference]) }}";
        const confirmedUrl = "{{ route('booking.confirmed', ['reference' => $booking->booking_reference]) }}";
        const eventUrl = "{{ route('event.show') }}";

        function renderClock() {
            if (!clockEl) return;
            const mins = String(Math.floor(Math.max(0, remaining) / 60)).padStart(2, '0');
            const secs = String(Math.max(0, remaining) % 60).padStart(2, '0');
            clockEl.textContent = `${mins}:${secs}`;
        }

        if (clockEl && remaining > 0) {
            setInterval(() => {
                if (remaining > 0) {
                    remaining -= 1;
                    renderClock();
                }
            }, 1000);
        }

        function checkPaymentStatus() {
            fetch(statusEndpoint)
                .then(res => res.json())
                .then(data => {
                    if (typeof data.remaining_seconds === 'number') {
                        remaining = data.remaining_seconds;
                        renderClock();
                    }
                    const statusEl = document.getElementById('polling_status');
                    if (data.confirmed) {
                        if (statusEl) statusEl.textContent = 'Payment verified! Loading your QR Entry Passes...';
                        window.location.href = confirmedUrl;
                    } else if (data.hold_expired) {
                        if (statusEl) statusEl.textContent = 'Seat hold expired — returning to seat selection...';
                        window.location.href = eventUrl;
                    } else if (data.payment_submitted && statusEl) {
                        statusEl.textContent = 'UTR received — awaiting Admin verification...';
                    } else if (data.reconciliation && statusEl) {
                        statusEl.textContent = 'Payment received — routed to reconciliation review.';
                    }
                })
                .catch(() => {});
        }
        setInterval(checkPaymentStatus, 4500);

        const waBaseMeta = {
            deskPhone: @json($whatsappDeskPhone),
            ref: @json($booking->booking_reference),
            name: @json($booking->contact?->full_name ?? 'Guest'),
            details: @json($itemsSummary),
            amount: @json('₹' . $rupeesFormatted),
            statusUrl: @json(route('booking.payment', ['reference' => $booking->booking_reference]))
        };
        const proofForm = document.getElementById('payment_proof_form');
        const utrInput = document.getElementById('utr_reference');
        const utrStar = document.getElementById('utr_required_star');
        const fileInput = document.getElementById('payment_screenshot');
        const clientDataInput = document.getElementById('payment_screenshot_data_client');
        const clientNameInput = document.getElementById('payment_screenshot_name_client');
        const previewWrap = document.getElementById('payment_screenshot_preview_wrap');
        const previewImg = document.getElementById('payment_screenshot_preview_img');
        const previewName = document.getElementById('payment_screenshot_preview_name');
        const screenshotStatusEl = document.getElementById('payment_screenshot_status');
        const savedCard = document.getElementById('saved_screenshot_card');
        const savedImg = document.getElementById('saved_screenshot_img');
        const savedNameEl = document.getElementById('saved_screenshot_name');
        const clearFileBtn = document.getElementById('clear_payment_screenshot_btn');
        const waBtns = [document.getElementById('wa_screenshot_btn_left'), document.getElementById('wa_screenshot_btn_form')].filter(Boolean);
        let compressionPromise = null;

        function refreshWhatsAppScreenshotUrls() {
            const liveUtr = (utrInput?.value || '').trim();
            const lines = [
                '*Joygivers • Raag-E-Ishq Payment Screenshot*',
                '',
                `• *Reference:* ${waBaseMeta.ref}`,
                `• *Name:* ${waBaseMeta.name}`,
                waBaseMeta.details ? `• *Details:* ${waBaseMeta.details}` : null,
                `• *Amount Paid:* ${waBaseMeta.amount}`,
                `• *UTR / Ref:* ${liveUtr || 'Attached in screenshot below'}`,
                `• *Verification Link:* ${waBaseMeta.statusUrl}`,
                '',
                'Attaching my UPI payment screenshot here for quick verification.'
            ].filter((line) => line !== null);
            const url = `https://wa.me/${waBaseMeta.deskPhone}?text=${encodeURIComponent(lines.join('\n'))}`;
            waBtns.forEach((btn) => { btn.href = url; });
        }

        utrInput?.addEventListener('input', refreshWhatsAppScreenshotUrls);

        async function autoUploadPreparedScreenshot(result) {
            if (!proofForm || !result) return;
            const csrfToken = proofForm.querySelector('input[name="_token"]')?.value || '';
            const payload = new FormData();
            const utrVal = (utrInput?.value || '').trim();
            if (utrVal.length >= 6 && utrVal.length <= 35 && /^[A-Za-z0-9\-_]+$/.test(utrVal)) {
                payload.append('utr_reference', utrVal);
            }
            const noteVal = (document.getElementById('payment_screenshot_reference')?.value?.trim() || '').slice(0, 80);
            if (noteVal) {
                payload.append('payment_screenshot_reference', noteVal);
            }
            if (result.dataUrl && result.dataUrl.startsWith('data:image/')) {
                payload.append('payment_screenshot_data_client', result.dataUrl);
                payload.append('payment_screenshot_name_client', result.name || 'payment-screenshot.jpg');
            } else if (result.file) {
                payload.append('payment_screenshot', result.file, result.name || 'payment-screenshot.jpg');
            } else {
                return;
            }

            if (screenshotStatusEl) {
                screenshotStatusEl.textContent = 'Saving screenshot to your booking...';
                screenshotStatusEl.className = 'text-[10px] text-[#E2B96F]';
            }

            try {
                const res = await fetch(proofForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: payload,
                });
                const json = await res.json().catch(() => ({}));
                if (res.ok && json.screenshot_uploaded) {
                    if (screenshotStatusEl) {
                        screenshotStatusEl.textContent = 'Saved to booking & visible in CRM ✓';
                        screenshotStatusEl.className = 'text-[10px] text-emerald-300 font-semibold';
                    }
                    if (savedImg && (json.screenshot_data || result.dataUrl)) {
                        savedImg.src = json.screenshot_data || result.dataUrl;
                    }
                    if (savedNameEl) {
                        savedNameEl.textContent = json.screenshot_name || result.name || 'payment-screenshot.jpg';
                    }
                    savedCard?.classList.remove('hidden');
                    const statusPoll = document.getElementById('polling_status');
                    if (statusPoll) {
                        statusPoll.textContent = 'Screenshot received — awaiting Admin verification...';
                    }
                    // Keep form clean if user still enters UTR after auto-save
                    if (clientDataInput) clientDataInput.value = json.screenshot_data || result.dataUrl || '';
                } else if (screenshotStatusEl) {
                    screenshotStatusEl.textContent = json?.message || 'Ready — click Submit below to upload';
                    screenshotStatusEl.className = 'text-[10px] text-amber-300';
                }
            } catch {
                if (screenshotStatusEl) {
                    screenshotStatusEl.textContent = 'Ready — click Submit below to upload';
                    screenshotStatusEl.className = 'text-[10px] text-amber-300';
                }
            }
        }

        fileInput?.addEventListener('change', () => {
            const file = fileInput.files && fileInput.files[0];
            if (!file) {
                compressionPromise = null;
                if (clientDataInput) clientDataInput.value = '';
                if (clientNameInput) clientNameInput.value = '';
                if (utrInput) utrInput.required = true;
                if (utrStar) utrStar.classList.remove('hidden');
                previewWrap?.classList.add('hidden');
                return;
            }

            if (utrInput) utrInput.required = false;
            if (utrStar) utrStar.classList.add('hidden');
            if (previewName) previewName.textContent = file.name;
            if (screenshotStatusEl) {
                screenshotStatusEl.textContent = 'Optimizing screenshot for upload...';
                screenshotStatusEl.className = 'text-[10px] text-[#9BA3B0]';
            }
            previewWrap?.classList.remove('hidden');

            compressionPromise = window.joygiversCompressScreenshot(file).then(async (result) => {
                if (!result) return;
                if (previewImg && result.dataUrl) previewImg.src = result.dataUrl;
                if (clientNameInput) clientNameInput.value = result.name;

                if (result.dataUrl && result.dataUrl.startsWith('data:image/')) {
                    if (clientDataInput) clientDataInput.value = result.dataUrl;
                    // Clear raw oversized file so POST relies on compact compressed payload cleanly
                    fileInput.value = '';
                } else {
                    window.joygiversSwapInputFile(fileInput, result.file);
                    if (clientDataInput) clientDataInput.value = '';
                }

                await autoUploadPreparedScreenshot(result);
            });
        });

        waBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                if (compressionPromise) {
                    compressionPromise.catch(() => {});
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

        clearFileBtn?.addEventListener('click', () => {
            compressionPromise = null;
            if (fileInput) fileInput.value = '';
            if (clientDataInput) clientDataInput.value = '';
            if (clientNameInput) clientNameInput.value = '';
            if (utrInput) utrInput.required = !(savedCard && !savedCard.classList.contains('hidden'));
            if (utrStar && !(savedCard && !savedCard.classList.contains('hidden'))) {
                utrStar.classList.remove('hidden');
            }
            if (screenshotStatusEl) screenshotStatusEl.textContent = '';
            previewWrap?.classList.add('hidden');
            if (previewImg) previewImg.src = '';
        });
    })();
</script>
@include('public.partials.screenshot-compressor-script')
@endsection
