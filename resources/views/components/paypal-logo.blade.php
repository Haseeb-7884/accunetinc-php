{{-- PayPal wordmark in PayPal's colours (used only to show PayPal is accepted). --}}
@props(['light' => false])

<span {{ $attributes->class('inline-flex items-baseline font-extrabold italic tracking-tight') }} aria-label="PayPal"><span aria-hidden="true" style="color: {{ $light ? '#ffffff' : '#003087' }}">Pay</span><span aria-hidden="true" style="color: {{ $light ? '#7fd3ff' : '#009cde' }}">Pal</span></span>
