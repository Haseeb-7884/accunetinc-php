<section id="services" class="py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <x-section-heading
            eyebrow="What we do"
            title="Solutions tailored to you, never off the shelf"
            text="We don't offer packages. Each solution starts with understanding your organization's long-term goals, then uses modern technology to reach them."
        />

        {{-- Two wide cards per row on large screens. Each card shares the row's four tracks (subgrid),
                so titles, text, points and buttons line up whatever their length. --}}
        <div class="mt-12 grid gap-5 sm:mt-16 lg:grid-cols-2 lg:gap-6">
            @foreach ($services as $i => $s)
                <div
                    data-reveal
                    style="--d: {{ $i % 2 * 100 }}ms"
                    class="grid min-w-0 lg:row-span-4 lg:grid-rows-subgrid {{ $services->count() % 2 === 1 && $loop->last ? 'lg:col-span-2' : '' }}"
                >
                    <article class="group relative grid gap-y-5 overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-brand-600/40 hover:shadow-xl hover:shadow-brand-700/10 sm:p-8 lg:row-span-4 lg:grid-rows-subgrid">
                        <span class="absolute inset-x-0 top-0 h-1 origin-left scale-x-0 bg-gold-500 transition-transform duration-300 group-hover:scale-x-100" aria-hidden="true"></span>
                        <div class="flex items-center gap-4">
                            <div class="grid h-14 w-14 shrink-0 place-items-center rounded-xl bg-brand-700 text-gold-500"><x-service-icon :name="$s['icon']" /></div>
                            <h3 class="min-w-0 text-lg font-bold leading-snug sm:text-xl">{{ $s['title'] }}</h3>
                        </div>
                        <p class="text-sm leading-relaxed text-slate-600 sm:text-base">{{ $s['summary'] }}</p>
                        <ul class="grid content-start gap-x-6 gap-y-3 border-t border-slate-100 pt-5 sm:grid-cols-[1.25fr_1fr]">
                            @foreach ($s['points'] as $p)
                                <li class="flex items-start gap-2.5 text-sm font-medium text-ink/85">
                                    <svg class="mt-[3px] shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0033a0" stroke-width="3" aria-hidden="true"><path d="M5 12l5 5L20 7" /></svg>
                                    {{ $p }}
                                </li>
                            @endforeach
                        </ul>
                        <div class="flex items-center justify-between gap-3">
                            {{-- The link covers the whole card (after:inset-0), so any tap opens the service. --}}
                            <a
                                href="{{ $s['cta_url'] ?: '/services/'.$s['slug'] }}"
                                class="inline-flex items-center gap-1.5 rounded-md bg-brand-50 px-4 py-2.5 text-sm font-bold text-brand-700 transition after:absolute after:inset-0 group-hover:bg-brand-700 group-hover:text-white"
                            >
                                {{ $s['cta_label'] ?: 'Get started' }} <span aria-hidden="true">→</span>
                            </a>
                            @if ($s['price_label'])
                                <span class="text-sm font-bold text-brand-700">{{ $s['price_label'] }}</span>
                            @endif
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
