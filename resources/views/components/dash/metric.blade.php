@props(['label', 'value', 'hint' => null])

<div class="rounded-xl bg-slate-50 p-4 ring-1 ring-slate-100">
    <p class="text-xs font-semibold tracking-wider text-slate-500 uppercase">{{ $label }}</p>
    <p class="mt-1 text-xl font-extrabold text-ink">{{ $value }}</p>
    @if ($hint)
        <p class="text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>
