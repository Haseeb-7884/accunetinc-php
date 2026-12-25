{{-- Blue title band at the top of inner pages. The optional "aside" slot is a card shown
     beside the text on large screens, so the band stays balanced. --}}
@props(['eyebrow', 'title', 'text' => null, 'crumbs' => [], 'aside' => null])

<section class="relative overflow-hidden bg-brand-700 text-white">
    <div class="bg-grid absolute inset-0" aria-hidden="true"></div>
    <div class="absolute -top-32 -right-32 h-96 w-96 rounded-full bg-[radial-gradient(closest-side,rgba(10,159,227,0.45),transparent)]" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-5 pt-28 pb-14 sm:px-6 sm:pt-36 sm:pb-20 lg:px-8">
        <nav aria-label="Breadcrumb" class="animate-fade-up text-xs text-white/60">
            <ol class="flex flex-wrap items-center gap-1.5">
                @foreach ($crumbs as $label => $href)
                    <li class="flex items-center gap-1.5">
                        @unless ($loop->first)<span aria-hidden="true">/</span>@endunless
                        @if ($href)
                            <a href="{{ $href }}" class="hover:text-gold-400">{{ $label }}</a>
                        @else
                            <span class="text-white/85" aria-current="page">{{ $label }}</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </nav>
        <div @class(['mt-5', 'grid items-center gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,380px)] xl:gap-16' => $aside])>
            <div class="min-w-0">
                <p class="animate-fade-up text-xs font-bold uppercase tracking-[0.2em] text-gold-400">{{ $eyebrow }}</p>
                <h1 class="animate-fade-up mt-3 max-w-3xl text-[2rem] font-extrabold leading-[1.15] tracking-tight sm:text-5xl">{{ $title }}</h1>
                @if ($text)
                    <p class="animate-fade-up mt-4 max-w-2xl text-[15px] leading-relaxed text-white/80 sm:text-lg">{{ $text }}</p>
                @endif
                {{ $slot }}
            </div>
            @if ($aside)
                <div class="animate-fade-up hidden lg:block">{{ $aside }}</div>
            @endif
        </div>
    </div>
</section>
