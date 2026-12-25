<x-layouts.app :structured-data="$structuredData">
    <main id="main" class="flex-1">
        @include('home.hero')
        @include('home.stats')
        @include('home.platforms')
        @include('home.services')
        @include('home.tools-hub')
        @include('home.process')
        @include('home.about')
        @include('home.remote-support')
        @include('home.careers')
        @includeWhen($articles->isNotEmpty(), 'home.latest-insights')
        @includeWhen($faqs->isNotEmpty(), 'home.faq')
        @include('home.contact')
    </main>
</x-layouts.app>
