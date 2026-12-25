@use('App\Models\Sale')
@use('App\Support\{Dates, Money}')

<x-dashboard-layout title="Clicks & sales">
    <div class="space-y-8">
        <x-dash.page-title title="Clicks & sales" text="Affiliate traffic sent to vendors and the commission it earned." />
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-dash.stat label="Clicks (30 days)" :value="$clicks" />
            <x-dash.stat label="Pending commission" :value="Money::format($commission['pending'] ?? 0)" hint="Waiting for your review" />
            <x-dash.stat tone="gold" label="Approved, unpaid" :value="Money::format($commission['approved'] ?? 0)" hint="Collect from vendors" />
            <x-dash.stat tone="blue" label="Paid out" :value="Money::format($commission['paid'] ?? 0)" hint="All time" />
        </div>

        <x-dash.panel title="Top vendors · last 30 days">
            @if ($leaders->isNotEmpty())
                <ul class="space-y-3 p-5">
                    @foreach ($leaders as $vendor)
                        <li class="grid grid-cols-[120px_1fr_80px] items-center gap-3 text-sm sm:grid-cols-[180px_1fr_110px]">
                            <span class="truncate font-semibold">{{ $vendor['name'] }}</span>
                            <span class="h-2.5 overflow-hidden rounded-full bg-slate-100"><span class="block h-full rounded-full bg-brand-600" style="width: {{ round($vendor['clicks'] / max(1, $leaders[0]['clicks']) * 100) }}%"></span></span>
                            <span class="text-right text-xs text-slate-500">{{ $vendor['clicks'] }} clicks · {{ $vendor['sales'] }} sales</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <x-dash.empty title="No clicks yet" text="When visitors click products on the Deals page, the traffic shows up here." />
            @endif
        </x-dash.panel>

        <x-dash.panel title="Reported sales">
            @if ($sales->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[720px] text-sm">
                        <thead class="text-left text-xs tracking-wider text-slate-500 uppercase">
                            <tr class="border-b border-slate-100">
                                <th class="px-5 py-3 font-semibold">Date</th>
                                <th class="px-3 py-3 font-semibold">Vendor / product</th>
                                <th class="px-3 py-3 font-semibold">Order</th>
                                <th class="px-3 py-3 text-right font-semibold">Sale</th>
                                <th class="px-3 py-3 text-right font-semibold">Commission</th>
                                <th class="px-5 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($sales as $sale)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-3 text-slate-500">{{ Dates::short($sale->created_at) }}</td>
                                    <td class="px-3 py-3">
                                        <p class="font-semibold">{{ $sale->vendor->company }}</p>
                                        <p class="text-xs text-slate-500">{{ $sale->product?->title ?? 'Product not set' }} · via {{ $sale->source }}</p>
                                    </td>
                                    <td class="px-3 py-3 font-mono text-xs">{{ $sale->order_ref }}</td>
                                    <td class="px-3 py-3 text-right">{{ Money::format($sale->amount) }}</td>
                                    <td class="px-3 py-3 text-right font-semibold">{{ Money::format($sale->commission) }} <span class="text-xs font-normal text-slate-400">({{ (float) $sale->commission_rate }}%)</span></td>
                                    <td class="px-5 py-3">
                                        <form method="post" action="{{ route('admin.sales.update', $sale) }}" data-ajax class="flex items-center gap-2">
                                            @csrf
                                            @method('patch')
                                            <x-dash.badge :value="$sale->status" />
                                            <select name="status" data-submit aria-label="Change status of order {{ $sale->order_ref }}" class="rounded-md border border-slate-200 px-2 py-1 text-xs">
                                                @foreach (Sale::STATUSES as $status)
                                                    <option value="{{ $status }}" @selected($status === $sale->status)>{{ Str::ucfirst($status) }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-dash.empty title="No sales reported yet" text="Vendors report sales from their dashboard or automatically with a postback link." />
            @endif
        </x-dash.panel>
    </div>
</x-dashboard-layout>
