@use('App\Support\{Dates, Money}')

<x-dashboard-layout>
    <div class="space-y-8">
        <x-dash.page-title title="Welcome back, {{ auth()->user()->name }}" text="Here's what needs your attention today." />

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-dash.stat tone="blue" icon="ticket" label="New tickets" :value="$new['ticket'] ?? 0" hint="Help desk" href="/admin/inbox?type=ticket&status=new" />
            <x-dash.stat icon="mail" label="New messages" :value="$new['contact'] ?? 0" hint="Contact form" href="/admin/inbox?type=contact&status=new" />
            <x-dash.stat tone="gold" icon="cart" label="New bookings" :value="$new['booking'] ?? 0" hint="Remote support orders" href="/admin/inbox?type=booking&status=new" />
            <x-dash.stat icon="review" label="Awaiting review" :value="$pendingVendors + $pendingProducts" hint="{{ $pendingVendors }} vendors · {{ $pendingProducts }} products" :href="$pendingVendors || ! $pendingProducts ? '/admin/vendors?status=pending' : '/admin/products?status=pending'" />
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-dash.stat icon="click" label="Affiliate clicks" :value="$clicks" hint="Last 30 days" href="/admin/sales" />
            <x-dash.stat icon="chart" label="Vendor sales" :value="Money::format($validSales->sum('amount'))" hint="{{ $orders }} orders · last 30 days" href="/admin/sales" />
            <x-dash.stat icon="money" label="Commission earned" :value="Money::format($validSales->sum('commission'))" hint="Last 30 days, excluding rejected" href="/admin/sales" />
        </div>

        <x-dash.panel title="Latest submissions">
            <x-slot:action><a href="/admin/inbox" class="text-sm font-semibold text-brand-700 hover:underline">Open inbox →</a></x-slot:action>
            @if ($latest->isNotEmpty())
                <ul class="divide-y divide-slate-100">
                    @foreach ($latest as $submission)
                        <li>
                            <a href="/admin/inbox?open={{ $submission->id }}" class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50">
                                <x-dash.badge :value="$submission->type" />
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-semibold">{{ $submission->subject ?: '(no subject)' }}</span>
                                    <span class="block truncate text-xs text-slate-500">{{ $submission->name }} · {{ $submission->ref }}</span>
                                </span>
                                @if ($submission->priority && $submission->type === 'ticket')
                                    <x-dash.badge :value="$submission->priority" class="max-sm:hidden" />
                                @endif
                                <x-dash.badge :value="$submission->status->value" />
                                <span class="w-16 text-right text-xs text-slate-400 max-sm:hidden">{{ Dates::ago($submission->created_at) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <x-dash.empty title="No submissions yet" text="Contact messages, help desk tickets and bookings from the website will appear here." />
            @endif
        </x-dash.panel>
    </div>
</x-dashboard-layout>
