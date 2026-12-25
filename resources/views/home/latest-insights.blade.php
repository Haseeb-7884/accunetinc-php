<section id="insights" class="bg-white pb-20 sm:pb-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div data-reveal class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">IT insights</p>
                <h2 class="mt-3 text-[1.75rem] font-extrabold leading-tight tracking-tight sm:text-4xl">Latest tips from our team</h2>
                <span class="mt-5 block h-1 w-14 rounded-full bg-gold-500" aria-hidden="true"></span>
            </div>
            <a href="/insights" class="text-sm font-bold uppercase tracking-wider text-brand-700 hover:text-brand-600">
                See all articles →
            </a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($articles as $i => $a)
                <div data-reveal style="--d: {{ $i * 100 }}ms">
                    <x-article-card :article="$a" />
                </div>
            @endforeach
        </div>
    </div>
</section>
