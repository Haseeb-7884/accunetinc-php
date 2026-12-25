{{-- The parts of the product form that both dashboards share: pictures, details and, in the
     right-hand box, the slot above the product options. --}}
@use('App\Models\{Product, Vendor}')
@use('App\Services\Cloudinary')
@props(['product', 'linkLabel' => 'Product page link *', 'linkHint' => 'https://yourstore.com/product'])

@php
    $pictures = array_pad([
        $product->image_url ? ['url' => $product->image_url, 'id' => $product->image_public_id] : null,
        ...($product->gallery ?? []),
    ], 3, null);
@endphp

<div data-pictures data-sign="{{ route('uploads') }}">
    <div class="mb-1 flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-600">Images *</span>
        <label class="inline-flex cursor-pointer items-center gap-1 text-xs font-semibold text-brand-700 hover:underline">
            <x-icon name="upload" size="13" />
            <span data-label>Upload several</span>
            <input type="file" accept="image/*" multiple class="sr-only">
        </label>
    </div>
    @foreach ($pictures as $index => $picture)
        @if ($index === 1)
            <div class="mt-2 grid grid-cols-2 gap-2 max-lg:[&>*]:aspect-[16/9]">
        @endif
        <div data-slot class="group relative overflow-hidden rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 transition hover:border-brand-600 {{ $index ? 'aspect-square w-full' : 'aspect-[16/9] w-full lg:aspect-[4/3]' }}" @if ($picture) data-filled @endif>
            <input type="hidden" name="pictures[{{ $index }}][url]" value="{{ $picture['url'] ?? '' }}">
            <input type="hidden" name="pictures[{{ $index }}][id]" value="{{ $picture['id'] ?? '' }}">
            <img alt="" @if ($picture) src="{{ Cloudinary::resized($picture['url'], 600) }}" @endif class="absolute inset-0 hidden h-full w-full object-contain p-1.5 group-data-filled:block">
            <button type="button" data-remove aria-label="Remove image" class="absolute top-1.5 right-1.5 hidden h-7 w-7 place-items-center rounded-md bg-white/95 text-red-600 shadow ring-1 ring-slate-200 group-data-filled:grid hover:bg-red-50"><x-icon name="trash" size="14" /></button>
            <label class="flex h-full cursor-pointer flex-col items-center justify-center gap-1 p-2 text-center text-slate-500 group-data-filled:hidden hover:text-brand-700">
                <x-icon name="upload" :size="$index ? 18 : 24" />
                <span data-label class="font-semibold {{ $index ? 'text-[11px]' : 'text-sm' }}">{{ $index ? "Extra {$index}" : 'Main image' }}</span>
                @if (! $index)
                    <span class="text-xs text-slate-400">Shown on the Deals page</span>
                @endif
                <input type="file" accept="image/*" class="sr-only">
            </label>
            <span data-bar class="absolute bottom-0 left-0 h-1 w-0 bg-brand-600 transition-all"></span>
        </div>
        @if ($index === 0)
            <x-dash.error name="pictures.0" />
        @elseif ($index === 2)
            </div>
        @endif
    @endforeach
</div>

<div class="grid content-start gap-4 sm:grid-cols-2">
    <x-dash.field name="title" label="Product name *" :value="$product->title" placeholder="Logitech MX Keys wireless keyboard" class="sm:col-span-2" />
    <x-dash.field name="destination_url" :label="$linkLabel" :value="$product->destination_url" :placeholder="$linkHint" class="sm:col-span-2" />
    <x-dash.field name="price" label="Price">
        <div class="flex gap-2">
            <input id="f-price" name="price" inputmode="decimal" value="{{ $product->price }}" placeholder="99.00" class="dash-input">
            <select name="currency" aria-label="Currency" class="dash-input w-24">
                @foreach (Product::CURRENCIES as $currency)
                    <option @selected($currency === $product->currency)>{{ $currency }}</option>
                @endforeach
            </select>
        </div>
    </x-dash.field>
    <x-dash.field name="category" label="Category">
        <select id="f-category" name="category" class="dash-input">
            <option value="">Choose…</option>
            @foreach (Vendor::CATEGORIES as $category)
                <option @selected($category === $product->category)>{{ $category }}</option>
            @endforeach
        </select>
    </x-dash.field>
    <x-dash.field name="description" label="Short description" class="sm:col-span-2">
        <textarea id="f-description" name="description" rows="4" placeholder="What it does and who it's for." class="dash-input h-auto py-2">{{ $product->description }}</textarea>
    </x-dash.field>
