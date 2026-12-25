{{-- Office map. loading="lazy" makes the browser fetch Google Maps only when the visitor
     scrolls near it, so it doesn't slow down the top of the page. --}}
@props(['address'])

<iframe
    title="Map of the Accunet Inc. office"
    src="https://www.google.com/maps?q={{ rawurlencode($address) }}&amp;output=embed"
    class="block h-56 w-full bg-brand-800/40 sm:h-64"
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade"
    allowfullscreen
></iframe>
