@use('App\Support\Money')

<x-dashboard-layout title="Commission">
    <div class="space-y-6">
        <x-dash.page-title title="Commission" text="Set the commission each vendor pays you, override it per product, and settle what's owed." />
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-dash.stat icon="chart" label="Average rate" :value="number_format((float) $approved->avg('commission_rate'), 1).'%'" hint="{{ $approved->count() }} approved {{ Str::plural('vendor', $approved->count()) }}" />
            <x-dash.stat icon="review" label="Awaiting approval" :value="Money::format($sales->where('status', 'pending')->sum('commission'))" hint="Reported, not yet checked" />
            <x-dash.stat tone="gold" icon="money" label="Approved, unpaid" :value="Money::format($sales->where('status', 'approved')->sum('commission'))" hint="Vendors owe you this" />
            <x-dash.stat tone="blue" icon="money" label="Collected" :value="Money::format($sales->where('status', 'paid')->sum('commission'))" hint="From {{ Money::format($sales->where('status', '!=', 'rejected')->sum('amount')) }} in sales" />
        </div>

        @if ($vendors->isNotEmpty())
            <x-dash.panel title="Vendors">
                <x-slot:action><input type="search" data-search-rows placeholder="Search vendors…" aria-label="Search vendors" class="h-9 w-48 rounded-lg border border-slate-200 px-3 text-sm outline-none focus:border-brand-600"></x-slot:action>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[860px] text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-left text-xs font-semibold tracking-wider text-slate-500 uppercase">
                                <th class="px-5 py-3">Vendor</th>
                                <th class="px-3 py-3">Rate</th>
                                <th class="px-3 py-3 text-right">Sales</th>
                                <th class="px-3 py-3 text-right">Pending</th>
                                <th class="px-3 py-3 text-right">Owed</th>
                                <th class="px-3 py-3 text-right">Paid</th>
                                <th class="px-5 py-3 text-right">Settle</th>
                            </tr>
                        </thead>
                        @foreach ($vendors as $vendor)
                            @php
                                $valid = $vendor->sales->where('status', '!=', 'rejected');
                                $due = fn (string $status) => $vendor->sales->where('status', $status)->sum('commission');
                                $custom = $vendor->products->whereNotNull('commission_rate')->count();
                                $settle = route('admin.commissions.settle', $vendor);
                            @endphp
                            <tbody data-search="{{ Str::lower("{$vendor->company} {$vendor->email}") }}" class="divide-y divide-slate-100 border-b border-slate-100 last:border-0">
                                <tr class="align-middle hover:bg-slate-50/60">
                                    <td class="px-5 py-3">
                                        <button type="button" data-toggle="rates-{{ $vendor->id }}" aria-expanded="false" class="group flex items-center gap-3 text-left">
                                            <svg class="shrink-0 text-slate-400 transition-transform group-aria-expanded:rotate-90" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M9 6l6 6-6 6" /></svg>
                                            <span>
                                                <span class="flex items-center gap-2 font-semibold text-ink">{{ $vendor->company }} <x-dash.badge :value="$vendor->status" /></span>
                                                <span class="block text-xs text-slate-500">{{ $vendor->products->count() }} {{ Str::plural('product', $vendor->products->count()) }}{{ $custom ? " · {$custom} custom ".Str::plural('rate', $custom) : '' }}</span>
                                            </span>
                                        </button>
                                    </td>
                                    <td class="px-3 py-3"><x-dash.rate :action="route('admin.commissions.vendor', $vendor)" :value="$vendor->commission_rate" label="{{ $vendor->company }} commission" /></td>
                                    <td class="px-3 py-3 text-right"><span class="font-semibold">{{ Money::format($valid->sum('amount')) }}</span><span class="block text-xs text-slate-500">{{ $valid->count() }} {{ Str::plural('order', $valid->count()) }}</span></td>
                                    <td class="px-3 py-3 text-right text-slate-600">{{ Money::format($due('pending')) }}</td>
                                    <td class="px-3 py-3 text-right font-semibold text-gold-600">{{ Money::format($due('approved')) }}</td>
                                    <td class="px-3 py-3 text-right text-green-700">{{ Money::format($due('paid')) }}</td>
                                    <td class="px-5 py-3">
                                        <div class="flex justify-end gap-1.5">
                                            @if ($due('pending'))
                                                <x-dash.action
                                                    :action="$settle" :values="['from' => 'pending']" class="h-8 rounded-lg border border-slate-200 px-2.5 text-xs font-bold text-slate-700 transition-colors hover:bg-slate-50"
                                                    :confirm="['title' => 'Approve pending sales?', 'text' => Money::format($due('pending')).' of commission for this vendor will be marked approved.', 'yes' => 'Approve']"
                                                >Approve</x-dash.action>
                                            @endif
                                            @if ($due('approved'))
                                                <x-dash.action
                                                    :action="$settle" :values="['from' => 'approved']" class="h-8 rounded-lg bg-green-600 px-2.5 text-xs font-bold text-white transition-colors hover:bg-green-700"
                                                    :confirm="['title' => 'Mark commission as paid?', 'text' => Money::format($due('approved')).' of commission for this vendor will be marked paid.', 'yes' => 'Mark paid']"
                                                >Mark paid</x-dash.action>
                                            @endif
                                            @if (! $due('pending') && ! $due('approved'))
                                                <span class="text-xs text-slate-400">Nothing due</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                <tr id="rates-{{ $vendor->id }}" hidden class="bg-slate-50/70">
                                    <td colspan="7" class="px-5 py-4">
                                        <p class="mb-3 text-xs font-semibold tracking-wider text-slate-500 uppercase">Product rates · leave blank to use the vendor rate ({{ (float) $vendor->commission_rate }}%)</p>
                                        @if ($vendor->products->isNotEmpty())
                                            <div class="grid gap-2 md:grid-cols-2">
                                                @foreach ($vendor->products as $product)
                                                    <div class="flex items-center justify-between gap-3 rounded-lg bg-white px-3 py-2 ring-1 ring-slate-200">
                                                        <div class="min-w-0">
                                                            <p class="truncate font-medium">{{ $product->title }}</p>
                                                            <p class="text-xs text-slate-500">{{ $product->priceLabel() ?: 'No price' }} · <span class="capitalize">{{ $product->status }}</span></p>
                                                        </div>
                                                        <x-dash.rate :action="route('admin.commissions.product', $product)" :value="$product->commission_rate" :placeholder="(float) $vendor->commission_rate" label="{{ $product->title }} commission" />
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-sm text-slate-500">This vendor hasn't added products yet.</p>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        @endforeach
                    </table>
                </div>
            </x-dash.panel>
        @else
            <x-dash.panel><x-dash.empty title="No vendors yet" text="Once you approve vendors, you can manage their commission here." /></x-dash.panel>
        @endif
    </div>
</x-dashboard-layout>
