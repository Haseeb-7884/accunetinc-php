{{-- Coloured label for a status, priority or type. --}}
@props(['value'])

@php
    $grey = 'bg-slate-500/10 text-slate-600 ring-slate-500/20';
    $green = 'bg-green-500/10 text-green-700 ring-green-500/20';
    $gold = 'bg-gold-500/15 text-gold-600 ring-gold-500/30';
    $red = 'bg-red-500/10 text-red-600 ring-red-500/20';
    $blue = 'bg-sky-500/10 text-sky-600 ring-sky-500/20';
    $tone = match ($value) {
        'new', 'ticket' => $blue,
        'in_progress', 'pending', 'booking' => $gold,
        'resolved', 'approved', 'active' => $green,
        'cancelled', 'rejected', 'suspended', 'unpaid', 'Urgent' => $red,
        'waiting' => 'bg-purple-500/10 text-purple-600 ring-purple-500/20',
        'paid', 'contact' => 'bg-brand-100 text-brand-700 ring-brand-700/20',
        'High' => 'bg-orange-500/10 text-orange-600 ring-orange-500/20',
        default => $grey,
    };
@endphp

<span {{ $attributes->class("inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-bold ring-1 ring-inset {$tone}") }}>{{ Str::ucfirst(str_replace('_', ' ', $value)) }}</span>
