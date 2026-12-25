{{-- Shared page frame for the public website: head tags, header, footer and chat. --}}
@use('App\Support\Content')
@props(['title' => null, 'description' => null, 'structuredData' => [], 'index' => true, 'solidHeader' => false, 'chat' => true])

@php
    $fullTitle = $title ? "{$title} | ".config('site.name') : Content::company('title');
    $description ??= Content::company('description');
@endphp

<!DOCTYPE html>
<html lang="en" class="h-full antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="application-name" content="{{ config('site.name') }}">
    <meta name="keywords" content="{{ implode(',', config('site.keywords')) }}">
    {{-- Test copies of the site stay out of Google: only the live site may be indexed. --}}
    <meta name="robots" content="{{ $index && app()->isProduction() ? 'index, follow' : 'noindex' }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0033a0">
    <meta name="format-detection" content="telephone=no">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:locale" content="en_US">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ url('/og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Accunet Inc. | Technology built around your business goals">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" href="/icon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-icon.png">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('resources/fonts/plus-jakarta-sans-latin-wght-normal.woff2') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @foreach ($structuredData as $data)
        <script type="application/ld+json">{!! json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endforeach
</head>
<body class="flex min-h-full flex-col">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded focus:bg-white focus:px-4 focus:py-2 focus:text-ink">Skip to content</a>

    <x-site.header :solid="$solidHeader" />

    {{ $slot }}

    <x-site.footer />
    @if ($chat)
        <x-site.chat-launcher />
    @endif

    <x-toasts />
</body>
</html>
