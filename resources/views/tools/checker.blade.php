{{-- The site-wide chat is left out here: the page has its own service assistant. --}}
<x-layouts.app :title="$checker['page']['title']" :description="$checker['page']['description']" :chat="false">
    <main id="main" class="flex-1 bg-slate-50">
        <x-page-hero eyebrow="Free IT tool" :title="$checker['name']" :text="$checker['page']['text']" :crumbs="['Home' => '/', 'IT Tools' => '/#it-tools', $checker['name'] => null]" />
        <section class="mx-auto w-full max-w-7xl px-5 pt-6 pb-10 sm:px-6 sm:py-14 lg:px-8">
            <x-desk :$service start="analyze" />
            <p class="mt-6 text-center text-sm text-slate-500">
                {{ $checker['page']['question'] }} <a href="/services/{{ $service['slug'] }}" class="font-semibold text-brand-700 hover:underline">See our {{ $service['title'] }} service →</a>
            </p>
        </section>
    </main>
</x-layouts.app>
