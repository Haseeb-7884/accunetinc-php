{{-- "Pay with PayPal" button. PLACEHOLDER: until the client's PayPal account is connected it
     opens a preview that shows the customer what will happen. Nothing is charged. --}}
@props(['name', 'amount', 'refCode', 'monthly' => false])

<button type="button" data-paypal-preview class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-[#ffc439] px-5 py-3.5 text-sm font-bold text-[#003087] shadow-sm transition hover:brightness-95">
    <span>{{ $monthly ? 'Subscribe with' : 'Pay with' }}</span>
    <x-paypal-logo class="text-lg" />
</button>

<dialog class="m-auto w-[min(26rem,calc(100vw-2rem))] rounded-2xl p-0 text-slate-900 shadow-2xl backdrop:bg-slate-900/60" aria-label="PayPal checkout preview">
    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
        <x-paypal-logo class="text-2xl" />
        <button type="button" data-close aria-label="Close" class="grid h-9 w-9 place-items-center rounded-full text-xl text-slate-500 hover:bg-slate-100">×</button>
    </div>
    <div class="space-y-4 px-5 py-5">
        <p class="rounded-lg bg-amber-50 px-3 py-2 text-xs leading-relaxed text-amber-900 ring-1 ring-amber-200">
            <b>Preview.</b> Our PayPal account is being connected. Once it is, this button opens PayPal's secure checkout with the
            details below. Nothing is charged now.
        </p>
        <dl class="divide-y divide-slate-100 rounded-xl ring-1 ring-slate-200">
            @foreach ([
                ['Paying', config('site.name'), 'font-semibold'],
                ['For', $name, 'font-semibold'],
                ['Reference', $refCode, 'font-mono font-semibold'],
                [$monthly ? 'Every month' : 'Total', App\Support\Money::format($amount).' USD', 'font-extrabold'],
            ] as [$label, $value, $style])
                <div class="flex justify-between gap-4 px-4 py-2.5 text-sm">
                    <dt class="text-slate-500">{{ $label }}</dt>
                    <dd class="text-right {{ $style }}">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
        <ol class="space-y-1.5 text-sm text-slate-600">
            <li>1. You log in to PayPal, or pay as a guest with any debit or credit card.</li>
            <li>2. PayPal emails you a receipt straight away.</li>
            <li>3. We see the payment with your reference and confirm your session.</li>
            @if ($monthly)
                <li>4. You can cancel the monthly plan anytime from your PayPal account.</li>
            @endif
        </ol>
        <div class="grid gap-2">
            <span class="inline-flex w-full cursor-not-allowed items-center justify-center rounded-full bg-[#0070ba] py-3 text-sm font-bold text-white opacity-60">Log in to PayPal</span>
            <span class="inline-flex w-full cursor-not-allowed items-center justify-center rounded-full border border-slate-300 py-3 text-sm font-bold text-slate-700 opacity-60">Pay with Debit or Credit Card</span>
        </div>
    </div>
</dialog>
