@use('App\Support\Content')

<x-layouts.app
    title="FAQs – Services, Remote Support, Deals & Vendors"
    description="Answers to common questions about Accunet Inc.: our services, remote IT support prices and safety, how our IT deals work, and how vendors join as partners."
    :structured-data="$structuredData"
>
    <main id="main" class="flex-1 bg-slate-50">
        <x-page-hero
            eyebrow="FAQs"
            title="Frequently asked questions"
            :text="$total.' quick answers about our services, remote support, IT deals and the vendor program.'"
            :crumbs="['Home' => '/', 'FAQs' => null]"
        />

        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-6 sm:py-16 lg:px-8">
            <nav aria-label="FAQ topics" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ($groups as $topic => $group)
                    <a href="#{{ $topic }}" class="group flex flex-col gap-3 rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-md hover:ring-brand-600/40 sm:p-5">
                        <span class="grid h-10 w-10 place-items-center rounded-lg bg-brand-50 text-brand-700 transition-colors group-hover:bg-brand-700 group-hover:text-white">
                            <x-faq-icon :topic="$topic" class="h-5 w-5" />
                        </span>
                        <span>
                            <span class="block text-sm font-bold text-slate-900">{{ $group['title'] }}</span>
                            <span class="text-xs text-slate-500">{{ count($group['items']) }} questions</span>
                        </span>
                    </a>
                @endforeach
            </nav>

            <div class="mt-14 space-y-14">
                {{-- Questions are numbered across all topics. --}}
                @php $number = 1; @endphp
                @foreach ($groups as $topic => $group)
                    <section id="{{ $topic }}" class="scroll-mt-28 lg:grid lg:grid-cols-[280px_1fr] lg:gap-12">
                        <header class="mb-5 flex items-start gap-4 lg:sticky lg:top-28 lg:mb-0 lg:self-start">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-brand-700 text-white shadow-lg shadow-brand-700/20">
                                <x-faq-icon :topic="$topic" class="h-6 w-6" />
                            </span>
                            <div>
                                <h2 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">{{ $group['title'] }}</h2>
                                <p class="mt-1 text-sm text-slate-500">{{ $group['text'] }}</p>
                                <span class="mt-3 block h-1 w-10 rounded-full bg-gold-500" aria-hidden="true"></span>
                            </div>
                        </header>
                        <x-faq-list :items="$group['items']" group="faq" :start-at="$number" />
                    </section>
                    @php $number += count($group['items']); @endphp
                @endforeach
            </div>

            <div class="relative mt-16 overflow-hidden rounded-2xl bg-brand-700 p-6 text-white sm:p-10">
                <div class="bg-grid absolute inset-0 opacity-60" aria-hidden="true"></div>
                <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-2xl font-extrabold tracking-tight">Still have a question?</h2>
                        <p class="mt-2 max-w-md text-sm text-white/80">Ask us directly. Our team replies within one business day.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="/#contact" class="inline-flex h-11 items-center rounded-lg bg-gold-500 px-5 text-sm font-bold text-brand-900 hover:bg-gold-400">Ask us</a>
                        <a href="/help-desk" class="inline-flex h-11 items-center rounded-lg bg-white/10 px-5 text-sm font-semibold ring-1 ring-white/25 hover:bg-white/20">Open a ticket</a>
                        <a href="mailto:{{ Content::company('email') }}" class="inline-flex h-11 items-center rounded-lg bg-white/10 px-5 text-sm font-semibold ring-1 ring-white/25 hover:bg-white/20">Email us</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-layouts.app>
