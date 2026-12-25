<x-layouts.app title="Page not found" :index="false" solid-header>
    <main id="main" class="mx-auto flex min-h-[75vh] max-w-lg flex-col items-center justify-center px-5 pt-28 pb-16 text-center">
        <p class="text-6xl font-extrabold tracking-tight text-brand-700">404</p>
        <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">We couldn't find that page</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">The link may be old or mistyped. These are good places to start:</p>
        <div class="mt-6 flex flex-wrap justify-center gap-2">
            <a href="/" class="inline-flex h-10 items-center gap-1.5 rounded-lg bg-brand-700 px-4 text-sm font-bold text-white hover:bg-brand-800"><x-icon name="back" />Home</a>
            <a href="/help-desk" class="inline-flex h-10 items-center rounded-lg px-4 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Help desk</a>
            <a href="/book" class="inline-flex h-10 items-center rounded-lg px-4 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Book support</a>
            <a href="/deals" class="inline-flex h-10 items-center rounded-lg px-4 text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50">Deals</a>
        </div>
    </main>
</x-layouts.app>