</div>

<div class="space-y-3 rounded-xl bg-slate-50 p-4 ring-1 ring-slate-100">
    {{ $slot }}
    {{-- Choices such as colour and size. resources/js/dashboard/options.js builds the list. --}}
    <div data-options="{{ json_encode($product->options ?? []) }}">
        <div class="mb-1.5 flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-600">Product options</span>
            <span class="text-[11px] text-slate-400">Colour, size, variants…</span>
        </div>
        <div class="flex flex-wrap gap-1.5">
            @foreach (['Color' => 'color', 'Size' => 'text', 'Variant' => 'text', 'Storage' => 'text'] as $name => $type)
                <button type="button" data-add="{{ $name }}" data-type="{{ $type }}" class="inline-flex h-7 items-center gap-1 rounded-full border border-dashed border-slate-300 px-2.5 text-xs font-semibold text-slate-600 hover:border-brand-600 hover:text-brand-700"><x-icon name="plus" size="12" />{{ $name }}</button>
            @endforeach
            <input data-custom maxlength="30" placeholder="Other heading + Enter" aria-label="Other heading" class="h-7 w-36 rounded-full border border-slate-200 bg-white px-2.5 text-xs outline-none focus:border-brand-600">
        </div>
        <x-dash.error name="options" />
        <div data-list class="mt-2.5 max-h-56 space-y-2 overflow-y-auto p-px pr-0.5 empty:hidden"></div>

        <template data-option>
            <div class="rounded-lg bg-white p-2.5 ring-1 ring-slate-200">
                <div class="mb-2 flex items-center gap-2">
                    <p data-name class="flex-1 truncate text-sm font-semibold"></p>
                    <select data-kind aria-label="Kind of values" class="h-7 rounded-md border border-slate-200 bg-white px-1.5 text-xs">
                        <option value="text">Text values</option>
                        <option value="color">Colour swatches</option>
                    </select>
                    <button type="button" data-delete aria-label="Remove this option" class="grid h-7 w-7 place-items-center rounded-md text-red-500 hover:bg-red-50"><x-icon name="trash" size="14" /></button>
                </div>
                <div data-values class="mb-2 flex flex-wrap gap-1.5 empty:hidden"></div>
                <div class="flex items-center gap-1.5">
                    <input data-text placeholder="Type a value, Enter to add" aria-label="New value" class="h-8 min-w-0 flex-1 rounded-md border border-slate-200 bg-white px-2.5 text-xs outline-none focus:border-brand-600">
                    <input data-color type="color" value="#0033a0" aria-label="Pick a colour" class="h-8 w-10 cursor-pointer rounded-md border border-slate-200 bg-white p-0.5">
                    <button type="button" data-more class="inline-flex h-8 items-center gap-1 rounded-md bg-brand-700 px-2.5 text-xs font-bold text-white hover:bg-brand-800"><x-icon name="plus" size="13" />Add</button>
                </div>
            </div>
        </template>
        <template data-value>
            <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 py-0.5 pr-1 pl-1.5 text-xs font-medium">
                <span data-swatch class="h-3.5 w-3.5 rounded-full ring-1 ring-black/10"></span>
                <span data-text></span>
                <button type="button" aria-label="Remove this value" class="grid h-4 w-4 place-items-center rounded-full text-slate-400 hover:bg-slate-200 hover:text-red-600"><x-icon name="x" size="10" /></button>
            </span>
        </template>
    </div>
</div>
