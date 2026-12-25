{{-- Icons of the dashboard menu and number cards. --}}
@props(['name', 'size' => 18])

@php
    $paths = [
        'home' => 'M3 11l9-7 9 7v9a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1z',
        'inbox' => 'M4 13h4l2 3h4l2-3h4M5 5h14l1 8v6H4v-6z',
        'vendors' => 'M3 21V9l9-6 9 6v12M9 21v-6h6v6',
        'products' => 'M21 8l-9-5-9 5 9 5 9-5zM3 8v8l9 5 9-5V8M12 13v8',
        'sales' => 'M4 19V5M4 19h16M8 15l4-4 3 3 5-6',
        'profile' => 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0',
        'site' => 'M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 01-1 1H5a1 1 0 01-1-1V7a1 1 0 011-1h5',
        'percent' => 'M19 5L5 19M7 9a2 2 0 100-4 2 2 0 000 4zM17 19a2 2 0 100-4 2 2 0 000 4z',
        'server' => 'M4 4h16v6H4zM4 14h16v6H4zM8 7h.01M8 17h.01',
        'grid' => 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z',
        'bell' => 'M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 01-3.4 0',
        'lock' => 'M6 11h12a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6a2 2 0 012-2zM8 11V7a4 4 0 018 0v4',
        'logout' => 'M15 4h4a1 1 0 011 1v14a1 1 0 01-1 1h-4M10 17l5-5-5-5M15 12H3',
        'ticket' => 'M4 5h16v10H8l-4 4V5zM8 9h8M8 12h5',
        'mail' => 'M4 6h16v12H4zM4 7l8 6 8-6',
        'cart' => 'M3 4h2l2.5 11h11L21 7H6.2M10 20h.01M18 20h.01',
        'review' => 'M9 12l2 2 4-4M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z',
        'click' => 'M9 9l11 4-5 2-2 5zM4 4l2.5 2.5M4 12h3M12 4v3',
        'money' => 'M12 3v18M17 7H9.5a3 3 0 000 6h5a3 3 0 010 6H6',
        'chart' => 'M4 19V5M4 19h16M8 15l4-4 3 3 5-6',
        'help' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM9.5 9.5a2.5 2.5 0 114 2c-.9.6-1.5 1-1.5 2M12 17h.01',
        'article' => 'M6 3h9l4 4v14H6zM9 9h4M9 13h7M9 17h7',
        'box' => 'M21 8l-9-5-9 5 9 5 9-5zM3 8v8l9 5 9-5V8',
    ];
@endphp

<svg {{ $attributes }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $paths[$name] }}" /></svg>
