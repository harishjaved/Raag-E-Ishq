@extends('layouts.app')

@section('title', 'Retrieve Your Passes — Raag-E-Ishq | Joygivers')

@section('content')
<div class="bg-[#0D141F] bg-[radial-gradient(ellipse_90%_55%_at_50%_-5%,rgba(37,99,235,0.28),transparent_68%),radial-gradient(circle_at_85%_85%,rgba(29,78,216,0.16),transparent_55%)] text-[#F5F3EE] py-9 sm:py-16 lg:py-20">
    <div class="page-shell">
        <div class="max-w-md mx-auto space-y-5 sm:space-y-6">
            <div class="text-center space-y-3.5">
                <span class="inline-block text-[11px] uppercase font-semibold tracking-[0.18em] text-[#E2B96F]">Pass Lookup</span>
                <h1 class="text-3xl font-semibold font-serif-display text-[#F5F3EE] leading-[1.4]">Retrieve Your QR Entry Passes</h1>
                <p class="text-sm text-[#9BA3B0] leading-relaxed">
                    Enter the email address used during registration to resend your booking reference and QR Entry Passes.
                </p>
            </div>

            @if (session('status'))
                <div class="p-4 rounded-xl bg-[#162030] border border-[#D4AF37]/50 text-[#F5F3EE] text-xs font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <div class="p-4 sm:p-8 rounded-xl bg-[#162030] border border-white/[0.1]">
                <form action="{{ route('tickets.resend.send') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="resend_email" class="block text-xs font-semibold text-[#F5F3EE]">Registered Email Address</label>
                        <input type="email" id="resend_email" name="email" value="{{ old('email') }}" required placeholder="e.g. aarav@example.com"
                            class="w-full px-3.5 py-2.5 rounded-lg bg-[#1C283B] border border-white/[0.14] text-[#F5F3EE] placeholder-[#727C8C] focus:outline-none focus:border-[#D4AF37] text-sm">
                    </div>

                    <button type="submit" class="btn-antique-gold w-full py-3 px-6 rounded-lg font-semibold text-sm transition">
                        Resend My Passes &rarr;
                    </button>
                </form>
            </div>

            <div class="text-center">
                <a href="{{ route('home') }}" class="text-xs font-semibold text-[#E2B96F] hover:underline">&larr; Return to Main Page</a>
            </div>
        </div>
    </div>
</div>
@endsection
