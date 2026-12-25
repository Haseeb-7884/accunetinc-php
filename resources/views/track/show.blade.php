<x-layouts.app
    title="Track My Request"
    description="Check the status of your Accunet Inc. booking, support ticket or request with your reference number."
    :index="false"
>
    <main id="main" class="flex-1 bg-brand-50/60">
        <x-page-hero
            eyebrow="Track my request"
            title="Where is my request?"
            text="See the status of your booking, ticket or request, and every update from our team."
            :crumbs="['Home' => '/', 'Track my request' => null]"
        />
        <div class="mx-auto max-w-7xl px-5 py-10 sm:px-6 sm:py-14 lg:px-8">
            {{-- resources/js/site/track.js looks requests up without reloading the page. --}}
            <div id="track" class="mx-auto max-w-4xl space-y-6">
                <form method="get" action="{{ route('track', absolute: false) }}" data-lookup="{{ route('track.lookup', absolute: false) }}" class="rounded-2xl bg-white p-5 shadow-xl shadow-brand-950/5 ring-1 ring-slate-200 sm:p-6">
                    <div class="grid gap-3 sm:grid-cols-[1fr_auto] sm:items-end">
                        <div>
                            <label for="ref" class="mb-1.5 block text-sm font-medium">Booking Number</label>
                            <input id="ref" name="ref" value="{{ $ref }}" placeholder="e.g. BKG-261218-AB12C" autocapitalize="characters" autocomplete="off" spellcheck="false" required class="field-input font-mono uppercase placeholder:normal-case">
                        </div>
                        <button type="submit" class="group inline-flex h-[46px] items-center justify-center gap-2 rounded-lg bg-brand-700 px-6 text-sm font-bold text-white transition hover:bg-brand-800 disabled:opacity-60">
                            <span class="hidden h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white group-data-busy:block" aria-hidden="true"></span>
                            <x-icon name="search" class="group-data-busy:hidden" />
                            <span data-label>Track</span>
                        </button>
                    </div>
                    <p data-lookup-error role="alert" class="mt-4 rounded-lg bg-red-50 px-3 py-2.5 text-sm text-red-700 empty:hidden">{{ $error }}</p>
                    <p data-hint @class(['mt-4 text-xs text-slate-500', 'hidden' => $item || $error])>
                        Your booking number is on your confirmation screen and in our email. Ticket and request numbers work too. Lost it?
                        <a href="/#contact" class="font-semibold text-brand-700 hover:underline">Contact us</a>.
                    </p>
                </form>

                <div id="track-result" class="min-w-0 scroll-mt-24">
                    @if ($item)
                        @include('track.result')
                    @endif
                </div>
            </div>
        </div>
    </main>
</x-layouts.app>
