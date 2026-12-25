@use('App\Support\Money')

<x-dashboard-layout>
    <div class="space-y-8">
        <x-dash.page-title title="Hi, {{ Str::before($vendor->contact_name, ' ') }}" text="{{ $vendor->company }} · {{ (float) $vendor->commission_rate }}% commission">
            <a href="{{ route('vendor.products', ['new' => 1]) }}" class="inline-flex items-center gap-1.5 rounded-md bg-gold-500 px-4 py-2.5 text-sm font-bold text-brand-900 hover:bg-gold-400"><x-icon name="plus" />Add product</a>
        </x-dash.page-title>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-dash.stat tone="blue" icon="click" label="Clicks sent to you" :value="$clicks" hint="Last 30 days" />
            <x-dash.stat icon="chart" label="Sales from Accunet" :value="Money::format($sales->sum('amount'))" hint="{{ $sales->count() }} orders" href="/vendor/sales" />
            <x-dash.stat tone="gold" icon="money" label="Commission due" :value="Money::format($sales->where('status', '!=', 'paid')->sum('commission'))" hint="Pending + approved" href="/vendor/sales" />
            <x-dash.stat icon="box" label="Live products" value="{{ $products->where('status', 'active')->count() }}/{{ $products->count() }}" hint="Approved / total" href="/vendor/products" />
        </div>

        <x-dash.panel title="Your affiliate links">
            <x-slot:action><a href="/vendor/products" class="text-sm font-semibold text-brand-700 hover:underline">Manage →</a></x-slot:action>
            @if ($products->isNotEmpty())
                <ul class="divide-y divide-slate-100">
                    @foreach ($products->take(8) as $product)
                        <li class="flex flex-wrap items-center gap-3 px-5 py-3.5">
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold">{{ $product->title }}</span>
                                <span class="block truncate font-mono text-xs text-slate-500">{{ route('deals.go', $product->code) }}</span>
                            </span>
                            <x-dash.badge :value="$product->status" />
                            @if ($product->status === 'active')
                                <x-dash.copy :text="route('deals.go', $product->code)" />
                            @endif
                        </li>
                    @endforeach
                </ul>
            @else
                <x-dash.empty title="Add your first product" text="Products go live on our Deals page after a quick review.">
                    <a href="{{ route('vendor.products', ['new' => 1]) }}" class="inline-flex items-center gap-1.5 rounded-md bg-brand-700 px-4 py-2 text-sm font-bold text-white"><x-icon name="plus" />Add product</a>
                </x-dash.empty>
            @endif
        </x-dash.panel>
    </div>
</x-dashboard-layout>
