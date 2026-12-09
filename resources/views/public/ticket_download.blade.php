@extends('layouts.app')

@section('title', 'QR Entry Pass — ' . $ticket->ticket_number)

@section('content')
<style>
@media print {
    @page { size: A4 portrait; margin: 12mm; }
    header, footer, nav, .no-print { display: none !important; }
    body, html {
        background: #ffffff !important;
        color: #000000 !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .printable-ticket {
        border: 2px dashed #0D141F !important;
        box-shadow: none !important;
        background: #ffffff !important;
        color: #000000 !important;
    }
}
</style>

<div class="bg-[#0D141F] bg-[radial-gradient(ellipse_90%_55%_at_50%_-5%,rgba(37,99,235,0.28),transparent_68%),radial-gradient(circle_at_85%_85%,rgba(29,78,216,0.16),transparent_55%)] text-[#F5F3EE] py-10 sm:py-14 lg:py-16 px-5 sm:px-8 lg:px-10">
    <div class="max-w-md mx-auto space-y-4">
        <div class="no-print flex flex-wrap justify-between items-center gap-2 text-xs">
            <a href="{{ route('event.show') }}" class="text-[#E2B96F] font-semibold hover:underline">&larr; Back to Raag-E-Ishq</a>
            <div class="flex items-center gap-2">
                <a href="{{ route('ticket.qr.download', ['uuid' => $ticket->qr_uuid]) }}"
                    download="Raag-E-Ishq-{{ $ticket->ticket_number }}-QR.svg"
                    class="btn-obsidian-outline px-3 py-1.5 rounded-lg font-semibold transition flex items-center gap-1.5">
                    <span>Download QR</span>
                </a>
                <button onclick="window.print()" class="btn-antique-gold px-3 py-1.5 rounded-lg font-semibold transition flex items-center gap-1.5">
                    <span>Print Pass / PDF</span>
                </button>
                <a href="{{ route('home') }}"
                    aria-label="Close ticket and go to main page"
                    title="Close &amp; go to main page"
                    class="w-8 h-8 rounded-full bg-[#162030] hover:bg-[#D4AF37] text-[#F5F3EE] hover:text-[#0B0D10] border border-[#D4AF37]/45 flex items-center justify-center transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
            </div>
        </div>

        <div class="printable-ticket p-7 rounded-xl bg-[#162030] border border-white/[0.1] space-y-5 text-center">
            <div class="space-y-2 border-b border-white/[0.08] pb-4">
                <div class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#E2B96F]">Joygivers Presents</div>
                <h1 class="pt-0.5 pb-1 leading-none">
                    <img src="{{ asset('images/raag-e-ishq-logo-transparent.png') }}?v={{ @filemtime(public_path('images/raag-e-ishq-logo-transparent.png')) ?: '20261204' }}"
                         alt=""
                         width="3371"
                         height="1021"
                         class="w-44 sm:w-48 h-auto print:rounded-lg print:bg-[#0D141F] print:px-2.5 print:py-2 max-w-full mx-auto object-contain" />
                    <span class="sr-only">Raag-e-Ishq. Music for a purpose.</span>
                </h1>
                <div class="text-xs sm:text-sm font-medium text-[#CBD5E1]">17 January 2027 (Sunday) &bull; {{ \App\Support\ConcertSchedule::hours() }} &bull; Chavara Hall, Kochi</div>
            </div>

            <div class="space-y-2">
                <div class="inline-block px-3 py-0.5 rounded bg-[#111927] border border-[#D4AF37]/45 text-[#E2B96F] text-xs font-semibold uppercase tracking-wider">
                    {{ $ticket->category->name }} &bull; Admit 1
                </div>
                <div class="text-xl font-semibold text-[#F5F3EE] font-serif-display pt-1 leading-[1.35]">{{ $ticket->attendee_name }}</div>
                @if (!empty($ticket->seat_code))
                    <div class="inline-block px-3 py-1 rounded-lg bg-[#0D141F] border border-[#D4AF37]/50 text-xs font-mono font-bold text-[#E2B96F]">
                        Seat: {{ $ticket->seat_code }}
                    </div>
                @endif
                <div class="text-xs font-mono text-[#E2B96F] font-semibold">{{ $ticket->ticket_number }}</div>
            </div>

            <div class="p-3 bg-white rounded-lg border border-[#D4AF37]/45 inline-block mx-auto max-w-[200px] [&>svg]:w-full [&>svg]:h-auto">
                {!! $qrSvg !!}
            </div>

            <div class="text-[11px] text-[#9BA3B0] space-y-1 border-t border-white/[0.08] pt-4">
                <div>Booking Reference: <span class="font-mono text-[#F5F3EE] font-semibold">{{ ($ticket->booking ?? $booking)->booking_reference }}</span></div>
                <div>Individual QR Entry Pass &bull; Present at venue check-in</div>
                <div>Single-entry verification &bull; Chavara Cultural Centre, Kochi</div>
            </div>
        </div>
    </div>
</div>
@endsection
