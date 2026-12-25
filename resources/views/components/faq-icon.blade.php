{{-- One small icon per FAQ topic. --}}
@props(['topic'])

@php
    $paths = [
        'general' => '<circle cx="12" cy="12" r="9" /><path d="M12 16v-4M12 8h.01" />',
        'services' => '<rect x="3" y="4" width="18" height="12" rx="2" /><path d="M8 20h8M12 16v4" />',
        'remote-support' => '<path d="M14.7 6.3a4 4 0 0 0 5 5L22 14l-8 8-3-3 8-8" /><path d="M9.3 17.7a4 4 0 0 1-5-5L2 10l8-8 3 3-8 8" />',
        'deals' => '<path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.8h7.7a2 2 0 0 0 2-1.6L21 8H6" /><circle cx="10" cy="20.5" r="1" /><circle cx="17" cy="20.5" r="1" />',
        'vendors' => '<path d="M3 21h18M5 21V8l7-5 7 5v13" /><path d="M9 21v-6h6v6" />',
    ];
@endphp

<svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths[$topic] ?? $paths['general'] !!}</svg>
