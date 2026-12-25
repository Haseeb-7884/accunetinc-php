@use('App\Support\Content')
@php
    $reasons = [
        ['title' => 'Custom-built', 'text' => 'Made for your goals, never a package.', 'icon' => 'M12 3l2.5 5 5.5.8-4 3.9.9 5.5L12 15.6 7.1 18.2l.9-5.5-4-3.9 5.5-.8z'],
        ['title' => 'Proven results', 'text' => 'Our customers are our best reference.', 'icon' => 'M20 6L9 17l-5-5'],
        ['title' => 'Since '.Content::company('founded'), 'text' => 'Over two decades serving businesses.', 'icon' => 'M12 7v5l3 2M12 21a9 9 0 100-18 9 9 0 000 18z'],
    ];

    // What the team does, one line per service area (with the tools behind it).
    $skills = [
        ['name' => 'Web & app development', 'stack' => 'React, Next.js, TypeScript, Node.js, PHP', 'icon' => 'web', 'href' => '/services/website-development', 'level' => 95],
        ['name' => 'Google Workspace & Microsoft 365', 'stack' => 'Setup, migration, email security, admin', 'icon' => 'mail', 'href' => '/services/google-workspace-microsoft-365', 'level' => 94],
        ['name' => 'Cloud & DevOps', 'stack' => 'AWS, Microsoft Azure, Google Cloud, CI/CD', 'icon' => 'cloud', 'href' => '/services/cloud-computing', 'level' => 96],
        ['name' => 'Remote IT support', 'stack' => 'Troubleshooting, devices, networks, security', 'icon' => 'support', 'href' => '/#remote-support', 'level' => 97],
        ['name' => 'AI consulting', 'stack' => 'Strategy, tool setup, automation, training', 'icon' => 'ai', 'href' => '/services/ai-consulting', 'level' => null],
    ];

    $checkers = [
        ['href' => '/tools/website-check', 'label' => 'Website'],
        ['href' => '/tools/email-check', 'label' => 'Email'],
        ['href' => '/tools/cloud-check', 'label' => 'Hosting'],
        ['href' => '/tools/system-check', 'label' => 'System'],
    ];
@endphp

<section id="about" class="py-20 sm:py-28">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 sm:px-6 lg:grid-cols-2 lg:gap-16 lg:px-8">
        <div data-reveal>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">Who we are</p>
            <h2 class="mt-3 text-[1.75rem] font-extrabold leading-tight tracking-tight sm:text-4xl">A small team with big capability</h2>
            <span class="mt-5 block h-1 w-14 rounded-full bg-gold-500" aria-hidden="true"></span>
            <p class="mt-6 text-base leading-relaxed text-slate-600 sm:text-lg">
                Accunet Inc. is an internet consulting company founded in {{ Content::company('founded') }}, with full-time staff in our US office in {{ Content::company('city') }},
                California. We build websites and apps, set up and secure Google Workspace and Microsoft 365, run businesses on AWS, Azure and Google Cloud, help small businesses put AI to work, and fix IT problems remotely.
            </p>
            <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg">
                We take on projects from clients committed to building high-end web solutions, and our valued customers are our
                biggest reference.
            </p>
            <ul class="mt-8 grid overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/60 sm:grid-cols-3 sm:divide-x sm:divide-slate-200 max-sm:divide-y max-sm:divide-slate-200">
                @foreach ($reasons as $r)
                    <li class="flex items-start gap-3 p-4 sm:flex-col sm:gap-2.5 sm:p-5">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brand-700 text-gold-500">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="{{ $r['icon'] }}" />
                            </svg>
                        </span>
                        <span>
                            <span class="block whitespace-nowrap text-[15px] font-bold text-slate-900">{{ $r['title'] }}</span>
                            <span class="mt-0.5 block text-sm leading-snug text-slate-500">{{ $r['text'] }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div data-reveal style="--d: 150ms" class="min-w-0 rounded-3xl bg-brand-700 p-6 text-white shadow-2xl shadow-brand-700/25 sm:p-9">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold">What we do every day</h3>
                    <p class="mt-1 text-sm text-white/65">Our in-house team, across every service we offer</p>
                </div>
                <span class="hidden shrink-0 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-gold-400 sm:inline">Since {{ Content::company('founded') }}</span>
            </div>
            <ul class="mt-7 space-y-5">
                @foreach ($skills as $s)
                    <li>
                        <a href="{{ $s['href'] }}" class="group flex items-center gap-4">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/10 text-gold-400 transition group-hover:bg-gold-500 group-hover:text-brand-900">
                                <x-service-icon :name="$s['icon']" :size="20" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-baseline justify-between gap-3 text-sm font-semibold">
                                    <span class="group-hover:text-gold-400">{{ $s['name'] }}</span>
                                    @if ($s['level'] === null)
                                        <span class="rounded-full bg-gold-500 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brand-900">New</span>
                                    @else
                                        <span class="text-gold-500">{{ $s['level'] }}%</span>
                                    @endif
                                </span>
                                <span class="mt-0.5 block truncate text-xs text-white/55">{{ $s['stack'] }}</span>
                                @if ($s['level'] !== null)
                                    <span class="mt-2 block h-2 overflow-hidden rounded-full bg-white/15" role="progressbar" aria-valuenow="{{ $s['level'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $s['name'] }}">
                                        <span class="grow-bar block h-full rounded-full bg-gold-500" style="width: {{ $s['level'] }}%"></span>
                                    </span>
                                @endif
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="mt-7 flex flex-wrap items-center gap-2 border-t border-white/10 pt-5">
                <span class="mr-1 text-xs font-semibold text-white/60">Free checkers we built:</span>
                @foreach ($checkers as $t)
                    <a href="{{ $t['href'] }}" class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-gold-500 hover:text-brand-900">
                        {{ $t['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
