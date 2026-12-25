{{-- Card with one number. --}}
@props(['label', 'value', 'hint' => null, 'href' => null, 'tone' => 'default', 'icon' => null])

@php
    $plain = $tone === 'default';
    $card = match ($tone) {
        'blue' => 'bg-gradient-to-br from-brand-700 to-brand-800 text-white',
        'gold' => 'bg-gradient-to-br from-gold-400 to-gold-500 text-brand-900',
        default => 'bg-white ring-1 ring-slate-200/80 shadow-sm shadow-slate-200/50',
    };
    $iconTone = match ($tone) {
        'blue' => 'bg-white/15 text-white',
        'gold' => 'bg-brand-900/10 text-brand-900',
        default => 'bg-brand-50 text-brand-700',
    };
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->class(['block rounded-2xl p-5 transition', $card, 'hover:-translate-y-0.5 hover:shadow-lg' => $href]) }}>
    <div class="flex items-start justify-between gap-3">
        <p class="text-xs font-bold tracking-wider uppercase {{ $plain ? 'text-slate-500' : 'opacity-80' }}">{{ $label }}</p>
        @if ($icon)
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg {{ $iconTone }}"><x-dash.icon :name="$icon" /></span>
        @endif
    </div>
    <p class="mt-1 text-3xl font-extrabold tracking-tight">{{ $value }}</p>
    @if ($hint)
        <p class="mt-1 text-xs {{ $plain ? 'text-slate-500' : 'opacity-80' }}">{{ $hint }}</p>
    @endif
    @if ($href)
        <p class="mt-3 text-xs font-bold {{ $plain ? 'text-brand-700' : '' }}">View <span aria-hidden="true">→</span></p>
    @endif
</{{ $tag }}>
