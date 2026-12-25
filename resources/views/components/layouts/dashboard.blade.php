<!DOCTYPE html>
<html lang="en" class="h-full antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? "{$title} · {$area->name()} | Accunet" : $area->name() }}</title>
    <meta name="robots" content="noindex">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0033a0">
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" href="/icon.svg" type="image/svg+xml">
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('resources/fonts/plus-jakarta-sans-latin-wght-normal.woff2') }}">
    @vite(['resources/css/app.css', 'resources/js/dashboard.js'])
</head>
<body class="flex min-h-full flex-col">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:rounded focus:bg-white focus:px-4 focus:py-2 focus:text-ink">Skip to content</a>

    {{-- resources/js/dashboard.js replaces this part after a change, so the page never reloads. --}}
    <div id="dashboard" class="flex min-h-screen flex-1 bg-[#f4f6fb]">
        <aside class="sticky top-0 hidden h-dvh w-64 shrink-0 lg:block"><x-dash.sidebar :area="$area" /></aside>

        {{-- Menu on phones --}}
        <div id="drawer" data-modal hidden class="fixed inset-x-0 top-0 z-50 h-dvh lg:hidden">
            <button type="button" data-close tabindex="-1" aria-hidden="true" class="absolute inset-0 bg-brand-950/60"></button>
            <aside class="relative h-full w-60 max-w-[80%] shadow-2xl">
                <button type="button" data-close aria-label="Close menu" class="absolute top-3.5 right-3 z-10 grid h-9 w-9 place-items-center rounded-lg text-white/70 hover:bg-white/10 hover:text-white"><x-icon name="x" size="20" /></button>
                <x-dash.sidebar :area="$area" />
            </aside>
        </div>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white">
                <div class="flex h-16 w-full items-center gap-3 px-4 sm:px-6 lg:px-8">
                    <button type="button" data-open="drawer" aria-label="Open menu" class="-ml-1 grid h-10 w-10 place-items-center rounded-lg text-brand-800 hover:bg-slate-100 lg:hidden">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
                    </button>
                    <nav aria-label="Breadcrumb" class="min-w-0 flex-1 text-sm">
                        <span class="text-slate-400">{{ $area->name() }}</span>@if ($label = $area->currentLabel())<span class="mx-2 text-slate-300">/</span><span class="font-semibold text-ink">{{ $label }}</span>@endif

                    </nav>
                    <x-dash.header-actions :area="$area" :notices="$notices" />
                </div>
            </header>
            <main id="main" class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">{{ $slot }}</main>
        </div>

        <x-dash.modal id="change-password" title="Change password" text="Use at least 8 characters." width="max-w-md">
            <form id="password-form" method="post" action="{{ route('password.change') }}" data-ajax data-failed="Couldn't change password" class="space-y-3">
                @csrf
                @method('put')
                @foreach (['current' => 'Current password', 'password' => 'New password', 'confirm' => 'Confirm new password'] as $name => $label)
                    <label class="block text-sm font-medium">
                        {{ $label }}
                        <input name="{{ $name }}" type="password" autocomplete="{{ $name === 'current' ? 'current' : 'new' }}-password" required class="mt-1 w-full rounded-lg border border-slate-200 px-3.5 py-2.5 text-base outline-none focus:border-brand-600 focus:ring-4 focus:ring-brand-100 sm:text-sm">
                        <x-dash.error :name="$name" />
                    </label>
                @endforeach
            </form>
            <x-slot:footer>
                <button type="submit" form="password-form" class="btn-primary"><x-icon name="check" />Update password</button>
            </x-slot:footer>
        </x-dash.modal>
    </div>

    <x-toasts />
</body>
</html>
