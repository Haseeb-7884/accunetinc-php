{{-- Single-line text box that keeps what was typed when the form comes back with errors. --}}
@props(['name'])

<input id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}" aria-describedby="{{ $name }}-error" {{ $attributes->class('field-input') }}>
