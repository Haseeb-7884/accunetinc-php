{{-- What a customer sees about a request ($item is an App\Support\TrackedRequest). --}}
<div class="space-y-5" data-ref="{{ $item->ref }}">
    <section class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 sm:p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500">{{ $item->type }} <x-copy-ref :value="$item->ref" class="normal-case tracking-normal" /></p>
                <h2 class="mt-1 text-xl font-extrabold tracking-tight sm:text-2xl">{{ $item->subject }}</h2>
                <p class="mt-1 text-xs text-slate-500">Sent <x-local-time :at="$item->createdAt" /> · Last update <x-local-time :at="$item->updatedAt" /></p>
            </div>
            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $item->status->badge() }}">{{ $item->status->customerLabel() }}</span>
        </div>

        @unless ($item->status->isStopped())
            @include('track.steps', ['status' => $item->status])
        @endunless
        <p class="mt-5 text-sm text-slate-600">{{ $item->status->customerText() }}</p>

        @if ($note = $item->latestNote())
            <div class="mt-4 rounded-xl bg-brand-50 p-4 ring-1 ring-brand-100">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-700">Latest note from our team</p>
                <p class="mt-1.5 whitespace-pre-wrap text-sm text-slate-800">{{ $note['note'] }}</p>
                <p class="mt-1.5 text-xs text-slate-500"><x-local-time :at="$note['at']" /></p>
            </div>
        @endif
    </section>

    <div class="grid gap-5 md:grid-cols-2">
        <section class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 sm:p-6">
            <h3 class="flex items-center gap-2 text-sm font-bold"><x-icon name="user" /> Your details</h3>
            <dl class="mt-4 grid grid-cols-[80px_1fr] gap-x-3 gap-y-2.5 text-sm">
                <dt class="text-slate-500">Name</dt><dd class="font-semibold">{{ $item->name }}</dd>
                <dt class="text-slate-500">Email</dt><dd class="break-all font-semibold">{{ $item->email }}</dd>
                <dt class="text-slate-500">Phone</dt><dd class="font-semibold">@if ($item->phone){{ $item->phone }}@else<span class="font-normal text-slate-400">Not given</span>@endif</dd>
                @if ($item->company)
                    <dt class="text-slate-500">Company</dt><dd class="font-semibold">{{ $item->company }}</dd>
                @endif
            </dl>
            <p class="mt-4 text-xs text-slate-500">Details are partly hidden to protect your privacy. Need to change something? Reply to our email or <a href="/#contact" class="font-semibold text-brand-700 hover:underline">contact us</a>.</p>
        </section>

        @if ($item->isBooking)
            <section class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 sm:p-6">
                <h3 class="flex items-center gap-2 text-sm font-bold"><x-icon name="calendar" /> Your booking</h3>
                <dl class="mt-4 grid grid-cols-[80px_1fr] gap-x-3 gap-y-2.5 text-sm">
                    <dt class="text-slate-500">Plan</dt><dd class="font-semibold">{{ $item->plan['name'] ?? $item->subject }}</dd>
                    <dt class="text-slate-500">When</dt><dd class="font-semibold">{{ $item->preferredTime ?? 'To be confirmed' }}</dd>
                    <dt class="text-slate-500">Price</dt><dd class="font-semibold">{{ App\Support\Money::format($item->amount) }} <span class="font-normal text-slate-500">{{ $item->plan['unit'] ?? '' }}</span></dd>
                    <dt class="text-slate-500">Payment</dt>
                    <dd>
                        @if ($item->paymentStatus === 'paid')
                            <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-bold text-green-700">Paid · Priority</span>
                        @elseif ($item->paymentStatus === 'refunded')
                            <span class="rounded-full bg-slate-200 px-2 py-0.5 text-xs font-bold text-slate-700">Refunded</span>
                        @else
                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-800">Not paid{{ match ($item->payChoice) { 'now' => ' · Paying now', 'later' => ' · Paying later', default => '' } }}</span>
                        @endif
                    </dd>
                </dl>
            </section>
        @else
            @include('track.history', ['timeline' => $item->timeline])
        @endif
    </div>

    @if ($item->canPay())
        <section class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 sm:p-6"><x-pay-choice :item="$item" /></section>
    @endif

    @if ($item->isBooking)
        @include('track.history', ['timeline' => $item->timeline])
    @endif
</div>
