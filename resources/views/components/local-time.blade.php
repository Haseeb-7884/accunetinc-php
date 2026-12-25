{{-- A date and time. The server writes it in Pacific Time; resources/js/site/local-time.js
     changes it to the visitor's own time zone. --}}
@props(['at'])

<time datetime="{{ $at->toIso8601String() }}" data-local-time {{ $attributes }}>{{ $at->copy()->setTimezone('America/Los_Angeles')->format('M j, g:i A') }}</time>
