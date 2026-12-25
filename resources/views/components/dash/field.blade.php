{{-- Label, input and error of a field in a dashboard popup. The slot takes the place of the text box. --}}
@props(['name', 'label', 'value' => null])

<div {{ $attributes->only('class') }}>
    <label class="dash-label" for="f-{{ $name }}">{{ $label }}</label>
    @if ($slot->isEmpty())
        <input id="f-{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}" {{ $attributes->except('class')->class('dash-input') }}>
    @else
        {{ $slot }}
    @endif
    <x-dash.error :name="$name" />
</div>
