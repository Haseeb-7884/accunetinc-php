{{-- Main bar and phone menu. resources/js/site/header.js adds the solid background after
     scrolling (or from the start with solid, for pages without a dark top), highlights the section in view and opens the phone menu. --}}
@use('App\Support\Content')
@props(['solid' => false])

@php
    $isActive = fn (string $href) => ! str_contains($href, '#') && request()->is(ltrim($href, '/'), ltrim($href, '/').'/*');
@endphp

<header id="site-header" @if ($solid) data-solid @endif class="fixed inset-x-0 top-0 z-50 transition-[background-color,box-shadow] duration-300 {{ $solid ? 'bg-brand-800' : 'bg-transparent' }}">
    <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-5 sm:h-20 sm:px-6 lg:px-8" aria-label="Main">
        <a href="/" aria-label="Accunet Inc. home"><x-logo /></a>

        <ul class="hidden items-center gap-1 lg:flex">
            @foreach (config('site.nav') as $l)
                <li>
                    <a
                        href="{{ $l['href'] }}"
                        data-nav-link
                        class="rounded-md px-3 py-2 text-[13px] font-semibold uppercase tracking-wider transition xl:px-4 {{ $isActive($l['href']) ? 'text-gold-500' : 'text-white/85 hover:text-white' }}"
                    >{{ $l['label'] }}</a>
                </li>
            @endforeach
        </ul>

        <div class="hidden items-center gap-2 lg:flex">
            <a
                href="/track"
                title="Track my request"
                aria-label="Track my request"
                class="inline-flex items-center gap-1.5 rounded-md px-3 py-2.5 text-[13px] font-bold uppercase tracking-wider ring-1 transition {{ $isActive('/track') ? 'text-gold-500 ring-gold-500/60' : 'text-white ring-white/30 hover:bg-white/10 hover:ring-white/60' }}"
            >
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M11 4a7 7 0 100 14 7 7 0 000-14zM20 20l-4-4" />
                </svg>
                <span class="hidden xl:inline">Track request</span>
            </a>
            <a href="/help-desk" class="rounded-md bg-gold-500 px-5 py-2.5 text-[13px] font-bold uppercase tracking-wider text-brand-900 transition hover:bg-gold-400">Get support</a>
        </div>

        <button type="button" id="menu-button" class="group -mr-2 grid h-11 w-11 place-items-center rounded-md text-white lg:hidden" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" class="group-aria-expanded:hidden" />
                <path d="M6 6l12 12M18 6L6 18" class="hidden group-aria-expanded:block" />
            </svg>
        </button>
    </nav>
</header>

{{-- Height is the *visible* screen (dvh) minus the bar, so the browser's own toolbars can
     never cover the last items; the panel scrolls on its own and keeps the page still. --}}
<div id="mobile-menu" class="fixed inset-x-0 top-16 z-40 hidden h-[calc(100dvh-4rem)] overflow-y-auto overscroll-contain bg-brand-800 sm:top-20 sm:h-[calc(100dvh-5rem)] lg:hidden">
    <div class="mx-auto flex min-h-full max-w-xl flex-col px-5 pt-3 pb-[calc(env(safe-area-inset-bottom)+0.75rem)] sm:px-6">
        <ul class="flex flex-col">
            @foreach (config('site.nav') as $l)
                <li class="border-b border-white/10">
                    <a
                        href="{{ $l['href'] }}"
                        data-nav-link
                        class="flex items-center justify-between py-2 text-[15px] font-semibold [@media(min-height:740px)]:py-2.5 [@media(min-height:800px)]:py-3 [@media(min-height:800px)]:text-lg {{ $isActive($l['href']) ? 'text-gold-500' : 'text-white' }}"
                    >
                        {{ $l['label'] }}
                        <span class="text-gold-500" aria-hidden="true">→</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <p class="mt-4 text-[11px] font-bold uppercase tracking-[0.2em] text-white/50">More</p>
        <ul class="mt-2 grid grid-cols-2 gap-2">
            @foreach (config('site.nav_mobile_extra') as $l)
                <li>
                    <a href="{{ $l['href'] }}" class="flex h-9 items-center rounded-lg bg-white/5 px-3 text-sm font-medium text-white/90 ring-1 ring-white/10 hover:bg-white/10 [@media(min-height:740px)]:h-10">
                        <span class="truncate">{{ $l['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="mt-auto grid grid-cols-2 gap-2 pt-4">
            <a href="/track" class="flex items-center justify-center rounded-md px-2 py-3 text-center text-sm font-bold text-white ring-1 ring-white/40">Track my request</a>
            <a href="/help-desk" class="flex items-center justify-center rounded-md bg-gold-500 px-2 py-3 text-center text-sm font-bold text-brand-900">Get support</a>
            <p class="col-span-2 mt-1 text-center text-xs text-white/60">{{ Content::company('email') }}</p>
        </div>
    </div>
</div>
