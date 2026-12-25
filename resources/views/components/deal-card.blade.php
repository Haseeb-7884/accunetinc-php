@props(['product'])

@php
    $company = $product->vendor?->company ?? 'Accunet';
@endphp

<article
    data-category="{{ $product->category }}" data-search="{{ Str::lower("{$product->title} {$product->description} {$company}") }}"
    class="group flex flex-col overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-700/10"
>
    <div class="relative aspect-[16/10] bg-gradient-to-br from-brand-700 to-sky-500">
        @if ($product->image_url)
            <img src="{{ $product->image() }}" alt="{{ $product->title }}" loading="lazy" class="h-full w-full object-cover">
        @endif
        @if ($product->featured)
            <span class="absolute top-3 left-3 rounded-full bg-gold-500 px-2.5 py-1 text-[11px] font-bold text-brand-900">★ Staff pick</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-6">
        <p class="text-xs font-semibold text-brand-600">{{ implode(' · ', array_filter([$company, $product->category])) }}</p>
        <h2 class="mt-1.5 text-lg font-bold leading-snug">{{ $product->title }}</h2>
        @if ($product->description)
            <p class="mt-2 line-clamp-3 flex-1 text-sm text-slate-600">{{ $product->description }}</p>
        @endif
        @if ($product->options)
            <div class="mt-3 space-y-1.5">
                @foreach (array_slice($product->options, 0, 2) as $option)
                    <div class="flex flex-wrap items-center gap-1.5 text-xs">
                        <span class="font-semibold text-slate-500">{{ $option['name'] }}:</span>
                        @foreach (array_slice($option['values'], 0, 6) as $value)
                            @if ($option['type'] === 'color')
                                <span title="{{ $value }}" class="h-4 w-4 rounded-full ring-1 ring-black/10" style="background: {{ $value }}"></span>
                            @else
                                <span class="rounded bg-slate-100 px-1.5 py-0.5 font-medium text-slate-600">{{ $value }}</span>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </div>
        @endif
        <div class="mt-5 flex items-center justify-between gap-3">
            <span class="text-xl font-extrabold">{{ $product->priceLabel() }}</span>
            <a href="{{ route('deals.go', $product->code, absolute: false) }}" rel="sponsored nofollow noopener" target="_blank" class="rounded-md bg-gold-500 px-4 py-2.5 text-sm font-bold text-brand-900 transition hover:bg-gold-400">View deal →</a>
        </div>
    </div>
</article>
