@php
    // The values are filled in by resources/js/site/system-check.js.
    $details = [
        'os' => 'Operating system', 'browser' => 'Browser', 'device' => 'Device type', 'screen' => 'Screen',
        'cores' => 'Processor', 'memory' => 'Memory', 'language' => 'Language', 'timezone' => 'Time zone',
        'localTime' => 'Local time', 'online' => 'Network status', 'connection' => 'Connection', 'cookies' => 'Cookies',
    ];
@endphp

<x-layouts.app
    title="Free System Check – Device, Browser & Connection Info"
    description="Free online system check from Accunet Inc. See your operating system, browser, screen, connection type and response time, then attach it to a support ticket."
>
    <main id="main" class="flex-1 bg-brand-50/60">
        <x-page-hero
            eyebrow="Free IT tool"
            title="System Check"
            text="Instantly see the details our technicians usually ask for: your device, browser, screen and connection. Share them with one click."
            :crumbs="['Home' => '/', 'IT Tools' => '/#it-tools', 'System Check' => null]"
        />
        <div class="mx-auto max-w-5xl px-5 py-14 sm:px-6 sm:py-20 lg:px-8">
            <div id="system-check">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl bg-brand-700 p-6 text-white sm:col-span-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-gold-400">Response time to our server</p>
                        <div class="mt-3 flex items-end gap-3">
                            <span data-ms class="text-5xl font-extrabold" aria-live="polite">–</span>
                            <span class="pb-1.5 text-white/70">ms</span>
                            <span data-grade class="empty:hidden"></span>
                        </div>
                        <p class="mt-3 text-sm text-white/70">
                            Lower is better. Under 100 ms feels instant; above 250 ms you may notice lag in video calls and online meetings.
                        </p>
                    </div>
                    <div class="flex flex-col gap-3 rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                        <button type="button" data-run disabled class="rounded-md bg-brand-700 py-3 text-sm font-bold uppercase tracking-wider text-white transition hover:bg-brand-800 disabled:opacity-50">Run again</button>
                        <button type="button" data-copy disabled class="rounded-md border border-brand-700/30 py-3 text-sm font-bold uppercase tracking-wider text-brand-700 transition hover:border-brand-700">Copy report</button>
                        <a href="/help-desk?system=1" class="rounded-md bg-gold-500 py-3 text-center text-sm font-bold uppercase tracking-wider text-brand-900 transition hover:bg-gold-400">
                            Open a ticket with this
                        </a>
                    </div>
                </div>

                <div class="mt-6 overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200">
                    <dl class="grid sm:grid-cols-2">
                        @foreach ($details as $key => $label)
                            <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-6 py-4 sm:odd:border-r">
                                <dt class="text-sm text-slate-500">{{ $label }}</dt>
                                <dd data-info="{{ $key }}" class="text-right text-sm font-semibold">…</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
                <p class="mt-4 text-xs text-slate-500">
                    Everything is read inside your browser. Nothing is sent to us unless you copy the report or attach it to a ticket.
                </p>
            </div>
        </div>
    </main>
</x-layouts.app>
