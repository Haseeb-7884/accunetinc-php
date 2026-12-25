{{-- Whether the customer of a booking paid, or how they want to pay. The slot shows when nothing was chosen. --}}
@props(['submission'])

@php
    [$text, $tone] = match (true) {
        $submission->payment_status === 'paid' => ['Paid · Priority', 'bg-brand-100 text-brand-700 ring-brand-700/20'],
        ($submission->meta['pay_choice'] ?? null) === 'now' => ['Pay now · Priority', 'bg-green-500/10 text-green-700 ring-green-500/20'],
        ($submission->meta['pay_choice'] ?? null) === 'later' => ['Pay later', 'bg-slate-500/10 text-slate-600 ring-slate-500/20'],
        default => [null, null],
    };
@endphp

@if ($text)
    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-bold ring-1 ring-inset {{ $tone }}">{{ $text }}</span>
@else
    {{ $slot }}
@endif
