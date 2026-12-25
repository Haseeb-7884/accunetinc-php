<x-layouts.app
    title="IT Deals & Recommended Products"
    description="Software, hardware and IT services recommended by the Accunet Inc. team, from trusted vendor partners."
>
    <main id="main" class="flex-1 bg-brand-50/60">
        <x-page-hero
            eyebrow="Recommended by our team"
            title="IT deals & products"
            text="Tools and services we trust, from vetted vendor partners. Click through to buy directly from the vendor."
            :crumbs="['Home' => '/', 'Deals' => null]"
        />
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-6 sm:py-16 lg:px-8">
            @if ($products->isEmpty())
                <div class="rounded-2xl bg-white p-10 text-center ring-1 ring-slate-200">
                    <p class="text-lg font-bold">New deals are on the way</p>
                    <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">We're onboarding our first vendor partners. Check back soon, or ask us for a recommendation.</p>
                    <div class="mt-6 flex justify-center gap-3">
                        <a href="/#contact" class="rounded-md bg-brand-700 px-5 py-2.5 text-sm font-bold text-white">Ask for advice</a>
                        <a href="/partners" class="rounded-md border border-slate-200 bg-white px-5 py-2.5 text-sm font-bold">Become a vendor</a>
                    </div>
                </div>
            @else
                {{-- resources/js/site/deals.js filters the cards. --}}
                <div id="deal-list">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <input type="search" placeholder="Search products" aria-label="Search products" class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm outline-none focus:border-brand-600 focus:ring-4 focus:ring-brand-100 sm:max-w-xs">
                        <div class="-mx-1 flex gap-1 overflow-x-auto px-1 pb-1">
                            @foreach (['', ...$categories] as $category)
                                <button type="button" data-category="{{ $category }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" class="shrink-0 rounded-full bg-white px-3.5 py-1.5 text-sm font-semibold text-slate-600 ring-1 ring-slate-200 transition not-aria-pressed:hover:text-brand-700 aria-pressed:bg-brand-700 aria-pressed:text-white aria-pressed:ring-0">{{ $category ?: 'All' }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($products as $product)
                            <x-deal-card :product="$product" />
                        @endforeach
                    </div>
                    <p data-empty class="mt-10 hidden text-center text-sm text-slate-500">No products match your search.</p>
                </div>
            @endif

            <p class="mt-10 text-center text-xs text-slate-500">
                Disclosure: Accunet may earn a commission when you buy through these links, at no extra cost to you.
                <a href="/partners" class="font-semibold text-brand-700 hover:underline">Become a vendor partner</a>
            </p>
        </div>
    </main>
</x-layouts.app>
