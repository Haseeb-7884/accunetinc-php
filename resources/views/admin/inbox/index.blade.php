@use('App\Enums\RequestStatus')
@use('App\Support\{Dates, Money}')

<x-dashboard-layout title="Inbox">
    <div class="space-y-6">
        <x-dash.page-title title="Inbox" text="Every contact message, help desk ticket and support booking from the website." />
        <x-dash.tabs param="type" :items="$types" :active="$type" :counts="$counts" :keep="$filters" />

        <form action="{{ route('admin.inbox') }}" data-swap class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <input type="hidden" name="type" value="{{ $type }}">
            <div class="relative flex-1">
                <input type="search" name="q" value="{{ $search }}" placeholder="Search name, email, subject or reference" aria-label="Search the inbox" class="w-full rounded-lg border border-slate-200 bg-white py-2.5 pr-3 pl-10 text-sm outline-none focus:border-brand-600 focus:ring-4 focus:ring-brand-100">
                <x-icon name="search" size="18" class="absolute top-1/2 left-3 -translate-y-1/2 text-slate-400" />
            </div>
            <select name="status" data-submit aria-label="Filter by status" class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm">
                <option value="">All statuses</option>
                @foreach (RequestStatus::cases() as $case)
                    <option value="{{ $case->value }}" @selected($case === $status)>{{ $case->label() }}</option>
                @endforeach
            </select>
        </form>

        <x-dash.panel>
            @if ($submissions->isNotEmpty())
                <ul class="divide-y divide-slate-100">
                    @foreach ($submissions as $submission)
                        @php $isNew = $submission->status === RequestStatus::New; @endphp
                        <li>
                            <a href="{{ route('admin.inbox', [...$filters, 'open' => $submission->id]) }}" data-swap class="flex w-full items-center gap-3 px-4 py-3.5 text-left transition hover:bg-slate-50 sm:px-5 {{ $submission->is($open) ? 'bg-brand-50' : '' }}">
                                <span class="h-2 w-2 shrink-0 rounded-full {{ $isNew ? 'bg-sky-500' : 'bg-transparent' }}" aria-hidden="true"></span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center gap-2">
                                        <span class="truncate text-sm {{ $isNew ? 'font-bold' : 'font-semibold' }}">{{ $submission->subject ?: '(no subject)' }}</span>
                                    </span>
                                    <span class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500">
                                        <x-dash.badge :value="$submission->type" />
                                        <span>{{ $submission->name }}</span>
                                        <span class="font-mono">{{ $submission->ref }}</span>
                                        @if ($submission->isBooking())
                                            @if ($submission->amount !== null)
                                                <span class="font-semibold text-ink">{{ Money::format($submission->amount) }}</span>
                                            @endif
                                            <x-dash.pay-tag :submission="$submission" />
                                        @endif
                                    </span>
                                </span>
                                @if ($submission->priority && $submission->type === 'ticket')
                                    <x-dash.badge :value="$submission->priority" class="max-sm:hidden" />
                                @endif
                                <x-dash.badge :value="$submission->status->value" />
                                <span class="w-14 text-right text-xs text-slate-400 max-md:hidden">{{ Dates::ago($submission->created_at) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <x-dash.empty title="Nothing here" :text="$search || $status ? 'No submissions match these filters.' : 'New website submissions will show up here.'" />
            @endif
        </x-dash.panel>
    </div>

    @if ($open)
        @include('admin.inbox.drawer', ['submission' => $open, 'back' => route('admin.inbox', $filters)])
    @endif
</x-dashboard-layout>
