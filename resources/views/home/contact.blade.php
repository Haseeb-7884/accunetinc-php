@use('App\Support\Content')
@php($address = Content::address())

<section id="contact" class="relative overflow-hidden bg-sky-500">
    <x-chevron class="text-white" />
    <div class="absolute inset-0 top-8 bg-gradient-to-br from-sky-500 via-sky-500 to-brand-700 sm:top-14" aria-hidden="true"></div>
    <div class="relative mx-auto grid max-w-7xl gap-10 px-5 pt-14 pb-20 sm:px-6 sm:pb-28 lg:grid-cols-5 lg:gap-12 lg:px-8">
        <div data-reveal class="text-white lg:col-span-2">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-gold-400">Contact us</p>
            <h2 class="mt-3 text-[1.75rem] font-extrabold leading-tight tracking-tight sm:text-4xl">Let's talk about what's next</h2>
            <p class="mt-4 text-base text-white/85 sm:text-lg">
                Whether you're looking to start a new project or to further your career, we'd love to hear from you.
            </p>

            <dl class="mt-8 space-y-5">
                <div class="flex gap-4">
                    <dt class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white/15">
                        <span class="sr-only">Address</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.5-7-12a7 7 0 0114 0c0 5.5-7 12-7 12z" /><circle cx="12" cy="9" r="2.5" /></svg>
                    </dt>
                    <dd class="pt-2.5 font-medium"><a href="{{ Content::company('maps_url') }}" target="_blank" rel="noopener noreferrer" class="hover:text-gold-400">{{ $address }}</a></dd>
                </div>
                <div class="flex gap-4">
                    <dt class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white/15">
                        <span class="sr-only">Email</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" /><path d="M3 7l9 6 9-6" /></svg>
                    </dt>
                    <dd class="pt-2.5 font-medium break-all">
                        <a href="mailto:{{ Content::company('email') }}" class="hover:text-gold-400">{{ Content::company('email') }}</a>
                    </dd>
                </div>
            </dl>

            <div class="mt-8 overflow-hidden rounded-2xl border-4 border-white/20 bg-white/10 shadow-xl">
                <x-map-embed :address="$address" />
            </div>
        </div>

        <div data-reveal style="--d: 150ms" class="lg:col-span-3">
            @include('home.contact-form')
        </div>
    </div>
</section>
