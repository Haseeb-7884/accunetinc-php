<x-dashboard-layout title="Products">
    <div class="space-y-6">
        <x-dash.page-title title="Products" text="Approve vendor products, or add your own, before they go live on the Deals page."><x-dash.add>Add product</x-dash.add></x-dash.page-title>
        <x-dash.tabs param="status" :items="$tabs" :active="$status" :counts="$counts" />

        @if ($products->isNotEmpty())
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($products as $product)
                    @php $change = route('admin.products.review', $product); @endphp
                    <x-dash.panel class="flex flex-col overflow-hidden">
                        <x-dash.product-picture :product="$product">
                            @if ($product->featured)
                                <span class="absolute top-3 right-3 rounded-full bg-gold-500 px-2 py-0.5 text-[11px] font-bold text-brand-900">★ Featured</span>
                            @endif
                        </x-dash.product-picture>
                        <div class="flex flex-1 flex-col p-5">
                            <p class="text-xs font-semibold text-brand-600">{{ $product->vendor?->company ?? 'Accunet · own product' }}</p>
                            <h3 class="mt-1 font-bold">{{ $product->title }}</h3>
                            <p class="mt-1 line-clamp-2 text-sm text-slate-500">{{ $product->description }}</p>
                            <div class="mt-4 grid grid-cols-3 gap-2 rounded-lg bg-slate-50 p-3 text-center text-xs">
                                <div><p class="font-bold text-ink">{{ $product->priceLabel() ?: 'None' }}</p><p class="text-slate-500">Price</p></div>
                                <div><p class="font-bold text-ink">{{ (float) ($product->commission_rate ?? $product->vendor?->commission_rate) }}%</p><p class="text-slate-500">Commission</p></div>
                                <div><p class="font-bold text-ink">{{ $product->clicks_count }}</p><p class="text-slate-500">Clicks</p></div>
                            </div>
                            <a href="{{ $product->destination_url }}" target="_blank" rel="noopener noreferrer" class="mt-3 truncate text-xs text-brand-700 hover:underline">{{ $product->destination_url }}</a>
                            <div class="mt-auto flex flex-wrap gap-2 pt-5">
                                @if ($product->status !== 'active')
                                    <x-dash.action :action="$change" method="patch" :values="['status' => 'active']" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-green-700"><x-icon name="approve" />Approve</x-dash.action>
                                @else
                                    <x-dash.action :action="$change" method="patch" :values="['featured' => $product->featured ? 0 : 1]" class="rounded-md border border-slate-200 px-3 py-1.5 text-xs font-bold text-ink hover:border-gold-500"><x-icon name="star" />{{ $product->featured ? 'Unfeature' : 'Feature' }}</x-dash.action>
                                    <x-dash.action :action="$change" method="patch" :values="['status' => 'archived']" class="rounded-md border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-600 hover:bg-slate-50"><x-icon name="archive" />Hide</x-dash.action>
                                @endif
                                @if ($product->status === 'pending')
                                    <x-dash.action :action="$change" method="patch" :values="['status' => 'rejected']" class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-bold text-red-600 hover:bg-red-50"><x-icon name="ban" />Reject</x-dash.action>
                                @endif
                            </div>
                            <div class="mt-4 border-t border-slate-100 pt-4">
                                <x-dash.row-actions :item="$product" :delete="route('admin.products.destroy', $product)" :title="'“'.$product->title.'”'" text="The product, its link and its clicks are removed for good. Reported sales stay." />
                            </div>
                        </div>
                    </x-dash.panel>
                @endforeach
            </div>
        @else
            <x-dash.panel><x-dash.empty title="No products here" text="Products vendors add, and your own products, appear here." /></x-dash.panel>
        @endif
    </div>

    @if ($editing)
        <x-dash.modal :title="$editing->exists ? 'Edit product' : 'Add a product'" :text="$editing->exists ? 'Product of '.($editing->vendor?->company ?? 'Accunet').'. Changes show on the website right away.' : 'List a product for a vendor, or as Accunet\'s own product with no vendor.'" :close="route('admin.products')" width="max-w-6xl">
            <form id="product-form" method="post" action="{{ $editing->exists ? route('admin.products.update', $editing) : route('admin.products.store') }}" data-ajax data-failed="Couldn't save product" novalidate class="group/product grid gap-5 lg:grid-cols-[230px_1fr_300px]">
                @csrf
                @method($editing->exists ? 'put' : 'post')
                <x-dash.product-fields :product="$editing" link-label="Product link *" link-hint="https://vendor.com/product or /book">
                    @if (! $editing->exists)
                        <x-dash.field name="vendor_id" label="Vendor">
                            <select id="f-vendor_id" name="vendor_id" class="dash-input">
                                <option value="">None, Accunet's own product</option>
                                @foreach ($vendors as $vendor)
                                    <option value="{{ $vendor->id }}">{{ $vendor->company }} ({{ (float) $vendor->commission_rate }}%)</option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-slate-500">Sales of a vendor's product earn you commission.</p>
                        </x-dash.field>
                    @endif
                    {{-- Only for a vendor's product --}}
                    @if (! $editing->exists || $editing->vendor_id)
                        <x-dash.field name="commission_rate" label="Commission" class="group-has-[#f-vendor_id_option[value='']:checked]/product:hidden">
                            <div class="relative">
                                <input id="f-commission_rate" name="commission_rate" value="{{ $editing->commission_rate }}" inputmode="decimal" placeholder="Vendor rate" class="dash-input pr-8">
                                <span class="absolute top-1/2 right-3 -translate-y-1/2 text-sm text-slate-400">%</span>
                            </div>
                        </x-dash.field>
                    @endif
                    <label class="flex cursor-pointer items-center gap-2.5 rounded-lg bg-white px-3 py-2 ring-1 ring-slate-200">
                        <input type="checkbox" name="featured" value="1" @checked($editing->featured) class="h-4 w-4 accent-brand-700">
                        <span class="text-sm font-semibold">Feature on Deals page</span>
                    </label>
                </x-dash.product-fields>
            </form>
            <x-slot:footer>
                @if ($editing->exists)
                    <button type="submit" form="product-form" class="btn-primary"><x-icon name="check" />Save changes</button>
                @else
                    <button type="submit" form="product-form" name="status" value="draft" class="btn-ghost ring-1 ring-slate-200"><x-icon name="file" />Save as draft</button>
                    <button type="submit" form="product-form" name="status" value="active" class="btn-primary"><x-icon name="check" />Publish product</button>
                @endif
            </x-slot:footer>
        </x-dash.modal>
    @endif
</x-dashboard-layout>
