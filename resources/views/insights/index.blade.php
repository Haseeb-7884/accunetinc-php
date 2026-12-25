<x-layouts.app
    title="IT Insights – Tips & Guides"
    description="Practical IT tips and guides from Accunet Inc.: troubleshooting, cyber security, Google Workspace migration and choosing between Google Workspace and Microsoft 365."
>
    <main id="main" class="flex-1 bg-brand-50/60">
        <x-page-hero
            eyebrow="IT insights"
            title="Tips and guides from our team"
            text="Practical advice to keep your computers, email and phones running smoothly, written by the people who fix them every day."
            :crumbs="['Home' => '/', 'Insights' => null]"
        />
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-6 sm:py-20 lg:px-8">
            @if ($articles->isNotEmpty())
                <x-article-card :article="$articles->first()" featured />
            @else
                <p class="text-slate-600">Our first articles are on their way.</p>
            @endif
            <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles->skip(1) as $article)
                    <x-article-card :$article />
                @endforeach
            </div>
        </div>
    </main>
</x-layouts.app>
