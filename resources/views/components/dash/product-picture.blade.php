{{-- Top of a product card: picture and status. --}}
@props(['product'])

<div class="relative aspect-[16/10] bg-brand-50">
    @if ($product->image_url)
        <img src="{{ $product->image(500) }}" alt="" loading="lazy" class="h-full w-full object-cover">
    @else
        <div class="grid h-full place-items-center text-sm text-slate-400">No image</div>
    @endif
    <span class="absolute top-3 left-3"><x-dash.badge :value="$product->status" /></span>
    {{ $slot }}
</div>
