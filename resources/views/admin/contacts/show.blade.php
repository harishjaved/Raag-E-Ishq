@extends('layouts.admin')

@section('title', 'Contact details')

@section('content')
<div class="space-y-6">
    <header>
        <a href="{{ route('admin.crm.contacts') }}" class="text-sm font-semibold text-slate-400 hover:text-amber-400">&larr; Back to CRM registrants</a>
        <h1 class="mt-3 break-words text-2xl font-bold text-slate-100">{{ $contact->full_name }}</h1>
    </header>

    <section class="rounded-2xl border border-slate-800 bg-slate-900 p-5" aria-labelledby="contact-details-heading">
        <h2 id="contact-details-heading" class="text-base font-semibold text-slate-100">Contact details</h2>
        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
            <div class="min-w-0">
                <dt class="text-slate-400">Email</dt>
                <dd class="mt-1 break-words text-slate-100">{{ $contact->email ?: 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-slate-400">Phone</dt>
                <dd class="mt-1 text-slate-100">{{ $contact->phone ? trim(($contact->country_code ?? '') . ' ' . $contact->phone) : 'Not provided' }}</dd>
            </div>
        </dl>
    </section>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="min-w-0 rounded-2xl border border-slate-800 bg-slate-900 p-5" aria-labelledby="contact-bookings-heading">
            <h2 id="contact-bookings-heading" class="text-base font-semibold text-slate-100">Bookings</h2>
            <ul class="mt-3 divide-y divide-slate-800 text-sm">
                @forelse ($contact->bookings as $booking)
                    <li class="flex flex-wrap items-start justify-between gap-2 py-3">
                        <div>
                            <a href="{{ route('admin.bookings.show', $booking->id) }}" class="font-semibold text-amber-400 hover:underline">{{ $booking->booking_reference }}</a>
                            <p class="mt-1 text-slate-400">{{ \Illuminate\Support\Str::headline($booking->status) }}</p>
                        </div>
                        <span class="text-slate-100">{{ $booking->formatted_total }}</span>
                    </li>
                @empty
                    <li class="py-3 text-slate-400">No bookings for this contact.</li>
                @endforelse
            </ul>
        </section>

        <section class="min-w-0 rounded-2xl border border-slate-800 bg-slate-900 p-5" aria-labelledby="contact-donations-heading">
            <h2 id="contact-donations-heading" class="text-base font-semibold text-slate-100">Donations</h2>
            <ul class="mt-3 divide-y divide-slate-800 text-sm">
                @forelse ($contact->donations as $donation)
                    <li class="flex flex-wrap items-start justify-between gap-2 py-3">
                        <div>
                            <a href="{{ route('admin.donations', ['search' => $donation->donation_reference]) }}" class="font-semibold text-amber-400 hover:underline">{{ $donation->donation_reference }}</a>
                            <p class="mt-1 text-slate-400">{{ \Illuminate\Support\Str::headline($donation->status) }}</p>
                        </div>
                        <span class="text-slate-100">{{ $donation->formatted_amount }}</span>
                    </li>
                @empty
                    <li class="py-3 text-slate-400">No donations for this contact.</li>
                @endforelse
            </ul>
        </section>
    </div>
</div>
@endsection
