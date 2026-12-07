@extends('layouts.admin')

@section('title', 'CRM Registrants')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-2 border-b border-slate-800/60">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs font-bold uppercase tracking-wider mb-2">
                <span>Audience Database</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-100 font-serif-display">CRM Registrants</h1>
            <p class="text-xs text-slate-400 mt-1">Total registered patron directory, contact coordinates, marketing consent, and booking history.</p>
        </div>
        <form action="{{ route('admin.crm.contacts') }}" method="GET" class="w-full sm:w-auto flex items-center gap-2">
            <div class="relative flex-grow sm:flex-grow-0">
                <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ $search }}" placeholder="Search name, email, phone, booking ref, UTR..."
                    class="pl-10 pr-4 py-2.5 rounded-2xl bg-[#0e1424] border border-slate-800 text-xs text-slate-100 focus:outline-none focus:border-amber-400 w-full sm:w-80 shadow-sm transition">
            </div>
            <button type="submit" class="px-3.5 py-2.5 rounded-2xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold transition">Search</button>
            @if ($search)
                <a href="{{ route('admin.crm.contacts') }}" class="text-xs text-slate-400 hover:text-amber-400 underline font-medium">Reset</a>
            @endif
        </form>
    </div>

    <div class="p-6 rounded-3xl bg-[#0e1424] border border-slate-800/80 shadow-xl overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b border-slate-800 text-slate-400 uppercase tracking-wider text-[10px] bg-slate-950/40">
                    <th class="py-3 px-3">Patron Name</th>
                    <th class="py-3 px-3">Contact Coordinates</th>
                    <th class="py-3 px-3">Bookings &amp; Payment Screenshots</th>
                    <th class="py-3 px-3">Cause Donations</th>
                    <th class="py-3 px-3">Opt-in</th>
                    <th class="py-3 px-3">Source</th>
                    <th class="py-3 px-3 text-right">Confirmed</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/60">
                @forelse ($contacts as $contact)
                    @php
                        $latestBookings = $contact->bookings->take(3);
                        $latestDonationWithScreenshot = $contact->donations->first(fn ($d) => ! empty($d->payment_screenshot_data));
                    @endphp
                    <tr class="hover:bg-slate-900/40 transition align-top">
                        <td class="py-3.5 px-3">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-lg bg-slate-800 border border-slate-700 text-slate-300 font-bold text-xs flex items-center justify-center flex-shrink-0">
                                    {{ strtoupper(substr($contact->full_name, 0, 2)) }}
                                </div>
                                <div>
                                    <a href="{{ route('admin.crm.contacts.show', $contact->id) }}" class="font-bold text-slate-100 text-sm hover:text-amber-400 hover:underline">{{ $contact->full_name }}</a>
                                    <div class="text-[10px] text-slate-500">{{ $contact->bookings_count }} {{ $contact->bookings_count === 1 ? 'order' : 'orders' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 text-slate-300 space-y-0.5 whitespace-nowrap">
                            <div>{{ $contact->email }}</div>
                            <div class="text-[11px] font-mono text-amber-400">{{ $contact->country_code }} {{ $contact->phone }}</div>
                        </td>
                        <td class="py-3.5 px-3 min-w-[270px]">
                            @if ($latestBookings->isEmpty())
                                <span class="text-slate-600 text-[11px]">No ticket bookings</span>
                            @else
                                <div class="space-y-2">
                                    @foreach ($latestBookings as $booking)
                                        <div class="p-2.5 rounded-xl bg-slate-950/70 border border-slate-800/90 space-y-1.5">
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <a href="{{ route('admin.bookings.show', $booking->id) }}" class="font-mono font-bold text-amber-400 hover:underline text-[11px]">
                                                    {{ $booking->booking_reference }}
                                                </a>
                                                @if ($booking->isConfirmed())
                                                    <span class="px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 text-[9px] font-bold">
                                                        {{ $booking->tickets->isNotEmpty() ? 'TICKETS ISSUED' : 'CONFIRMED' }}
                                                    </span>
                                                @elseif ($booking->isPaymentSubmitted())
                                                    <span class="px-2 py-0.5 rounded-full bg-sky-500/20 text-sky-300 border border-sky-500/40 text-[9px] font-bold">
                                                        PAYMENT SUBMITTED
                                                    </span>
                                                @elseif ($booking->isPending() || $booking->isInProcess())
                                                    <span class="px-2 py-0.5 rounded-full bg-amber-500/15 text-amber-300 border border-amber-500/30 text-[9px] font-bold">
                                                        {{ str_replace('_', ' ', $booking->status) }}
                                                    </span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded-full bg-slate-800 text-slate-400 text-[9px] font-semibold">
                                                        {{ str_replace('_', ' ', $booking->status) }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex flex-wrap items-center gap-2 text-[10px] text-slate-300">
                                                <span class="font-mono font-bold text-slate-100">{{ $booking->formatted_total }}</span>
                                                @if ($booking->utr_reference)
                                                    <span class="font-mono text-sky-300">UTR: {{ $booking->utr_reference }}</span>
                                                @endif
                                            </div>
                                            <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                                @if ($booking->payment_screenshot_data)
                                                    <button type="button"
                                                        onclick="openScreenshotModal(this)"
                                                        data-screenshot-src="{{ $booking->payment_screenshot_data }}"
                                                        data-screenshot-title="Payment Screenshot • {{ $booking->booking_reference }}"
                                                        data-screenshot-subtitle="UTR: {{ $booking->utr_reference ?? 'N/A' }} • {{ $booking->formatted_total }}"
                                                        data-screenshot-filename="{{ $booking->payment_screenshot_name ?? ($booking->booking_reference . '.jpg') }}"
                                                        class="inline-flex items-center gap-1.5 px-2 py-1 rounded-lg bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/40 text-amber-300 font-semibold text-[10px] transition">
                                                        <img src="{{ $booking->payment_screenshot_data }}" alt="Payment screenshot thumbnail" class="w-5 h-5 object-cover rounded border border-amber-400/40">
                                                        <span>View Screenshot</span>
                                                    </button>
                                                @elseif ($booking->payment_screenshot_reference)
                                                    <span class="text-[10px] text-slate-400 italic break-words [overflow-wrap:anywhere] max-w-[240px]">{{ $booking->payment_screenshot_reference }}</span>
                                                @endif

                                                @if ($booking->isPending() || $booking->isPaymentSubmitted() || $booking->isInProcess())
                                                    <form action="{{ route('admin.bookings.confirm-payment', $booking->id) }}" method="POST" class="inline" onsubmit="return confirm('Verify payment of {{ $booking->formatted_total }} for {{ $contact->full_name }} and issue QR Entry Passes?');">
                                                        @csrf
                                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-[10px] transition">
                                                            Verify &amp; Issue
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 space-y-1.5 whitespace-nowrap">
                            @if (($contact->donations_count ?? 0) > 0)
                                <div>
                                    <a href="{{ route('admin.donations', ['search' => $contact->email]) }}"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-300 border border-emerald-500/25 text-[10px] font-bold hover:border-emerald-400">
                                        <span>{{ $contact->donations_count }} &bull; ₹{{ number_format(((int) ($contact->donations_sum_amount_paise ?? 0)) / 100, 0) }}</span>
                                    </a>
                                </div>
                                @if ($latestDonationWithScreenshot)
                                    <div>
                                        <button type="button"
                                            onclick="openScreenshotModal(this)"
                                            data-screenshot-src="{{ $latestDonationWithScreenshot->payment_screenshot_data }}"
                                            data-screenshot-title="Donation Screenshot • {{ $latestDonationWithScreenshot->donation_reference }}"
                                            data-screenshot-subtitle="UTR: {{ $latestDonationWithScreenshot->utr_reference ?? 'N/A' }} • {{ $latestDonationWithScreenshot->formatted_amount }}"
                                            data-screenshot-filename="{{ $latestDonationWithScreenshot->payment_screenshot_name ?? ($latestDonationWithScreenshot->donation_reference . '.jpg') }}"
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/35 text-amber-300 font-semibold text-[10px] transition">
                                            <span>Donation Screenshot</span>
                                        </button>
                                    </div>
                                @endif
                            @else
                                <span class="text-slate-600 text-[11px]">—</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3">
                            @if ($contact->marketing_opt_in)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    <span>Yes</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-slate-800 text-slate-500 text-[10px]">
                                    <span>No</span>
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 text-slate-400 font-mono text-[11px]">{{ $contact->utm_source ?? 'Direct' }}</td>
                        <td class="py-3.5 px-3 text-right font-bold font-mono text-emerald-400 text-sm">{{ $contact->confirmed_bookings_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-slate-500">No CRM registrants found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4 pt-4 border-t border-slate-800/60">
            {{ $contacts->links() }}
        </div>
    </div>
</div>
@include('admin.partials.screenshot-lightbox')
@endsection
