@props(['text', 'label' => 'Copy link'])

<button type="button" data-copy="{{ $text }}" {{ $attributes->class('rounded-md border border-slate-200 px-2.5 py-1 text-xs font-bold text-brand-700 transition hover:border-brand-600') }}>{{ $label }}</button>
