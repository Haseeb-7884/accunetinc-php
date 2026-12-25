{{-- Pay now for priority, or pay later with conditions. The choice is saved on the booking so
     our team sees it. resources/js/site/pay-choice.js saves it without reloading the page. --}}
@use('App\Support\Content')
@props(['item'])

<form method="post" action="{{ route('track.pay-choice', absolute: false) }}" data-pay-choice class="text-left">
    @csrf
    <input type="hidden" name="ref" value="{{ $item->ref }}">
    <p class="text-sm font-bold text-slate-900">How would you like to pay?</p>
    <div class="mt-3 grid gap-3 sm:grid-cols-2" role="group" aria-label="Payment option">
        @foreach (Content::payOptions() as $key => $option)
            <button
                type="submit" name="choice" value="{{ $key }}" aria-pressed="{{ $item->payChoice === $key ? 'true' : 'false' }}"
                @class([
                    'group relative flex flex-col rounded-2xl border-2 border-slate-200 bg-white p-4 text-left transition not-aria-pressed:hover:border-brand-600/40 disabled:cursor-wait',
                    'aria-pressed:border-green-600 aria-pressed:bg-green-50/60' => $key === 'now',
                    'aria-pressed:border-brand-700 aria-pressed:bg-brand-50/60' => $key !== 'now',
                ])
            >
                <span class="flex items-center justify-between gap-2">
                    <span class="font-bold text-slate-900">{{ $option['title'] }}</span>
                    <span @class(['rounded-full px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider', $key === 'now' ? 'bg-green-600 text-white' : 'bg-slate-200 text-slate-600'])>{{ $option['tag'] }}</span>
                </span>
                <ul class="mt-3 space-y-1.5 text-[13px] leading-snug">
                    @foreach ($option['gets'] as $text)
                        <li class="flex gap-2 text-slate-700"><span class="mt-0.5 shrink-0 text-green-600"><x-icon name="check" size="14" /></span>{{ $text }}</li>
                    @endforeach
                    @foreach ($option['terms'] as $text)
                        <li class="flex gap-2 text-slate-500"><span class="mt-0.5 shrink-0 text-amber-500"><x-icon name="clock" size="14" /></span>{{ $text }}</li>
                    @endforeach
                </ul>
                <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-brand-700 group-aria-pressed:hidden">Choose {{ strtolower($option['title']) }}</span>
                <span class="mt-4 hidden items-center gap-1.5 text-xs font-bold text-green-700 group-aria-pressed:inline-flex"><x-icon name="check" size="14" /> Selected</span>
            </button>
        @endforeach
    </div>

    <p data-pay-error role="alert" class="mt-3 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700 empty:hidden"></p>

    <div data-for="now" @class(['mt-4 rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200', 'hidden' => $item->payChoice !== 'now'])>
        <x-paypal-button :name="$item->plan?->name ?? $item->subject" :amount="$item->amount" :ref-code="$item->ref" :monthly="$item->isMonthly" />
        <p class="mt-2 text-center text-xs text-slate-500">Pay with PayPal or any card. Your booking becomes priority as soon as payment is received.</p>
    </div>
    <p data-for="later" @class(['mt-4 rounded-2xl bg-slate-50 p-4 text-sm text-slate-600 ring-1 ring-slate-200', 'hidden' => $item->payChoice !== 'later'])>
        No problem. We'll email you once your time is confirmed, with a payment link. You can switch to <b>Pay now</b> any time from the tracking page
        to get priority.
    </p>
</form>
