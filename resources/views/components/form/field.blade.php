{{-- A form field: label, the input (slot) and its error. The input needs the same id and
     aria-describedby="{name}-error". --}}
@props(['name', 'label', 'id' => $name])

<div {{ $attributes }}>
    <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium">{{ $label }}</label>
    {{ $slot }}
    <x-form.error :name="$name" />
</div>
