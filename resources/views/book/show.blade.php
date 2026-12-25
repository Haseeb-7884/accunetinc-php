<x-layouts.app
    title="Book Remote IT Support"
    description="Book a remote IT support session or monthly care plan with Accunet Inc. Pick a plan, tell us what needs fixing and we confirm the time."
>
    <main id="main" class="flex-1 bg-brand-50/60">
        <x-page-hero
            eyebrow="Remote IT support"
            title="Book a support session"
            text="Pick a plan and tell us what's wrong. We confirm a time with you before anything is charged."
            :crumbs="['Home' => '/', 'Remote support' => '/#remote-support', 'Book' => null]"
        />
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-6 sm:py-20 lg:px-8">
            {{-- After booking, resources/js/site/booking.js puts the confirmation in here. --}}
            <div id="booking" class="scroll-mt-24">
                @if ($booked)
                    @include('book.done')
                @else
                    @include('book.form')
                @endif
            </div>
        </div>
    </main>
</x-layouts.app>
