{{-- "We accept PayPal and cards" line for pages that sell or quote a service. --}}
@props(['light' => false, 'text' => 'Pay securely with PayPal or any major card'])

<p {{ $attributes->class(['flex flex-wrap items-center gap-x-2 gap-y-1 text-xs', $light ? 'text-white/70' : 'text-slate-500']) }}>
    <span class="inline-flex items-center rounded-md px-2 py-0.5 {{ $light ? 'bg-white' : 'bg-white ring-1 ring-slate-200' }}">
        <x-paypal-logo class="text-sm" />
    </span>
    <span>{{ $text }}</span>
</p>
