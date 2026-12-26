<x-dashboard-layout title="Products">
    <div class="space-y-6">
        <x-dash.page-title title="Products" text="Add products with a photo and your product page link. Each one gets its own Accunet affiliate link." />
        <div class="flex justify-end">
            <a href="?new=1" data-swap class="btn rounded-md bg-gold-500 px-4 py-2.5 text-sm font-bold text-brand-900 hover:bg-gold-400"><x-icon name="plus" />Add product</a>
        </div>

        @if ($products->isNotEmpty())
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($products as $product)
                    @php $link = route('deals.go', $product->code); @endphp
                    <x-dash.panel class="flex flex-col overflow-hidden">
                        <x-dash.product-picture :product="$product" />
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="font-bold">{{ $product->title }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $product->priceLabel() ?: 'No price' }} · {{ (float) ($product->commission_rate ?? $vendor->commission_rate) }}% · {{ $product->clicks_count }} clicks</p>
                            <div class="mt-3 flex items-center gap-2 rounded-lg bg-slate-50 px-3 py-2">
                                <span class="min-w-0 flex-1 truncate font-mono text-xs text-slate-600">{{ $link }}</span>
                                @if ($product->status === 'active')
                                    <x-dash.copy :text="$link" label="Copy" />
                                @endif
                            </div>
                            <div class="mt-auto flex gap-2 pt-4">
                                <a href="?edit={{ $product->id }}" data-swap class="btn rounded-md bg-brand-700 px-3 py-1.5 text-xs font-bold text-white hover:bg-brand-800"><x-icon name="edit" />Edit</a>
                                @if ($product->status !== 'archived')
                                    <x-dash.action
                                        :action="route('vendor.products.archive', $product)" class="rounded-md border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-600 hover:bg-slate-50"
                                        :confirm="['title' => 'Hide “'.$product->title.'”?', 'text' => 'It will be hidden from the Deals page. To show it again, edit it and send it for review.', 'yes' => 'Hide', 'danger' => true]"
                                    ><x-icon name="archive" />Hide</x-dash.action>
                                @endif
                                <x-dash.action
                                    :action="route('vendor.products.destroy', $product)" method="delete" class="rounded-md border border-red-200 px-3 py-1.5 text-xs font-bold text-red-600 hover:bg-red-50"
                                    :confirm="['title' => 'Delete “'.$product->title.'”?', 'text' => 'The product, its link and its clicks are removed for good. Reported sales stay.', 'yes' => 'Delete', 'danger' => true]"
                                ><x-icon name="trash" />Delete</x-dash.action>
                            </div>
                        </div>
                    </x-dash.panel>
                @endforeach
            </div>
        @else
            <x-dash.panel><x-dash.empty title="No products yet" text="Add your first product. It goes live on the Deals page after a quick review." /></x-dash.panel>
        @endif
    </div>

    @if ($editing)
        <x-dash.modal :title="$editing->exists ? 'Edit product' : 'Add a product'" text="Products go live on the Deals page after a quick review." :close="route('vendor.products')" width="max-w-6xl">
            <form id="product-form" method="post" action="{{ $editing->exists ? route('vendor.products.update', $editing) : route('vendor.products.store') }}" data-ajax data-failed="Couldn't save product" novalidate class="grid gap-5 lg:grid-cols-[230px_1fr_300px]">
                @csrf
                @method($editing->exists ? 'put' : 'post')
                <x-dash.product-fields :product="$editing" />
            </form>
            <x-slot:footer>
                <button type="submit" form="product-form" name="save" value="draft" class="btn-ghost ring-1 ring-slate-200"><x-icon name="file" />Save draft</button>
                <button type="submit" form="product-form" name="save" value="review" class="btn-primary"><x-icon name="send" />Submit for review</button>
            </x-slot:footer>
        </x-dash.modal>
    @endif
</x-dashboard-layout>
