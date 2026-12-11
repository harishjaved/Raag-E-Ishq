@extends('layouts.app')

@section('title', 'Raag-E-Ishq QR Entry Pass — ' . $booking->contact->full_name)
@section('og_image', ($tickets->first() && isset($tickets->first()->og_qr_url)) ? $tickets->first()->og_qr_url : asset('images/programme-instruments.jpg'))
@section('og_description', 'Official QR Entry Pass for Raag-E-Ishq Live Concert at Chavara Hall, Kochi. Organized by Joygivers for supporting education.')

@section('content')
<style>
@media print {
    @page { size: A4 portrait; margin: 12mm; }
    header, footer, nav, .no-print, .success-banner, .support-card {
        display: none !important;
    }
    body, html {
        background: #ffffff !important;
        color: #000000 !important;
        padding: 0 !important;
        margin: 0 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .max-w-2xl {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    .printable-ticket {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
        border: 2px dashed #0D141F !important;
        border-radius: 10px !important;
        padding: 20px !important;
        margin-bottom: 24px !important;
        background: #ffffff !important;
        color: #000000 !important;
        box-shadow: none !important;
    }
    .printable-ticket * { color: #000000 !important; }
    .printable-ticket .ticket-tag {
        background: #F5F3EE !important;
        border: 1px solid #0D141F !important;
        color: #000000 !important;
        font-weight: 700 !important;
    }
    .printable-ticket .qr-box {
        border: 1px solid #94a3b8 !important;
        background: #ffffff !important;
    }
    .print-only-header { display: block !important; }
}
@media screen {
    .print-only-header { display: none !important; }
}
</style>

<div class="bg-[#0D141F] bg-[radial-gradient(ellipse_90%_55%_at_50%_-5%,rgba(37,99,235,0.28),transparent_68%),radial-gradient(circle_at_85%_85%,rgba(29,78,216,0.16),transparent_55%)] text-[#F5F3EE] py-10 sm:py-14 lg:py-16 px-5 sm:px-8 lg:px-10">
    <div class="max-w-2xl mx-auto space-y-8">
        <!-- Success Banner (Screen Only) -->
        <div class="success-banner relative p-6 sm:p-8 rounded-xl bg-[#162030] bg-gradient-to-br from-[#0F2752] via-[#13294B] to-[#162030] text-[#F5F3EE] border border-[#D4AF37]/50 shadow-lg shadow-blue-950/40 text-center space-y-3">
            <a href="{{ route('home') }}"
                aria-label="Close ticket view and go to main page"
                title="Close &amp; go to main page"
                class="no-print absolute top-4 right-4 w-9 h-9 rounded-full bg-[#0D141F] hover:bg-[#D4AF37] text-[#F5F3EE] hover:text-[#0B0D10] border border-[#D4AF37]/40 flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </a>
            <div class="w-11 h-11 mx-auto rounded-full bg-[#D4AF37]/20 text-[#E2B96F] flex items-center justify-center border border-[#D4AF37]/45">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div class="leading-none pt-1">
                <img src="{{ asset('images/raag-e-ishq-logo-transparent.png') }}?v={{ @filemtime(public_path('images/raag-e-ishq-logo-transparent.png')) ?: '20261204' }}"
                     alt="Raag-e-Ishq. Music for a purpose."
                     width="3371"
                     height="1021"
                     class="w-40 sm:w-48 h-auto max-w-full mx-auto object-contain" />
            </div>
            <h1 class="text-2xl sm:text-3xl font-semibold text-[#F5F3EE] font-serif-display leading-[1.36] pt-1">
                @if ($booking->is_attending)
                    Payment Verified &amp; Tickets Confirmed
                @else
                    Payment Verified &amp; Contribution Acknowledged
                @endif
            </h1>
            <p class="text-xs text-[#9BA3B0] max-w-md mx-auto leading-relaxed pt-0.5">
                @if ($booking->is_attending)
                    Your individual QR Entry Passes are ready. Please present each QR code at Chavara Hall gate check-in.
                @else
                    Thank you for supporting JoyGivers’ initiatives in aid of supporting education! Your contribution has been verified.
                @endif
            </p>
            <div class="pt-1 text-xs text-[#9BA3B0]">
                Booking Reference: <span class="font-mono text-[#E2B96F] font-semibold">{{ $booking->booking_reference }}</span>
            </div>
        </div>

        @if ($booking->is_attending)
            <!-- Ticket Passes Section -->
            <div class="space-y-5">
                <div class="no-print flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                    <div class="space-y-1.5">
                        <h2 class="text-xl font-semibold text-[#F5F3EE] font-serif-display leading-[1.35]">Your QR Entry Passes ({{ $tickets->count() }})</h2>
                        <p class="text-xs text-[#9BA3B0]">Save your QR Entry Pass to your phone or print for gate entry.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button onclick="window.print()" class="btn-antique-gold text-xs font-semibold px-4 py-2 rounded-lg transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            <span>Print All Passes / Save as PDF</span>
                        </button>
                        <a href="{{ route('home') }}"
                            aria-label="Go to main page"
                            title="Go to main page"
                            class="btn-obsidian-outline inline-flex items-center gap-1.5 text-xs font-semibold px-3.5 py-2 rounded-lg transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span>Main Page</span>
                        </a>
                    </div>
                </div>

                @foreach ($tickets as $ticket)
                    <div class="printable-ticket p-6 rounded-xl bg-[#162030] border border-white/[0.1] space-y-4">
                        <!-- Print-Only Ticket Header -->
                        <div class="print-only-header text-center pb-3 border-b-2 border-[#0D141F] space-y-1">
                            <div class="text-[11px] font-bold uppercase tracking-widest">Joygivers Presents</div>
                            <div class="leading-none">
                                <img src="{{ asset('images/raag-e-ishq-logo-transparent.png') }}?v={{ @filemtime(public_path('images/raag-e-ishq-logo-transparent.png')) ?: '20261204' }}"
                                     alt="Raag-e-Ishq. Music for a purpose."
                                     width="3371"
                                     height="1021"
                                     class="w-40 h-auto max-w-full rounded-lg bg-[#0D141F] px-2.5 py-2 mx-auto object-contain" />
                            </div>
                            <div class="text-[11px] font-bold uppercase tracking-wider">Official Entry Pass &bull; 17 January 2027 (Sunday) &bull; {{ \App\Support\ConcertSchedule::hours() }} &bull; Chavara Hall, Kochi</div>
                        </div>

                        <div class="flex flex-col sm:flex-row items-center gap-6 justify-between">
                            <div class="space-y-2.5 text-center sm:text-left flex-grow">
                                <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded bg-[#111927] border border-[#D4AF37]/45 text-[#E2B96F] text-[10px] font-semibold uppercase tracking-wider ticket-tag">
                                    {{ $ticket->category->name }} &bull; Admit 1
                                </div>
                                <div class="text-xl font-semibold text-[#F5F3EE] font-serif-display leading-[1.35]">{{ $ticket->attendee_name }}</div>
                                <div class="text-xs text-[#9BA3B0] space-y-1 pt-0.5">
                                    <div>Venue: <span class="text-[#F5F3EE] font-medium">Chavara Hall, Near South Rly Stn, Kochi</span></div>
                                    @if (!empty($ticket->seat_code))
                                        <div>Seat Number: <span class="font-mono text-[#E2B96F] font-bold px-2 py-0.5 rounded bg-[#111927] border border-[#D4AF37]/40">{{ $ticket->seat_code }}</span></div>
                                    @endif
                                    <div>Pass Number: <span class="font-mono text-[#E2B96F] font-semibold">{{ $ticket->ticket_number }}</span></div>
                                    <div>Booking Ref: <span class="font-mono text-[#F5F3EE] font-semibold">{{ $booking->booking_reference }}</span></div>
                                    <div>Status: <span class="text-[#E2B96F] font-semibold uppercase">{{ $ticket->status }}</span></div>
                                </div>
                            </div>

                            <!-- Unique QR Entry Pass -->
                            <div class="flex-shrink-0 text-center space-y-1">
                                <div class="qr-box p-2.5 bg-white rounded-lg border border-[#D4AF37]/45 inline-block max-w-[165px] [&>svg]:w-full [&>svg]:h-auto">
                                    {!! $ticket->qr_svg !!}
                                </div>
                                <div class="text-[9px] uppercase tracking-wider text-[#E2B96F] font-semibold">QR Entry Pass</div>
                            </div>
                        </div>

                        <div class="no-print pt-3 border-t border-white/[0.08] flex flex-wrap items-center justify-between gap-2 text-xs">
                            <span class="text-[11px] text-[#9BA3B0]">Admit 1 &bull; Single gate check-in</span>
                            <div class="flex items-center gap-2">
                                <a href="{{ $ticket->qr_download_url ?? ($ticket->qr_data_uri ?? '#') }}" download="Raag-E-Ishq-{{ $ticket->ticket_number }}-QR.svg"
                                    class="btn-antique-gold px-3 py-1.5 rounded-lg text-xs font-semibold transition flex items-center gap-1.5">
                                    <span>Download QR</span>
                                </a>

                                @if (isset($ticket->download_url))
                                    <a href="{{ $ticket->download_url }}" target="_blank"
                                        class="btn-obsidian-outline px-3 py-1.5 rounded-lg text-xs font-semibold transition flex items-center gap-1.5">
                                        <span>View / Print Pass</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Non-Attending Official Contribution & Supporter Receipt -->
            <div class="printable-ticket p-6 sm:p-8 rounded-xl bg-[#162030] border border-white/[0.1] space-y-6 text-center sm:text-left">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-white/[0.08] gap-4">
                    <div class="space-y-2">
                        <span class="inline-block px-2.5 py-1 rounded bg-[#111927] border border-[#D4AF37]/45 text-[#E2B96F] text-[11px] font-semibold uppercase tracking-wider ticket-tag">
                            Official Supporter Receipt
                        </span>
                        <h2 class="text-2xl font-semibold text-[#F5F3EE] font-serif-display leading-[1.35]">{{ $booking->contact->full_name }}</h2>
                        <p class="text-xs text-[#9BA3B0]">Attendance: <span class="text-[#E2B96F] font-semibold">Non-Attending Contribution</span></p>
                        <p class="text-xs text-[#9BA3B0]">Booking Reference: <span class="font-mono text-[#F5F3EE] font-semibold">{{ $booking->booking_reference }}</span></p>
                    </div>
                    <button onclick="window.print()" class="no-print btn-obsidian-outline self-start sm:self-auto text-xs font-semibold px-4 py-2 rounded-lg transition">
                        Print Official Receipt
                    </button>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="text-[#E2B96F] font-semibold uppercase tracking-wider text-[10px]">Contribution Breakdown</div>
                    @foreach ($booking->items as $item)
                        <div class="flex justify-between text-[#9BA3B0] py-1.5 border-b border-white/[0.08]">
                            <span>{{ $item->category->name }} Supporter &times; {{ $item->quantity }}</span>
                            <span class="font-mono text-[#F5F3EE] font-semibold">₹{{ number_format($item->subtotal_paise / 100, 0) }}</span>
                        </div>
                    @endforeach
                    <div class="flex justify-between text-sm font-semibold text-[#F5F3EE] pt-2">
                        <span>Total Contribution Received</span>
                        <span class="font-mono text-lg text-[#E2B96F]">{{ $booking->formatted_total }}</span>
                    </div>
                </div>

                <div class="p-4 rounded-lg bg-[#111927] border border-white/[0.08] text-xs text-[#9BA3B0] space-y-1">
                    <div class="font-semibold text-[#F5F3EE]">Joygivers Charitable Initiative Notice</div>
                    <p>
                        Your contribution has been recorded in our patron ledger with zero hall seating deducted. Proceeds directly go towards supporting education initiatives.
                    </p>
                </div>
            </div>
        @endif

        <!-- Support Card (Screen Only) -->
        <div class="support-card no-print p-6 rounded-xl bg-[#162030] border border-white/[0.1] text-center space-y-3">
            @if (!empty($booking->contact->email))
                <p class="text-xs text-[#9BA3B0]">A confirmation copy has been sent to <strong class="text-[#F5F3EE]">{{ $booking->contact->email }}</strong>.</p>
            @endif
            <p class="text-[11px] text-[#9BA3B0] leading-relaxed">
                As this is a charitable fundraising event, all confirmed and paid bookings are non-refundable. Ticket transfers to another guest are permitted prior to the event; in the unlikely event of cancellation or postponement, full refunds or rescheduled dates will be offered.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-1">
                <a href="https://wa.me/919895126810?text={{ urlencode('Hi Joygivers, I have an enquiry regarding my confirmed booking ' . $booking->booking_reference) }}"
                    target="_blank" rel="noopener noreferrer" class="contact-icon" aria-label="WhatsApp booking support" title="WhatsApp booking support">
                    <img src="{{ asset('images/social-whatsapp.svg') }}" alt="" width="20" height="20" class="shrink-0" />
                </a>
                <a href="mailto:Joygivers2022@gmail.com?subject={{ urlencode('Enquiry: Booking ' . $booking->booking_reference) }}"
                    class="contact-icon" aria-label="Email booking support" title="Email booking support">
                    <img src="{{ asset('images/contact-email.svg') }}" alt="" width="24" height="24" />
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
