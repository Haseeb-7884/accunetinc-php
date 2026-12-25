{{-- Error of one field. Filled in by the server, or by resources/js/site/form.js. --}}
@props(['name'])

<p id="{{ $name }}-error" data-error="{{ $name }}" {{ $attributes->class('mt-1.5 text-xs text-red-600 empty:hidden') }}>{{ $errors->first($name) }}</p>
