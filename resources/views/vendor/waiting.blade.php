{{-- Shown instead of the vendor pages until the account is approved. --}}
@php
    [$title, $text] = match ($vendor?->status) {
        null => ['No vendor profile on this account', "This login isn't linked to a vendor yet. Apply on the Partners page or contact us."],
        'pending' => ['Your application is under review', "We review new partners within two business days. You'll get an email when you're approved."],
        'suspended' => ['Your vendor account is paused', 'Your products are hidden for now. Please contact us to reactivate it.'],
        default => ["Your application wasn't approved", "Thanks for your interest. Contact us if you'd like to discuss it."],
    };
@endphp

<x-dashboard-layout>
    <div class="mx-auto max-w-xl rounded-2xl bg-white p-8 text-center ring-1 ring-slate-200">
        <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-gold-500/20 text-2xl" aria-hidden="true">⏳</div>
        <h1 class="mt-5 text-xl font-bold">{{ $title }}</h1>
        <p class="mt-2 text-sm text-slate-600">{{ $text }}</p>
        <div class="mt-6 flex justify-center gap-3">
            @if (! $vendor)
                <a href="/partners" class="inline-flex items-center gap-1.5 rounded-md bg-brand-700 px-4 py-2 text-sm font-bold text-white"><x-icon name="send" />Apply as a vendor</a>
            @endif
            <a href="/#contact" class="inline-flex items-center gap-1.5 rounded-md border border-slate-200 px-4 py-2 text-sm font-bold"><x-icon name="mail" />Contact us</a>
        </div>
    </div>
</x-dashboard-layout>
