@php
    $steps = [
        ['n' => '01', 'title' => 'Discover', 'text' => 'We learn the long-term goals of your organization first. No packages, no guesswork.'],
        ['n' => '02', 'title' => 'Plan', 'text' => 'We design a custom solution around those goals, with a clear scope, timeline and budget.'],
        ['n' => '03', 'title' => 'Build', 'text' => 'Our full-time US team develops and migrates, keeping you informed at every step.'],
        ['n' => '04', 'title' => 'Support', 'text' => 'After launch we stay with you to maintain, optimize and grow what we built together.'],
    ];
@endphp

<section id="process" class="relative bg-brand-800 text-white">
    <x-chevron class="rotate-180 text-white" />
    <div class="mx-auto max-w-7xl px-5 py-20 sm:px-6 sm:py-24 lg:px-8">
        <x-section-heading eyebrow="How we work" title="From your goals to a finished solution" light />
        <ol class="relative mt-12 grid gap-5 sm:mt-16 sm:grid-cols-2 lg:grid-cols-4 lg:gap-6">
            <span class="absolute top-8 right-[12%] left-[12%] hidden h-px bg-white/15 lg:block" aria-hidden="true"></span>
            @foreach ($steps as $i => $s)
                <li data-reveal style="--d: {{ $i * 120 }}ms" class="group relative rounded-2xl border border-white/10 bg-brand-900/60 p-6 transition-colors duration-300 hover:border-gold-500/40 sm:p-7">
                    <span class="grid h-16 w-16 place-items-center rounded-full border-2 border-gold-500 bg-brand-800 transition duration-300 group-hover:bg-gold-500 group-hover:text-brand-900 text-xl font-extrabold text-gold-500">{{ $s['n'] }}</span>
                    <h3 class="mt-5 text-lg font-bold">{{ $s['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/70">{{ $s['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
    <x-chevron class="text-brand-800 bg-white" />
</section>
