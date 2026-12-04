@extends('layouts.admin')

@section('title', 'Cause Donations')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-2 border-b border-slate-800/60">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-bold uppercase tracking-wider mb-2">
                <span>Support the Cause Ledger</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-100 font-serif-display">Cause Donations &amp; Acknowledgements</h1>
            <p class="text-xs text-slate-400 mt-1">All standalone donations submitted for the Vyasa Vidyalaya Science Lab (zero hall seats deducted).</p>
        </div>
        @if (auth()->user()->canManageFinancials())
            <a href="{{ route('admin.reports.export') }}"
                class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs flex items-center gap-2 transition">
                <span>Export CSV Ledger</span>
            </a>
        @endif
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-[#0e1424] border border-slate-800/80 space-y-1">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Verified Donations</div>
            <div class="text-2xl font-extrabold text-emerald-400 font-mono">₹{{ $stats['acknowledged_rupees'] }}</div>
            <div class="text-[11px] text-slate-400">{{ $stats['acknowledged_count'] }} acknowledged</div>
        </div>
        <div class="p-5 rounded-2xl bg-[#0e1424] border border-slate-800/80 space-y-1">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">UTR Submitted (Review)</div>
            <div class="text-2xl font-extrabold text-sky-400 font-mono">{{ $stats['submitted_count'] }}</div>
            <div class="text-[11px] text-slate-400">Ready for acknowledgement</div>
        </div>
        <div class="p-5 rounded-2xl bg-[#0e1424] border border-slate-800/80 space-y-1">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Awaiting Payment</div>
            <div class="text-2xl font-extrabold text-amber-300 font-mono">{{ $stats['pending_count'] }}</div>
            <div class="text-[11px] text-slate-400">Pending UPI confirmation</div>
        </div>
        <div class="p-5 rounded-2xl bg-[#0e1424] border border-slate-800/80 space-y-1">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Logged Pledges</div>
            <div class="text-2xl font-extrabold text-slate-100 font-mono">₹{{ $stats['total_rupees'] }}</div>
            <div class="text-[11px] text-slate-400">{{ $stats['all_count'] }} total submissions</div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="p-4 rounded-2xl bg-[#0e1424] border border-slate-800/80 flex flex-col md:flex-row items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.donations', $search ? ['search' => $search] : []) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ $currentStatus === '' ? 'bg-amber-500 text-slate-950 font-bold' : 'bg-slate-800 text-slate-300 hover:bg-slate-700' }}">
                All ({{ $stats['all_count'] }})
            </a>
            <a href="{{ route('admin.donations', array_filter(['status' => 'PAYMENT_SUBMITTED', 'search' => $search])) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ $currentStatus === 'PAYMENT_SUBMITTED' ? 'bg-sky-500 text-slate-950 font-bold' : 'bg-slate-800 text-sky-300 hover:bg-slate-700' }}">
                UTR Submitted ({{ $stats['submitted_count'] }})
            </a>
            <a href="{{ route('admin.donations', array_filter(['status' => 'PENDING_PAYMENT', 'search' => $search])) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ $currentStatus === 'PENDING_PAYMENT' ? 'bg-amber-500 text-slate-950 font-bold' : 'bg-slate-800 text-amber-300 hover:bg-slate-700' }}">
                Pending ({{ $stats['pending_count'] }})
            </a>
            <a href="{{ route('admin.donations', array_filter(['status' => 'ACKNOWLEDGED', 'search' => $search])) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ $currentStatus === 'ACKNOWLEDGED' ? 'bg-emerald-500 text-slate-950 font-bold' : 'bg-slate-800 text-emerald-300 hover:bg-slate-700' }}">
                Acknowledged ({{ $stats['acknowledged_count'] }})
            </a>
        </div>

        <form method="GET" action="{{ route('admin.donations') }}" class="w-full md:w-auto flex items-center gap-2">
            @if ($currentStatus)
                <input type="hidden" name="status" value="{{ $currentStatus }}">
            @endif
            <input type="text" name="search" value="{{ $search }}" placeholder="Search ref, donor, phone, UTR..."
                class="w-full md:w-64 bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2 text-xs text-slate-200 placeholder-slate-500 focus:outline-none focus:border-amber-500">
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold transition">Search</button>
            @if ($search || $currentStatus)
                <a href="{{ route('admin.donations') }}" class="text-xs text-slate-400 hover:text-amber-400 underline font-medium">Reset</a>
            @endif
        </form>
    </div>

    @include('admin.partials.donations-table', ['donations' => $donations])

    <div>
        {{ $donations->links() }}
    </div>
</div>
@include('admin.partials.screenshot-lightbox')
@endsection
