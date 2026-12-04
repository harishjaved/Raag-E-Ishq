<div class="p-6 rounded-2xl bg-[#0e1424] border border-slate-800/80 space-y-4 overflow-x-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b border-slate-800/60">
        <div>
            <h2 class="text-base font-bold text-slate-100 font-serif-display">{{ $title ?? 'Standalone Cause Donations (Zero Seats Deducted)' }}</h2>
            <p class="text-xs text-slate-400">{{ $subtitle ?? 'Direct contributions submitted through "Support the Cause". Acknowledge once UPI payment is verified.' }}</p>
        </div>
        @if (!request()->routeIs('admin.donations'))
            <a href="{{ route('admin.donations') }}" class="text-xs font-bold text-amber-400 hover:underline whitespace-nowrap">
                Open Full Donations Desk &rarr;
            </a>
        @endif
    </div>
    <table class="w-full text-xs text-left">
        <thead>
            <tr class="border-b border-slate-800 text-slate-400 uppercase tracking-wider text-[10px] bg-slate-950/40">
                <th class="py-2.5 px-3">Donation Ref</th>
                <th class="py-2.5 px-3">Donor</th>
                <th class="py-2.5 px-3">Amount</th>
                <th class="py-2.5 px-3">UTR Ref</th>
                <th class="py-2.5 px-3">Status</th>
                <th class="py-2.5 px-3 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800/60">
            @forelse ($donations as $don)
                <tr class="hover:bg-slate-900/40 transition">
                    <td class="py-3 px-3 font-mono font-bold text-amber-400 whitespace-nowrap">
                        <a href="{{ route('donation.show', $don->donation_reference) }}" target="_blank" class="hover:underline">
                            {{ $don->donation_reference }}
                        </a>
                        <div class="text-[10px] text-slate-500 font-normal mt-0.5">{{ $don->created_at?->format('d M, H:i') }}</div>
                    </td>
                    <td class="py-3 px-3">
                        <div class="font-bold text-slate-200">{{ $don->contact?->full_name ?? 'Guest Donor' }}</div>
                        <div class="text-[11px] text-slate-400">{{ $don->contact?->phone }} &bull; {{ $don->contact?->email }}</div>
                        @if ($don->donor_note)
                            <div class="text-[10px] text-slate-400 italic mt-0.5">"{{ $don->donor_note }}"</div>
                        @endif
                    </td>
                    <td class="py-3 px-3 font-mono font-bold text-emerald-400 whitespace-nowrap">{{ $don->formatted_amount }}</td>
                    <td class="py-3 px-3 font-mono text-sky-300">
                        <div>{{ $don->utr_reference ?? '—' }}</div>
                        @if ($don->payment_screenshot_data)
                            <button type="button"
                                onclick="openScreenshotModal(this)"
                                data-screenshot-src="{{ $don->payment_screenshot_data }}"
                                data-screenshot-title="Donation Screenshot • {{ $don->donation_reference }}"
                                data-screenshot-subtitle="UTR: {{ $don->utr_reference ?? 'N/A' }} • {{ $don->formatted_amount }}"
                                data-screenshot-filename="{{ $don->payment_screenshot_name ?? ($don->donation_reference . '.jpg') }}"
                                class="mt-1 inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/35 text-amber-300 font-sans font-semibold text-[10px] transition">
                                <span>View Screenshot</span>
                            </button>
                        @endif
                    </td>
                    <td class="py-3 px-3 whitespace-nowrap">
                        @if ($don->status === 'ACKNOWLEDGED')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/25">ACKNOWLEDGED</span>
                        @elseif ($don->status === 'PAYMENT_SUBMITTED')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-500/15 text-sky-300 border border-sky-500/30">UTR SUBMITTED</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-300 border border-amber-500/25">PENDING PAYMENT</span>
                        @endif
                    </td>
                    <td class="py-3 px-3 text-right whitespace-nowrap">
                        @if ($don->status !== 'ACKNOWLEDGED')
                            <form action="{{ route('admin.donations.acknowledge', $don->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                @csrf
                                <input type="text" name="utr_reference" value="{{ $don->utr_reference }}" placeholder="UTR #"
                                    minlength="4" maxlength="35" pattern="[A-Za-z0-9\-_]{4,35}"
                                    class="w-28 px-2 py-1 rounded bg-slate-950 border border-slate-700 text-slate-200 font-mono text-[11px]">
                                <button type="submit" class="px-3 py-1 rounded bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-[11px] transition">
                                    Acknowledge
                                </button>
                            </form>
                        @else
                            <a href="{{ route('donation.show', $don->donation_reference) }}" target="_blank"
                               class="text-[11px] text-emerald-400 font-semibold hover:underline">Acknowledged ✓</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-6 text-center text-slate-500">No standalone cause donations recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
