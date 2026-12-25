@props(['eyebrow', 'title', 'text' => null, 'light' => false])

<div data-reveal class="mx-auto max-w-2xl text-center">
    <p class="text-xs font-bold uppercase tracking-[0.2em] {{ $light ? 'text-gold-500' : 'text-brand-600' }}">{{ $eyebrow }}</p>
    <h2 class="mt-3 text-balance text-[1.75rem] font-extrabold leading-tight tracking-tight sm:text-4xl {{ $light ? 'text-white' : 'text-ink' }}">{{ $title }}</h2>
    <span class="mx-auto mt-5 block h-1 w-14 rounded-full bg-gold-500" aria-hidden="true"></span>
    @if ($text)
        <p class="mt-5 text-base leading-relaxed sm:text-lg {{ $light ? 'text-white/75' : 'text-slate-600' }}">{{ $text }}</p>
    @endif
</div>
