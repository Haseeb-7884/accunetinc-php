{{-- Error of one field, filled in by resources/js/dashboard/forms.js. --}}
@props(['name'])

<p data-error="{{ $name }}" class="mt-1 text-xs text-red-600 empty:hidden">{{ $errors->first($name) }}</p>
