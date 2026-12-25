{{-- Like x-dash.field, with a text box of several lines. An array is shown one item per line. --}}
@props(['name', 'label', 'value' => null, 'rows' => 4])

<x-dash.field :name="$name" :label="$label" {{ $attributes->only('class') }}>
    <textarea id="f-{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" {{ $attributes->except('class')->class('dash-input h-auto py-2') }}>{{ is_array($value) ? implode("\n", $value) : $value }}</textarea>
</x-dash.field>
