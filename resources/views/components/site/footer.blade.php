@use('App\Support\Content')

@php
    $services = Content::services()->take(8)
        ->map(fn (array $s) => ['href' => "/services/{$s['slug']}", 'label' => Str::before($s['title'], ' for ')]) // "AI Consulting for Small Businesses" is too long here
        ->push(['href' => '/#remote-support', 'label' => 'Remote IT Support']);
@endphp

<footer class="bg-brand-950 text-white/65">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:grid-cols-2 sm:px-6 lg:grid-cols-5 lg:px-8">
        <div class="sm:col-span-2">
            <a href="/" aria-label="Accunet Inc. home"><x-logo /></a>
            <p class="mt-4 max-w-sm text-sm leading-relaxed">
                Internet consulting since {{ Content::company('founded') }}: web development, Google Workspace &amp; Microsoft 365, cloud computing, AI consulting and remote IT support for
                businesses that want technology built around their goals.
            </p>
        </div>
        @foreach (['Services' => $services, 'IT Tools' => config('site.footer_tools')] as $title => $links)
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white">{{ $title }}</h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    @foreach ($links as $l)
                        <li><a href="{{ $l['href'] }}" class="hover:text-gold-400">{{ $l['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-white">Get in touch</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li>{{ Content::address() }}</li>
                <li><a href="mailto:{{ Content::company('email') }}" class="hover:text-gold-400">{{ Content::company('email') }}</a></li>
                <li><a href="/#careers" class="hover:text-gold-400">Careers</a></li>
                <li><a href="/partners" class="hover:text-gold-400">Become a vendor</a></li>
                <li><a href="/login" class="hover:text-gold-400">Partner login</a></li>
                <li><a href="/#contact" class="hover:text-gold-400">Contact</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-5 py-6 text-xs sm:flex-row sm:px-6 lg:px-8">
            <p>© {{ Content::company('founded') }} Accunet Inc. All rights reserved.</p>
            <x-accepts-paypal light text="Services can be paid by PayPal or any major card" />
        </div>
    </div>
</footer>
