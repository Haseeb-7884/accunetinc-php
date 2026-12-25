{{-- Free self-service checkers and help from our team, side by side on wide screens. On phones
     they share one spot with a switch, so the page doesn't get longer. --}}
@php
    $checkers = [
        [
            'href' => '/tools/website-check',
            'title' => 'Website Checker',
            'tag' => 'Free tool',
            'text' => 'Find what\'s holding your website back: security, Google (SEO), speed and mobile basics, each explained in plain words with a fix.',
            'cta' => 'Analyze my website',
            'icon' => '<rect x="3" y="4" width="18" height="14" rx="2" /><path d="M3 8h18M10 15l1.5 1.5L15 13" />',
        ],
        [
            'href' => '/tools/email-check',
            'title' => 'Email Setup Checker',
            'tag' => 'New · Free',
            'text' => 'See who hosts your business email and check the MX, SPF, DKIM and DMARC records that keep it out of spam and stop others sending as you.',
            'cta' => 'Check my email setup',
            'icon' => '<rect x="3" y="5" width="18" height="14" rx="2" /><path d="M3 7l9 6 9-6" />',
        ],
        [
            'href' => '/tools/cloud-check',
            'title' => 'Cloud Hosting Checker',
            'tag' => 'New · Free',
            'text' => 'Find where your site runs (AWS, Google Cloud, Azure and more) and check its SSL certificate, HTTPS, HTTP/2, CDN, speed and DNS.',
            'cta' => 'Check my hosting',
            'icon' => '<path d="M7 18a4 4 0 01-.6-8 6 6 0 0111.4-1.5A4.5 4.5 0 0117.5 18H7z" /><path d="M10 14l1.5 1.5L15 12" />',
        ],
    ];

    $help = [
        [
            'href' => '/help-desk',
            'title' => 'Help Desk',
            'tag' => 'Open a ticket',
            'text' => 'Report a problem in a minute. Choose a category and priority, and we\'ll track it to a fix.',
            'cta' => 'Submit a ticket',
            'icon' => '<path d="M4 5h16v10H8l-4 4V5z" /><path d="M8 9h8M8 12h5" />',
        ],
        [
            'href' => '/#remote-support',
            'title' => 'Remote Support',
            'tag' => 'Fix it remotely',
            'text' => 'A technician connects to your computer securely, with your permission, and fixes it while you watch.',
            'cta' => 'Book a session',
            'icon' => '<rect x="3" y="4" width="18" height="12" rx="2" /><path d="M8 20h8M12 16v4M9 10l2 2 4-4" />',
        ],
        [
            'href' => '/tools/system-check',
            'title' => 'System Check',
            'tag' => 'Free tool',
            'text' => 'See your device, browser and connection details instantly, and attach them to a ticket.',
            'cta' => 'Run the check',
            'icon' => '<path d="M3 12h4l3-8 4 16 3-8h4" />',
        ],
        [
            'href' => '/insights',
            'title' => 'IT Insights',
            'tag' => 'Tips & guides',
            'text' => 'Practical guides on security, troubleshooting, Google Workspace and Microsoft 365 from our team.',
            'cta' => 'Read the guides',
            'icon' => '<path d="M4 5a2 2 0 012-2h12v16H6a2 2 0 00-2 2V5z" /><path d="M4 19a2 2 0 012-2h12M8 7h6M8 11h6" />',
        ],
    ];
@endphp

<section id="it-tools" class="bg-white pb-16 sm:pb-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div data-reveal class="flex flex-col items-start justify-between gap-5 border-t border-slate-200 pt-14 sm:pt-20 md:flex-row md:items-end">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">IT tools & resources</p>
                <h2 class="mt-3 text-[1.75rem] font-extrabold leading-tight tracking-tight sm:text-4xl">Everything you need to get IT help, in one place</h2>
                <span class="mt-5 block h-1 w-14 rounded-full bg-gold-500" aria-hidden="true"></span>
            </div>
            <p class="max-w-md text-slate-600">
                Check your website, email or hosting yourself in seconds, or hand it to our team. Free for our customers and visitors.
            </p>
        </div>

        {{-- Phones and tablets: switch between the two blocks. --}}
        <div role="tablist" aria-label="IT tools" class="mt-8 grid grid-cols-2 gap-1 rounded-xl bg-slate-100 p-1 lg:hidden">
            @foreach (['checkers' => ['Free checkers', $checkers], 'help' => ['Get help', $help]] as $k => [$label, $tools])
                <button
                    type="button"
                    role="tab"
                    data-tools-tab="{{ $k }}"
                    aria-selected="{{ $k === 'checkers' ? 'true' : 'false' }}"
                    aria-controls="tools-{{ $k }}"
                    class="rounded-lg px-3 py-2.5 text-sm font-bold text-slate-500 transition hover:text-slate-800 aria-selected:bg-white aria-selected:text-brand-700 aria-selected:shadow-sm"
                >
                    {{ $label }} <span class="font-semibold text-slate-400">({{ count($tools) }})</span>
                </button>
            @endforeach
        </div>

        <div data-reveal class="mt-4 grid gap-6 lg:mt-12 lg:grid-cols-2 lg:gap-8">
            <div id="tools-checkers" role="tabpanel" class="flex-col rounded-3xl bg-brand-50/70 p-4 ring-1 ring-brand-100 sm:p-7 lg:flex">
                <div class="mb-5 flex items-end justify-between gap-4 px-1">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900 sm:text-xl">Free checkers</h3>
                        <p class="mt-0.5 text-sm text-slate-500">An instant report with a plain-English fix for every problem.</p>
                    </div>
                    <span class="hidden shrink-0 rounded-full bg-gold-500 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-brand-900 sm:inline">Do it yourself</span>
                </div>
                <div class="grid flex-1 auto-rows-fr gap-3">
                    @foreach ($checkers as $tool)
                        <x-tool-row :tool="$tool" />
                    @endforeach
                </div>
            </div>

            <div id="tools-help" role="tabpanel" class="max-lg:hidden flex-col rounded-3xl bg-brand-700 p-4 text-white shadow-2xl shadow-brand-700/20 sm:p-7 lg:flex">
                <div class="mb-5 flex items-end justify-between gap-4 px-1">
                    <div>
                        <h3 class="text-lg font-extrabold sm:text-xl">Get help from our team</h3>
                        <p class="mt-0.5 text-sm text-white/65">Real people, usually within one business day.</p>
                    </div>
                    <span class="hidden shrink-0 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-gold-400 sm:inline">We do it</span>
                </div>
                <div class="grid flex-1 auto-rows-fr gap-3">
                    @foreach ($help as $tool)
                        <x-tool-row :tool="$tool" dark />
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
