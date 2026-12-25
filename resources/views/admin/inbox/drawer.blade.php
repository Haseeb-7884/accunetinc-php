{{-- One request, over the right side of the inbox. --}}
@use('App\Enums\RequestStatus')
@use('App\Support\Money')

@php
    $update = route('admin.inbox.update', $submission);
    $meta = $submission->meta ?? [];
    $subject = $submission->subject ?: '(no subject)';
    $history = array_reverse(array_filter($meta['timeline'] ?? [], fn (array $entry) => RequestStatus::tryFrom($entry['status'])));
@endphp

<div data-modal role="dialog" aria-modal="true" aria-label="Request {{ $submission->ref }}" class="fixed inset-0 z-50 flex justify-end">
    <a data-close data-swap href="{{ $back }}" tabindex="-1" aria-hidden="true" class="absolute inset-0 bg-brand-950/40 backdrop-blur-sm"></a>
    <div class="relative flex h-full w-full max-w-xl flex-col overflow-y-auto bg-white shadow-2xl">
        <div class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-slate-100 bg-white px-6 py-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <x-dash.badge :value="$submission->type" />
                    <span class="font-mono text-xs text-slate-500">{{ $submission->ref }}</span>
                </div>
                <h2 class="mt-1.5 text-lg font-bold">{{ $subject }}</h2>
                <p class="text-xs text-slate-500"><x-local-time :at="$submission->created_at" /></p>
            </div>
            <a href="{{ $back }}" data-swap aria-label="Close" class="grid h-9 w-9 shrink-0 place-items-center rounded-md text-slate-500 hover:bg-slate-100"><x-icon name="x" size="18" /></a>
        </div>

        <div class="space-y-6 px-6 py-5">
            <form method="post" action="{{ $update }}" data-ajax data-needs-change class="rounded-xl border border-brand-100 bg-brand-50/50 p-4">
                @csrf
                @method('patch')
                <div class="flex items-center justify-between gap-3">
                    <h3 class="text-xs font-bold tracking-wider text-brand-700 uppercase">Update for the customer</h3>
                    <x-dash.badge :value="$submission->status->value" />
                </div>
                <label class="mt-3 block text-xs font-semibold text-slate-500">
                    Status
                    <select name="status" class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-ink">
                        @foreach (RequestStatus::cases() as $case)
                            <option value="{{ $case->value }}" data-text="{{ $case->customerText() }}" @selected($case === $submission->status)>{{ $case->label() }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="mt-3 block text-xs font-semibold text-slate-500">
                    Note for the customer <span class="font-normal text-slate-400">(optional, shown on their tracking page)</span>
                    <textarea name="note" rows="2" maxlength="2000" placeholder="{{ $submission->status->customerText() }}" class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-ink outline-none focus:border-brand-600 focus:ring-4 focus:ring-brand-100"></textarea>
                </label>
                <div class="mt-2 flex items-center justify-between gap-3">
                    <a href="{{ route('track', ['ref' => $submission->ref]) }}" target="_blank" rel="noopener" class="text-xs font-semibold text-brand-700 hover:underline">Customer's tracking page ↗</a>
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-md bg-brand-700 px-4 py-2 text-sm font-bold text-white hover:bg-brand-800 disabled:opacity-40"><x-icon name="send" />Post update</button>
                </div>
            </form>

            @if ($submission->isBooking())
                <div class="grid grid-cols-2 gap-3">
                    <form method="post" action="{{ $update }}" data-ajax>
                        @csrf
                        @method('patch')
                        <label class="block text-xs font-semibold text-slate-500">
                            Payment
                            <select name="payment_status" data-submit class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-ink">
                                @foreach (['unpaid', 'paid', 'refunded'] as $value)
                                    <option value="{{ $value }}" @selected($value === $submission->payment_status)>{{ Str::ucfirst($value) }}</option>
                                @endforeach
                            </select>
                        </label>
                    </form>
                    <div class="text-xs font-semibold text-slate-500">
                        Customer chose
                        <p class="mt-1 flex h-[38px] items-center"><x-dash.pay-tag :submission="$submission"><span class="text-sm font-normal text-slate-400">Not chosen yet</span></x-dash.pay-tag></p>
                    </div>
                </div>
            @endif

            <dl class="grid grid-cols-[110px_1fr] gap-x-3 gap-y-2 rounded-xl bg-slate-50 p-4 text-sm">
                <dt class="text-slate-500">From</dt>
                <dd class="font-medium">{{ $submission->name }}</dd>
                <dt class="text-slate-500">Email</dt>
                <dd class="min-w-0 break-words"><a class="font-medium text-brand-700 hover:underline" href="mailto:{{ $submission->email }}?subject={{ rawurlencode("Re: [{$submission->ref}] {$submission->subject}") }}">{{ $submission->email }}</a></dd>
                @if ($submission->phone)
                    <dt class="text-slate-500">Phone</dt>
                    <dd><a class="font-medium text-brand-700" href="tel:{{ $submission->phone }}">{{ $submission->phone }}</a></dd>
                @endif
                @if ($submission->company)
                    <dt class="text-slate-500">Company</dt>
                    <dd>{{ $submission->company }}</dd>
                @endif
                @if ($submission->category)
                    <dt class="text-slate-500">Category</dt>
                    <dd>{{ $submission->category }}</dd>
                @endif
                @if ($submission->priority)
                    <dt class="text-slate-500">Priority</dt>
                    <dd><x-dash.badge :value="$submission->priority" /></dd>
                @endif
                @if ($submission->isBooking())
                    <dt class="text-slate-500">Order</dt>
                    <dd class="font-semibold">{{ $subject }} · {{ Money::format($submission->amount) }}</dd>
                @endif
                @isset($meta['preferred_time'])
                    <dt class="text-slate-500">Preferred time</dt>
                    <dd>{{ $meta['preferred_time'] }} @isset($meta['timezone']) (customer in {{ $meta['timezone'] }}) @endisset</dd>
                @endisset
            </dl>

            @if ($submission->message)
                <div>
                    <h3 class="text-xs font-bold tracking-wider text-slate-500 uppercase">Message</h3>
                    <p class="mt-2 text-sm leading-relaxed break-words whitespace-pre-wrap">{{ $submission->message }}</p>
                </div>
            @endif

            @if ($history)
                <div>
                    <h3 class="text-xs font-bold tracking-wider text-slate-500 uppercase">History</h3>
                    <ol class="mt-3 space-y-3 border-l-2 border-slate-100 pl-4">
                        @foreach ($history as $entry)
                            <li class="relative text-sm">
                                <span class="absolute top-1.5 -left-[21px] h-2.5 w-2.5 rounded-full bg-brand-600 ring-4 ring-white" aria-hidden="true"></span>
                                <p class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold">{{ RequestStatus::from($entry['status'])->label() }}</span>
                                    <span class="text-xs text-slate-400"><x-local-time :at="now()->parse($entry['at'])" /> · {{ ['team' => 'Team', 'customer' => 'Customer'][$entry['by']] ?? 'Website' }}</span>
                                </p>
                                @isset($entry['note'])
                                    <p class="mt-0.5 whitespace-pre-wrap text-slate-600">{{ $entry['note'] }}</p>
                                @endisset
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif

            @isset($meta['system'])
                <details class="rounded-xl border border-slate-200 p-4 text-sm">
                    <summary class="cursor-pointer font-semibold">System details</summary>
                    <pre class="mt-3 font-mono text-xs whitespace-pre-wrap text-slate-600">{{ $meta['system'] }}</pre>
                </details>
            @endisset

            <div>
                <form id="notes-form" method="post" action="{{ $update }}" data-ajax>
                    @csrf
                    @method('patch')
                    <label for="notes" class="text-xs font-bold tracking-wider text-slate-500 uppercase">Internal notes</label>
                    <textarea id="notes" name="admin_notes" rows="3" placeholder="Only admins can see this" class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-brand-600 focus:ring-4 focus:ring-brand-100">{{ $submission->admin_notes }}</textarea>
                </form>
                <div class="mt-2 flex items-center justify-between">
                    <x-dash.action
                        :action="route('admin.inbox.destroy', [$submission, ...$filters])" method="delete" class="text-sm font-semibold text-red-600 hover:underline"
                        :confirm="['title' => 'Delete this submission?', 'text' => 'It will be removed permanently. This can\'t be undone.', 'yes' => 'Delete', 'danger' => true]"
                    ><x-icon name="trash" />Delete</x-dash.action>
                    <button type="submit" form="notes-form" class="btn rounded-md bg-brand-700 px-4 py-2 text-sm font-bold text-white hover:bg-brand-800"><x-icon name="check" />Save notes</button>
                </div>
            </div>
        </div>
    </div>
</div>
