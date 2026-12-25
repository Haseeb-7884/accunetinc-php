<section class="px-5 pt-14 sm:px-6 lg:px-8" aria-label="Platforms we work with">
    <p class="text-center text-xs font-bold uppercase tracking-[0.2em] text-slate-400">Platforms we work with</p>
    <ul data-reveal class="mx-auto mt-6 flex max-w-5xl flex-wrap items-center justify-center gap-x-8 gap-y-3 sm:gap-x-12">
        @foreach (['Google Workspace', 'Microsoft 365', 'AWS', 'Google Cloud', 'Microsoft Azure', 'React', 'Next.js', 'Node.js'] as $p)
            <li class="text-base font-bold text-slate-400 sm:text-lg">{{ $p }}</li>
        @endforeach
    </ul>
</section>
