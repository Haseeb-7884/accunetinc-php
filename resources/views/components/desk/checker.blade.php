{{-- The form of a free checker. The report below it is drawn by resources/js/desk/checker.js. --}}
@props(['name', 'checker'])

<form id="checker-form" method="post" action="{{ route("check.{$name}", absolute: false) }}" class="flex flex-col gap-2 sm:flex-row">
    @csrf
    <label for="checker-address" class="sr-only">{{ $checker['label'] }}</label>
    <input
        id="checker-address"
        name="address"
        inputmode="{{ $name === 'email' ? 'email' : 'url' }}"
        autocomplete="{{ $name === 'website' ? 'url' : 'on' }}"
        autocapitalize="none"
        autocorrect="off"
        spellcheck="false"
        placeholder="{{ $checker['placeholder'] }}"
        maxlength="300"
        required
        class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-4 py-3 text-base outline-none transition focus:border-brand-600 focus:ring-4 focus:ring-brand-100 sm:text-sm"
    >
    <button type="submit" disabled @class(['group inline-flex items-center justify-center gap-2 rounded-lg bg-brand-700 px-6 py-3 text-sm font-bold text-white transition hover:bg-brand-800 disabled:opacity-60', 'min-h-12' => $name !== 'website'])>
        <span class="hidden h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white group-aria-busy:block" aria-hidden="true"></span>
        <x-icon name="search" class="group-aria-busy:hidden" />
        <span data-label>{{ $checker['button'] }}</span>
    </button>
</form>
<p class="mt-2 text-xs text-slate-500">{{ $checker['note'] }}</p>
<p id="checker-error" role="alert" class="mt-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 empty:hidden"></p>
<div id="checker-loading" class="mt-6 hidden space-y-3" aria-hidden="true">
    @for ($i = 0; $i < 3; $i++)
        <div class="h-14 animate-pulse rounded-xl bg-slate-100"></div>
    @endfor
</div>
<div id="checker-report" class="transition-opacity" aria-live="polite"></div>
