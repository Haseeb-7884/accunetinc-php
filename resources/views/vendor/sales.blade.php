@use('App\Support\{Dates, Money}')

<x-dashboard-layout title="Sales & commission">
    <div class="space-y-8">
        <x-dash.page-title title="Sales & commission" text="Report sales that came from Accunet links. Commission is reviewed by our team, then invoiced." />
        <div class="grid gap-4 sm:grid-cols-3">
            <x-dash.stat label="Pending review" :value="Money::format($commission['pending'] ?? 0)" />
            <x-dash.stat tone="gold" label="Approved, due" :value="Money::format($commission['approved'] ?? 0)" />
            <x-dash.stat tone="blue" label="Paid" :value="Money::format($commission['paid'] ?? 0)" />
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr_380px]">
            <x-dash.panel title="Your sales">
                @if ($sales->isNotEmpty())
                    <ul class="divide-y divide-slate-100">
                        @foreach ($sales as $sale)
                            <li class="flex flex-wrap items-center gap-3 px-5 py-3.5 text-sm">
                                <span class="min-w-0 flex-1">
                                    <span class="block font-semibold">Order {{ $sale->order_ref }}</span>
                                    <span class="block text-xs text-slate-500">{{ Dates::short($sale->created_at) }} · {{ $sale->product?->title ?? 'Product not set' }} · via {{ $sale->source }}</span>
                                </span>
                                <span class="text-right">
                                    <span class="block font-semibold">{{ Money::format($sale->commission) }}</span>
                                    <span class="block text-xs text-slate-500">of {{ Money::format($sale->amount) }} ({{ (float) $sale->commission_rate }}%)</span>
                                </span>
                                <x-dash.badge :value="$sale->status" />
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-dash.empty title="No sales yet" text="When a customer buys after clicking an Accunet link, report it here or set up the automatic postback." />
                @endif
            </x-dash.panel>

            <div class="space-y-6">
                <x-dash.panel title="Report a sale">
                    <form method="post" action="{{ route('vendor.sales.store') }}" data-ajax data-failed="Couldn't report the sale" novalidate class="space-y-4 p-5">
                        @csrf
                        <x-form.field name="product_id" label="Product">
                            <select id="product_id" name="product_id" class="field-input">
                                <option value="">Choose a product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->title }}</option>
                                @endforeach
                            </select>
                        </x-form.field>
                        <div class="grid grid-cols-2 gap-3">
                            <x-form.field name="order_ref" label="Order number *"><x-form.input name="order_ref" /></x-form.field>
                            <x-form.field name="amount" label="Sale amount *"><x-form.input name="amount" inputmode="decimal" /></x-form.field>
                        </div>
                        <x-form.field name="click_id" label="Click ID">
                            <x-form.input name="click_id" />
                            <p class="mt-1.5 text-xs text-slate-500">Optional. From the click_id in the order's landing URL.</p>
                        </x-form.field>
                        <button type="submit" class="btn w-full rounded-md bg-brand-700 py-3 text-sm font-bold text-white hover:bg-brand-800"><x-icon name="send" />Report sale</button>
                    </form>
                </x-dash.panel>
                <x-dash.panel title="Automatic reporting (postback)">
                    <div class="space-y-3 p-5 text-sm">
                        <p class="text-slate-600">Every Accunet link adds <code class="rounded bg-slate-100 px-1">click_id</code> to your product URL. Call this link from your checkout when an order is paid, replacing the values in braces:</p>
                        <p class="rounded-lg bg-slate-50 p-3 font-mono text-xs break-all">{{ $postback }}</p>
                        <x-dash.copy :text="$postback" label="Copy postback URL" />
                        <p class="text-xs text-slate-500">Keep this link private: it contains your secret key.</p>
                    </div>
                </x-dash.panel>
            </div>
        </div>
    </div>
</x-dashboard-layout>
