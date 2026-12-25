@use('App\Support\Content')
@php
    use App\Http\Requests\HelpDeskRequest;

    $ref = session('form_ref');
    $steps = [
        'Submit your ticket' => 'Fill in the form. You get a reference number straight away.',
        'We review it' => 'A technician reads your ticket and replies within one business day, faster for urgent issues.',
        'We fix it' => "Often remotely, with your permission. We keep you updated until it's solved.",
    ];
@endphp

<x-layouts.app
    title="Help Desk – Open a Support Ticket"
    description="Open an IT support ticket with Accunet Inc. Report computer, email, network, website, cloud or Microsoft 365 problems and get a reference number."
>
    <main id="main" class="flex-1 bg-brand-50/60">
        <x-page-hero
            eyebrow="Help desk"
            title="How can we help today?"
            text="Tell us what's going wrong and we'll track it until it's fixed. For the quickest help, add your system details."
            :crumbs="['Home' => '/', 'Help desk' => null]"
        />

        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:px-6 sm:py-20 lg:grid-cols-[1fr_340px] lg:px-8">
            {{-- resources/js/site/help-desk.js sends the form without reloading the page. --}}
            <div id="help-desk">
                <div id="ticket-sent" @class(['scroll-mt-24 rounded-2xl bg-white p-8 text-center shadow-xl shadow-brand-950/10 ring-1 ring-slate-200 sm:p-10', 'hidden' => ! $ref])>
                    <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-green-100 text-2xl text-green-600">✓</div>
                    <h2 class="mt-5 text-xl font-bold">Ticket received</h2>
                    <p class="mt-2 text-sm text-slate-600">Your reference number is</p>
                    <p class="mt-2"><x-copy-ref :value="$ref" class="text-lg" /></p>
                    <a data-track href="/track?ref={{ $ref }}" class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 hover:underline">Track this ticket →</a>
                    <p class="mx-auto mt-4 max-w-md text-sm text-slate-600">
                        Our team has your ticket. Keep the reference number to follow up. We reply within one business day.
                    </p>
                    <a href="/help-desk" data-again class="mt-6 inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-brand-700 hover:underline"><x-icon name="plus" />Open another ticket</a>
                </div>

                <form id="ticket" method="post" action="{{ route('help-desk.store', absolute: false) }}" novalidate @class(['scroll-mt-24 rounded-2xl bg-white p-6 shadow-xl shadow-brand-950/10 ring-1 ring-slate-200 sm:p-10', 'hidden' => $ref])>
                    @csrf
                    <h2 class="text-xl font-bold sm:text-2xl">Open a support ticket</h2>
                    <p class="mt-1 text-sm text-slate-500">Fields marked * are required.</p>

                    <div class="mt-8 grid gap-5 sm:grid-cols-2">
                        <x-form.field name="name" label="Name *">
                            <x-form.input name="name" autocomplete="name" />
                        </x-form.field>
                        <x-form.field name="email" label="Email *">
                            <x-form.input name="email" type="email" autocomplete="email" />
                        </x-form.field>
                        <x-form.field name="company" label="Company">
                            <x-form.input name="company" autocomplete="organization" />
                        </x-form.field>
                        <x-form.field name="category" label="Category">
                            <select id="category" name="category" class="field-input" aria-describedby="category-error">
                                @foreach (HelpDeskRequest::CATEGORIES as $category)
                                    <option @selected($category === old('category'))>{{ $category }}</option>
                                @endforeach
                            </select>
                        </x-form.field>

                        <fieldset class="min-w-0 sm:col-span-2">
                            <legend class="mb-2 text-sm font-medium">Priority</legend>
                            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                                @foreach (HelpDeskRequest::PRIORITIES as $priority => $hint)
                                    <label class="relative cursor-pointer rounded-lg border border-slate-200 p-3 text-left transition not-has-checked:hover:border-brand-600/40 has-checked:border-brand-700 has-checked:bg-brand-50 has-checked:ring-2 has-checked:ring-brand-100 has-focus-visible:ring-4 has-focus-visible:ring-brand-100">
                                        <input type="radio" name="priority" value="{{ $priority }}" class="sr-only" @checked($priority === old('priority', 'Normal'))>
                                        <span class="block text-sm font-bold">{{ $priority }}</span>
                                        <span class="block text-xs text-slate-500">{{ $hint }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <x-form.field name="subject" label="Summary *" class="sm:col-span-2">
                            <x-form.input name="subject" maxlength="120" placeholder="e.g. Outlook won't open after update" />
                        </x-form.field>
                        <x-form.field name="description" label="What's happening? *" class="sm:col-span-2">
                            <textarea id="description" name="description" rows="5" placeholder="What were you doing, what did you expect, and what happened instead? Include any error messages." class="field-input" aria-describedby="description-error">{{ old('description') }}</textarea>
                        </x-form.field>

                        {{-- "Open a ticket with this" on the System Check page ticks this box (?system=1). --}}
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg bg-brand-50 p-4 sm:col-span-2">
                            <input type="checkbox" id="attach-system" class="mt-0.5 h-4 w-4 accent-brand-700" @checked(request()->has('system'))>
                            <span class="text-sm">
                                <span class="font-semibold">Attach my system details</span>
                                <span class="block text-slate-500">Adds your operating system, browser, screen and connection type so we can help faster. No personal files are read.</span>
                            </span>
                        </label>
                        <input type="hidden" name="system_info">
                    </div>

                    <x-form.honeypot />
                    <x-form.alert class="mt-6" />
                    <button type="submit" class="mt-8 inline-flex w-full items-center justify-center gap-1.5 rounded-md bg-brand-700 px-6 py-4 text-sm font-bold uppercase tracking-wider text-white transition hover:bg-brand-800 disabled:opacity-60">
                        <x-icon name="send" />
                        <span data-label>Submit ticket</span>
                    </button>
                </form>

                <div id="ticket-history" class="mt-8 hidden rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500">Tickets opened on this device</h3>
                    <ul class="mt-4 divide-y divide-slate-100"></ul>
                </div>
            </div>

            <aside class="space-y-6">
                <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                    <h2 class="font-bold">What happens next</h2>
                    <ol class="mt-5 space-y-5">
                        @foreach ($steps as $title => $text)
                            <li class="flex gap-4">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-gold-500 text-sm font-extrabold text-brand-900">{{ $loop->iteration }}</span>
                                <span>
                                    <span class="block text-sm font-bold">{{ $title }}</span>
                                    <span class="block text-sm text-slate-600">{{ $text }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="rounded-2xl bg-brand-700 p-6 text-white">
                    <h2 class="font-bold">Need hands-on help now?</h2>
                    <p class="mt-2 text-sm text-white/75">Book a remote session and a technician will connect to your computer securely.</p>
                    <a href="/#support-plans" class="mt-5 block rounded-md bg-gold-500 py-3 text-center text-sm font-bold uppercase tracking-wider text-brand-900 hover:bg-gold-400">Book remote support</a>
                </div>

                <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                    <h2 class="font-bold">Helpful tools</h2>
                    <ul class="mt-4 space-y-3 text-sm">
                        <li><a href="/tools/system-check" class="font-semibold text-brand-700 hover:underline">Run a system check →</a></li>
                        <li><a href="/insights/speed-up-a-slow-computer" class="font-semibold text-brand-700 hover:underline">Fix a slow computer →</a></li>
                        <li><a href="/insights/spot-a-phishing-email" class="font-semibold text-brand-700 hover:underline">Spot a phishing email →</a></li>
                        <li class="pt-2 text-slate-500">Or email us at <a href="mailto:{{ Content::company('email') }}" class="font-semibold text-brand-700">{{ Content::company('email') }}</a></li>
                    </ul>
                </div>
            </aside>
        </div>
    </main>
</x-layouts.app>
