<x-layouts.app :title="$article->title" :description="$article->excerpt" :structured-data="$structuredData">
    <main id="main" class="flex-1 bg-white">
        <x-page-hero :eyebrow="$article->category" :title="$article->title" :crumbs="['Home' => '/', 'Insights' => '/insights', $article->category => null]">
            <p class="animate-fade-up mt-5 text-sm text-white/70">
                {{ $article->published_on->format('F j, Y') }} · {{ $article->read_mins }} min read · By the Accunet team
            </p>
        </x-page-hero>

        <article class="mx-auto max-w-3xl px-5 py-12 text-[17px] sm:px-6 sm:py-16">
            <div class="mb-10 overflow-hidden rounded-2xl shadow-lg ring-1 ring-black/5">
                <x-article-art :$article class="block aspect-[16/9] h-auto w-full" />
            </div>
            <p class="text-lg font-medium leading-relaxed text-ink sm:text-xl">{{ $article->excerpt }}</p>
            @foreach ($article->blocks() as $block)
                @switch ($block['type'])
                    @case ('heading')
                        <h2 class="mt-10 text-xl font-bold sm:text-2xl">{{ $block['text'] }}</h2>
                        @break
                    @case ('paragraph')
                        <p class="mt-4 leading-relaxed text-slate-700">{{ $block['text'] }}</p>
                        @break
                    @case ('list')
                        <ul class="mt-4 space-y-2.5">
                            @foreach ($block['items'] as $item)
                                <li class="flex gap-3 leading-relaxed text-slate-700">
                                    <span class="mt-2.5 h-1.5 w-1.5 shrink-0 rounded-full bg-gold-500" aria-hidden="true"></span>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                        @break
                    @case ('tip')
                        <div class="mt-10 rounded-2xl border-l-4 border-gold-500 bg-brand-50 p-6">
                            <p class="font-semibold text-brand-800">{{ $block['text'] }}</p>
                            <div class="mt-4 flex flex-wrap gap-3">
                                <a href="/help-desk" class="rounded-md bg-brand-700 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-brand-800">Open a ticket</a>
                                <a href="/#support-plans" class="rounded-md bg-gold-500 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-brand-900 hover:bg-gold-400">Book remote support</a>
                            </div>
                        </div>
                        @break
                @endswitch
            @endforeach
        </article>

        <section class="border-t border-slate-200 bg-brand-50/60 py-14 sm:py-20">
            <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-extrabold tracking-tight">More from IT Insights</h2>
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    @foreach ($related as $other)
                        <x-article-card :article="$other" />
                    @endforeach
                </div>
            </div>
        </section>
    </main>
</x-layouts.app>
