@use('App\Support\Content')
@php
    // An odd last tile spans both columns.
    $wide = fn (int $i) => $tiles->count() % 2 === 1 && $i === $tiles->count() - 1;
@endphp

<section id="top" class="relative overflow-hidden bg-brand-700 text-white">
    <div class="bg-grid absolute inset-0" aria-hidden="true"></div>
    <div class="absolute -top-40 -right-40 h-[28rem] w-[28rem] rounded-full bg-[radial-gradient(closest-side,rgba(10,159,227,0.45),transparent)] sm:animate-drift sm:h-[36rem] sm:w-[36rem]" aria-hidden="true"></div>
    <div class="absolute -bottom-48 -left-32 h-[28rem] w-[28rem] rounded-full bg-[radial-gradient(closest-side,rgba(0,15,61,0.6),transparent)]" aria-hidden="true"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-5 pt-24 pb-20 max-sm:gap-8 sm:px-6 sm:pt-36 sm:pb-28 lg:grid-cols-[1.1fr_1fr] lg:px-8 lg:pt-44 lg:pb-36">
        <div class="text-left sm:text-center lg:text-left">
            <span class="animate-fade-up inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[10px] sm:px-3.5 sm:py-1.5 sm:text-[11px] font-bold uppercase tracking-[0.18em] text-gold-400 sm:text-xs">
                <span class="h-1.5 w-1.5 rounded-full bg-gold-500"></span> Internet consulting since {{ Content::company('founded') }}
            </span>
            <h1 style="--d: 100ms" class="animate-fade-up mt-5 text-[2rem] font-extrabold leading-[1.15] tracking-tight sm:mt-6 sm:text-5xl lg:text-[3.6rem]">
                Technology built around <span class="text-gold-500">your</span> business goals
            </h1>
            <p style="--d: 200ms" class="animate-fade-up mt-4 max-w-xl text-[15px] leading-relaxed text-white/80 sm:mx-auto sm:mt-6 sm:text-lg lg:mx-0">
                Custom web development, Google Workspace & Microsoft 365, cloud computing, AI consulting and remote IT support, delivered by a small, capable US
                team that guarantees project success.
            </p>
            <div style="--d: 300ms" class="animate-fade-up mt-7 grid grid-cols-2 gap-3 sm:mt-9 sm:flex sm:justify-center lg:justify-start">
                <a href="#contact" class="rounded-md bg-gold-500 px-3 py-3.5 text-center text-[13px] font-bold uppercase tracking-wide text-brand-900 sm:px-7 sm:py-4 sm:text-sm sm:tracking-wider shadow-lg shadow-gold-500/25 transition hover:bg-gold-400">
                    Start a project
                </a>
                <a href="#services" class="rounded-md border border-white/35 px-3 py-3.5 text-center text-[13px] font-bold uppercase tracking-wide text-white sm:px-7 sm:py-4 sm:text-sm sm:tracking-wider transition hover:bg-white/10">
                    Our services
                </a>
            </div>
            <ul style="--d: 400ms" class="animate-fade-up mt-6 flex flex-wrap gap-x-4 gap-y-1.5 text-xs text-white/75 sm:mt-10 sm:justify-center sm:gap-x-6 sm:gap-y-2 sm:text-sm lg:justify-start">
                @foreach (['Custom-built', 'Proven results', 'Since '.Content::company('founded')] as $r)
                    <li class="flex items-center gap-2">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffc91f" stroke-width="3" aria-hidden="true"><path d="M5 12l5 5L20 7" /></svg>
                        {{ $r }}
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Phones: compact two-column service grid --}}
        <nav style="--d: 400ms" class="animate-fade-up sm:hidden" aria-label="Our services">
            <ul class="grid grid-cols-2 gap-2.5">
                @foreach ($tiles as $i => $s)
                    <li @class(['col-span-2' => $wide($i)])>
                        <a
                            href="{{ $s['href'] }}"
                            class="flex h-full gap-2.5 rounded-xl border p-3.5 transition active:scale-[0.98] {{ $wide($i) ? 'items-center' : 'flex-col' }} {{ $i === 0 ? 'border-gold-500 bg-gold-500 text-brand-900' : 'border-white/15 bg-white/[0.08] text-white' }}"
                        >
                            <span
                                class="grid h-9 w-9 place-items-center rounded-lg [&_svg]:h-5 [&_svg]:w-5 {{ $i === 0 ? 'bg-brand-900 text-gold-500' : 'bg-white/10 text-gold-400' }}"
                            >
                                <x-service-icon :name="$s['icon']" />
                            </span>
                            <span class="text-[13px] font-bold leading-tight">{{ $s['title'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        {{-- Tablets and up: floating service tiles. The float pauses on hover so they are easy to click. --}}
        <nav style="--d: 250ms" class="animate-fade-up relative mx-auto hidden w-full max-w-md sm:block lg:max-w-none" aria-label="Our services">
            <div class="animate-float grid hover:[animation-play-state:paused] focus-within:[animation-play-state:paused] grid-cols-2 gap-3 sm:gap-4">
                @foreach ($tiles as $i => $s)
                    <a
                        href="{{ $s['href'] }}"
                        class="group rounded-2xl border border-white/15 p-4 outline-none transition duration-300 hover:border-gold-500 hover:shadow-xl hover:shadow-brand-950/30 focus-visible:ring-4 focus-visible:ring-gold-400 {{ $wide($i) ? 'col-span-2 mt-6 flex items-center gap-4 sm:px-6 sm:py-4' : 'sm:p-6' }} {{ $i === 1 ? 'bg-gold-500 text-brand-900 hover:bg-gold-400' : 'bg-white/10 text-white hover:bg-white/20' }} {{ ! $wide($i) && $i % 2 === 1 ? 'translate-y-6' : '' }}"
                    >
                        <div class="grid h-11 w-11 place-items-center rounded-xl sm:h-12 sm:w-12 {{ $i === 1 ? 'bg-brand-900 text-gold-500' : 'bg-white/15 text-gold-400' }}">
                            <x-service-icon :name="$s['icon']" />
                        </div>
                        <div @class(['mt-4' => ! $wide($i)])>
                            <p class="text-sm font-bold sm:text-base">{{ $s['title'] }}</p>
                            <p class="mt-1 hidden text-xs sm:block {{ $i === 1 ? 'text-brand-900/75' : 'text-white/65' }}">{{ $s['note'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </nav>
    </div>
    <x-chevron class="relative text-white max-sm:hidden" />
</section>
