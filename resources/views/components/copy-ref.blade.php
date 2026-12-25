{{-- A request number with a copy button (resources/js/site/copy-ref.js). --}}
@props(['value' => ''])

<span data-copy-ref {{ $attributes->class('inline-flex items-center gap-1 rounded-lg bg-brand-50 py-1 pr-1 pl-2.5 align-middle ring-1 ring-brand-100') }}>
    <span data-value class="font-mono font-bold text-brand-700">{{ $value }}</span>
    <button type="button" class="group inline-flex h-7 items-center gap-1 rounded-md bg-white px-2 text-xs font-bold text-brand-700 ring-1 ring-brand-100 transition hover:bg-brand-700 hover:text-white data-copied:bg-green-600 data-copied:text-white data-copied:ring-0">
        <x-icon name="copy" size="14" class="group-data-copied:hidden" />
        <x-icon name="check" size="14" class="hidden group-data-copied:block" />
        <span data-label>Copy</span>
    </button>
</span>
