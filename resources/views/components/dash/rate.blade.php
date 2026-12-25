{{-- Commission box with a Save button that appears after a change. --}}
@props(['action', 'value', 'label', 'placeholder' => ''])

<form method="post" action="{{ $action }}" data-ajax data-needs-change data-failed="Couldn't save the rate" class="flex items-center gap-1.5">
    @csrf
    @method('patch')
    <div class="relative">
        <input name="commission_rate" inputmode="decimal" value="{{ $value === null ? '' : (float) $value }}" placeholder="{{ $placeholder }}" aria-label="{{ $label }}" autocomplete="off" class="h-9 w-20 rounded-lg border border-slate-200 pr-6 pl-2.5 text-sm font-semibold outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-100">
        <span class="pointer-events-none absolute top-1/2 right-2 -translate-y-1/2 text-xs text-slate-400">%</span>
    </div>
    <button type="submit" disabled class="btn h-9 rounded-lg bg-brand-700 px-3 text-xs font-bold text-white hover:bg-brand-800 disabled:hidden"><x-icon name="check" />Save</button>
</form>
