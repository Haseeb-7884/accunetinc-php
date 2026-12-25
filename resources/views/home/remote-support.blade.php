@use('App\Models\Plan')
@use('App\Support\Content')
@php
    $fixes = [
        'Slow or freezing computer',
        'Virus & malware removal',
        'Software errors & crashes',
        'Email & Outlook / Gmail setup',
        'Printer & driver problems',
        'Software install & updates',
        'Google Workspace & Microsoft 365',
        'Backups & data safety',
    ];

    $steps = [
        ['title' => 'Book & pay', 'text' => 'Choose a session or plan and pay securely online.'],
        ['title' => 'Download the app', 'text' => 'Install the small '.Content::company('support_app_name').' support app on your computer.'],
        ['title' => 'Share your code', 'text' => 'Read us the session code. You watch everything and can end the session at any time.'],
        ['title' => 'We fix it', 'text' => 'Our technician solves the problem. If it needs more time, we ask you first.'],
    ];

    $promises = [
        'We only connect when you share your session code, and you see everything we do.',
        'You can disconnect at any moment with one click.',
        'We only open what\'s needed for the fix, and we never store your files or passwords.',
        'Access ends when the session ends. Nothing stays open afterward.',
        'Extra work only happens after you approve and pay for it.',
        'Only the owner of the computer, or someone they authorize, may start a session.',
    ];
@endphp

<section id="remote-support" class="bg-brand-50 py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        {{-- Intro --}}
        <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <div data-reveal>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">Remote IT support</p>
                <h2 class="mt-3 text-[1.75rem] font-extrabold leading-tight tracking-tight sm:text-4xl">
                    Computer trouble? We'll fix it remotely.
                </h2>
                <span class="mt-5 block h-1 w-14 rounded-full bg-gold-500" aria-hidden="true"></span>
                <p class="mt-6 text-base leading-relaxed text-slate-600 sm:text-lg">
                    No need to bring your computer in. With your permission, our technician connects to your computer over a
                    secure connection and fixes software problems while you watch.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="#support-plans" class="rounded-md bg-brand-700 px-7 py-4 text-center text-sm font-bold uppercase tracking-wider text-white transition hover:bg-brand-800">
                        Book a session
                    </a>
                    <a
                        href="{{ Content::company('support_app_url') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 rounded-md border border-brand-700/30 bg-white px-7 py-4 text-sm font-bold uppercase tracking-wider text-brand-700 transition hover:border-brand-700"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3v12M7 10l5 5 5-5M5 21h14" />
                        </svg>
                        Download support app
                    </a>
                </div>
            </div>

            <div data-reveal style="--d: 150ms" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xl shadow-brand-700/5 sm:p-8">
                <h3 class="text-base font-bold">What we can fix remotely</h3>
                <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                    @foreach ($fixes as $f)
                        <li class="flex gap-2.5 text-sm text-ink/85">
                            <x-check-icon class="text-brand-700" />
                            {{ $f }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- How it works --}}
        <ol class="mt-16 grid gap-5 sm:grid-cols-2 lg:grid-cols-4 lg:gap-6">
            @foreach ($steps as $i => $s)
                <li data-reveal style="--d: {{ $i * 100 }}ms" class="relative rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-gold-500 text-sm font-extrabold text-brand-900">{{ $i + 1 }}</span>
                    <h3 class="mt-4 font-bold">{{ $s['title'] }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $s['text'] }}</p>
                </li>
            @endforeach
        </ol>

        {{-- Pricing --}}
        <div id="support-plans" class="mt-20 scroll-mt-24">
            <div data-reveal class="mx-auto max-w-2xl text-center">
                <h3 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Simple, upfront pricing</h3>
                <p class="mt-3 text-slate-600">Pay for one fix, add time when a job needs it, or stay covered every month.</p>
            </div>

            <div class="mt-10 grid items-stretch gap-6 md:grid-cols-3">
                @foreach (Content::plans() as $id => $p)
                    <div data-reveal style="--d: {{ $loop->index * 100 }}ms" class="flex">
                        <article
                            class="relative flex w-full flex-col rounded-2xl p-7 transition duration-300 hover:-translate-y-1 {{ $p->featured ? 'bg-brand-700 text-white shadow-2xl shadow-brand-700/30 md:-my-3 md:py-10' : 'bg-white shadow-sm ring-1 ring-slate-200 hover:shadow-xl hover:shadow-brand-700/10' }}"
                        >
                            @if ($p->featured)
                                <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-gold-500 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-brand-900">
                                    Best value
                                </span>
                            @endif
                            <h4 class="text-lg font-bold">{{ $p->name }}</h4>
                            <p class="mt-1 text-sm {{ $p->featured ? 'text-white/70' : 'text-slate-500' }}">{{ $p->description }}</p>
                            <p class="mt-6 flex items-baseline gap-1.5">
                                <span class="text-4xl font-extrabold {{ $p->featured ? 'text-gold-500' : 'text-brand-700' }}">{{ $p->price }}</span>
                                <span class="text-sm {{ $p->featured ? 'text-white/70' : 'text-slate-500' }}">{{ $p->unit }}</span>
                            </p>
                            <ul class="mt-6 flex-1 space-y-3">
                                @foreach ($p->features as $f)
                                    <li class="flex gap-2.5 text-sm">
                                        <x-check-icon :class="$p->featured ? 'text-gold-500' : 'text-brand-700'" />
                                        {{ $f }}
                                    </li>
                                @endforeach
                            </ul>
                            <a
                                href="/book?plan={{ $id }}"
                                class="mt-8 rounded-md px-6 py-3.5 text-center text-sm font-bold uppercase tracking-wider transition {{ $p->featured ? 'bg-gold-500 text-brand-900 hover:bg-gold-400' : 'bg-brand-700 text-white hover:bg-brand-800' }}"
                            >
                                {{ $p->cta }}
                            </a>
                            <x-accepts-paypal :light="$p->featured" :text="$id === Plan::MONTHLY ? 'Monthly via PayPal or card' : 'PayPal or any card'" class="mt-3 justify-center" />
                        </article>
                    </div>
                @endforeach
            </div>
            <p class="mt-6 text-center text-xs text-slate-500">
                Prices in USD. Hardware repairs aren't covered by remote support. Pay securely with PayPal, or with any debit or credit card through PayPal checkout.
            </p>
        </div>

        {{-- Consent & privacy --}}
        <div data-reveal class="mt-16 grid gap-6 rounded-2xl border border-brand-600/20 bg-white p-6 sm:p-8 lg:grid-cols-[auto_1fr] lg:gap-10">
            <div class="flex items-center gap-4 lg:flex-col lg:items-start">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-brand-700 text-gold-500">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z" />
                        <path d="M9 12l2 2 4-4" />
                    </svg>
                </span>
                <div>
                    <h3 class="font-bold">Your consent and privacy</h3>
                    <p class="text-sm text-slate-500 lg:mt-1 lg:max-w-[14rem]">You stay in control from start to finish.</p>
                </div>
            </div>
            <ul class="grid gap-3 sm:grid-cols-2">
                @foreach ($promises as $t)
                    <li class="flex gap-2.5 text-sm text-ink/85">
                        <x-check-icon class="text-green-600" />
                        {{ $t }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
