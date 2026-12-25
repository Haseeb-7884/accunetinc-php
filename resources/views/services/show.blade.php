@php
    $title = $service['title'];
    $checker = config("checkers.{$guide['checker']}");
    $steps = [
        ['title' => 'Tell us what you need', 'short' => 'Tell us', 'text' => 'Fill in the short form below. It takes about 2 minutes.'],
        ['title' => 'We reply in 1 business day', 'short' => 'Reply in 1 day', 'text' => 'A specialist reviews your request and follows up by email.'],
        ['title' => 'Plan the work together', 'short' => 'Plan together', 'text' => 'A short call to agree scope, timeline and price. No obligation.'],
    ];
    // Grid columns for the "Other services" cards, so no row is left with a lone card.
    $columns = match ($others->count()) {
        1 => '',
        2 => 'sm:grid-cols-2',
        3 => 'md:grid-cols-3',
        4 => 'sm:grid-cols-2 lg:grid-cols-4',
        default => 'sm:grid-cols-2 lg:grid-cols-3',
    };
@endphp

{{-- The site-wide chat is left out here: the page has its own service assistant. --}}
<x-layouts.app
    :title="$title.' – Get started'"
    :description="$service['summary'].' Get started online, ask our '.$title.' assistant, or check an issue in a few taps.'"
    :structured-data="$structuredData"
    :chat="false"
>
    <main id="main" class="flex-1 bg-slate-50">
        <x-page-hero eyebrow="Our services" :title="$title" :text="$service['summary']" :crumbs="['Home' => '/', 'Services' => '/#services', $title => null]">
            <x-slot:aside>
                <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/15 backdrop-blur-sm">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">How it works</p>
                    <p class="mt-2 text-lg font-bold leading-snug">Getting started with {{ $title }}</p>
                    <ol class="mt-5 space-y-4">
                        @foreach ($steps as $step)
                            <li class="flex gap-3.5">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-gold-500 text-sm font-extrabold text-brand-900">{{ $loop->iteration }}</span>
                                <span>
                                    <span class="block text-sm font-semibold">{{ $step['title'] }}</span>
                                    <span class="mt-0.5 block text-[13px] leading-relaxed text-white/70">{{ $step['text'] }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </x-slot:aside>

            <ul class="animate-fade-up mt-5 flex flex-wrap gap-1.5 sm:mt-6 sm:gap-2">
                @foreach ($service['points'] as $point)
                    <li class="flex items-center gap-1.5 rounded-full bg-white/10 px-2.5 py-1 text-xs font-semibold text-white/90 ring-1 ring-white/15 sm:text-sm">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" class="text-gold-400" aria-hidden="true"><path d="M5 12l5 5L20 7" /></svg>
                        {{ $point }}
                    </li>
                @endforeach
            </ul>
            <div class="animate-fade-up mt-7 grid grid-cols-2 gap-3 sm:flex">
                <a href="#start" class="inline-flex min-h-12 items-center justify-center rounded-md bg-gold-500 px-3 py-3 text-center text-[13px] font-bold uppercase tracking-wide text-brand-900 shadow-lg shadow-gold-500/25 transition hover:bg-gold-400 sm:px-7 sm:text-sm">
                    Get started
                </a>
                <a href="{{ $checker ? '#analyze' : '#ask' }}" class="inline-flex min-h-12 items-center justify-center rounded-md border border-white/35 px-3 py-3 text-center text-[13px] font-bold uppercase tracking-wide text-white transition hover:bg-white/10 sm:px-7 sm:text-sm">
                    @if ($checker)
                        <span class="sm:hidden">{{ $checker['hero_button'] }}</span><span class="hidden sm:inline">{{ $checker['tab'] }}</span>
                    @else
                        Ask a question
                    @endif
                </a>
            </div>
            @if ($service['price_label'] ?? null)
                <p class="animate-fade-up mt-4 text-sm font-semibold text-gold-400">{{ $service['price_label'] }}</p>
            @endif
        </x-page-hero>

        <section class="mx-auto w-full max-w-7xl px-5 pt-6 pb-10 sm:px-6 sm:py-14 lg:px-8">
            {{-- Phones only: the three steps as a compact strip above the form. --}}
            <ol class="mb-6 grid grid-cols-3 gap-2 sm:hidden" aria-label="How it works">
                @foreach ($steps as $step)
                    <li class="flex flex-col items-center gap-1.5 rounded-xl bg-white px-2 py-3 text-center ring-1 ring-slate-200">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-gold-500 text-xs font-extrabold text-brand-900">{{ $loop->iteration }}</span>
                        <span class="text-[12px] font-semibold leading-tight text-slate-800">{{ $step['short'] }}</span>
                    </li>
                @endforeach
            </ol>
            <x-desk :service="$service" />
        </section>

        <section class="border-t border-slate-200 bg-white py-12 sm:py-16">
            <div class="mx-auto w-full max-w-7xl px-5 sm:px-6 lg:px-8">
                <h2 class="text-xl font-extrabold tracking-tight sm:text-2xl">Other services</h2>
                <div class="mt-6 grid gap-4 {{ $columns }}">
                    @foreach ($others as $other)
                        <a href="{{ $other['href'] }}" class="group flex min-w-0 items-center gap-4 rounded-xl p-4 ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md hover:ring-brand-600/40">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-700 group-hover:bg-brand-700 group-hover:text-gold-500">
                                <x-service-icon :name="$other['icon']" size="22" />
                            </span>
                            <span class="min-w-0 font-semibold leading-snug text-slate-900">{{ $other['title'] }}</span>
                            <span class="ml-auto text-brand-600" aria-hidden="true">→</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    </main>
</x-layouts.app>
