{{-- Checkbox with an explanation, in the side column of a popup. --}}
@props(['name', 'checked', 'label', 'text'])

<label class="flex cursor-pointer items-start gap-3 rounded-lg bg-white p-3 ring-1 ring-slate-200">
    <input type="checkbox" name="{{ $name }}" value="1" @checked($checked) class="mt-0.5 h-4 w-4 accent-brand-700">
    <span class="text-sm">
        <span class="block font-semibold">{{ $label }}</span>
        <span class="text-xs text-slate-500">{{ $text }}</span>
    </span>
</label>
