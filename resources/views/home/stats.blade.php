@use('App\Support\Content')
@php
    $stats = [
        ['value' => Content::company('founded'), 'label' => 'Founded in California'],
        ['value' => '100%', 'label' => 'Project success rate'],
        ['value' => '1 day', 'label' => 'Typical reply time'],
        ['value' => 'US', 'label' => 'Full-time in-house team'],
    ];
@endphp

<section class="relative z-10 -mt-12 px-5 sm:-mt-16 sm:px-6 lg:px-8">
    <div data-reveal class="mx-auto grid max-w-6xl grid-cols-2 gap-px overflow-hidden rounded-2xl border border-slate-200 bg-slate-200 shadow-xl shadow-brand-950/10 lg:grid-cols-4">
        @foreach ($stats as $s)
            <div class="bg-white px-4 py-6 text-center sm:px-6 sm:py-8">
                <p class="text-2xl font-extrabold text-brand-700 sm:text-4xl">{{ $s['value'] }}</p>
                <p class="mt-1 text-xs text-slate-500 sm:text-sm">{{ $s['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>
