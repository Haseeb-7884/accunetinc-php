<section id="faq" class="bg-slate-50 px-5 py-20 sm:px-6 sm:py-28 lg:px-8">
    <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:gap-16">
        <div data-reveal class="lg:sticky lg:top-28 lg:self-start">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">FAQs</p>
            <h2 class="mt-3 text-[1.75rem] font-extrabold leading-tight tracking-tight text-slate-900 sm:text-4xl">Questions we hear often</h2>
            <span class="mt-5 block h-1 w-14 rounded-full bg-gold-500" aria-hidden="true"></span>
            <p class="mt-5 text-slate-600">Quick answers about our services, remote support and IT deals.</p>
            <div class="mt-8 rounded-2xl bg-brand-700 p-6 text-white shadow-xl shadow-brand-700/20">
                <p class="text-lg font-bold">Can't find your answer?</p>
                <p class="mt-1 text-sm text-white/75">Browse all the questions, or ask our team directly.</p>
                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="/faq" class="inline-flex h-10 items-center rounded-lg bg-gold-500 px-4 text-sm font-bold text-brand-900 hover:bg-gold-400">See all FAQs</a>
                    <a href="#contact" class="inline-flex h-10 items-center rounded-lg bg-white/10 px-4 text-sm font-semibold ring-1 ring-white/25 hover:bg-white/20">Ask a question</a>
                </div>
            </div>
        </div>
        <div data-reveal style="--d: 120ms">
            <x-faq-list :items="$faqs" group="faq-home" open-first />
        </div>
    </div>
</section>
