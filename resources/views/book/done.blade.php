{{-- Confirmation of a booking, with the choice to pay now or later. --}}
<x-form.success title="Booking received" wide>
    <p>
        Your booking number is <x-copy-ref :value="$booked->ref" class="mx-1" /> for <b class="text-slate-800">{{ $booked->preferredTime }}</b>.
        We'll email you within one business day to confirm the time.
    </p>
    <div class="mx-auto mt-6 max-w-2xl"><x-pay-choice :item="$booked" /></div>
    <p class="mt-6 text-sm">
        Check your booking any time on <a href="/track?ref={{ $booked->ref }}" class="font-semibold text-brand-700 hover:underline">Track my request</a>.
    </p>
    <x-slot:action>
        <a href="/#remote-support" class="text-sm font-semibold text-brand-700 hover:underline">Back to remote support</a>
    </x-slot:action>
</x-form.success>
