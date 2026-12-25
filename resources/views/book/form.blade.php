{{-- Booking form. resources/js/site/booking.js keeps the order summary up to date and sends
     the form without reloading; without JavaScript it posts normally and comes back here. --}}
@php
    use App\Support\BookingCalendar;

    $plan = $plans[$planId];
    $dates = array_map(fn ($day) => $day->toDateString(), $days);
    $date = in_array(old('preferred_date'), $dates, true) ? old('preferred_date') : $dates[0];
    $day = $days[array_search($date, $dates, true)];
    $hour = old('preferred_hour');
@endphp

<form method="post" action="{{ route('book.store', absolute: false) }}" novalidate class="grid gap-8 lg:grid-cols-[1fr_340px]">
    @csrf
    <input type="hidden" name="timezone">

    <div class="min-w-0 space-y-8 rounded-2xl bg-white p-5 ring-1 ring-slate-200 sm:p-8">
        <fieldset class="min-w-0">
            <legend class="text-lg font-bold">1. Choose your plan</legend>
            <div class="mt-4 grid gap-2 sm:grid-cols-3 sm:gap-3">
                @foreach ($plans as $id => $p)
                    <label class="relative flex cursor-pointer items-center justify-between gap-3 rounded-xl border-2 border-slate-200 px-4 py-3 transition not-has-checked:hover:border-brand-600/40 has-checked:border-brand-700 has-checked:bg-brand-50 has-focus-visible:ring-4 has-focus-visible:ring-brand-100 sm:block sm:p-4">
                        <input
                            type="radio" name="plan" value="{{ $id }}" class="sr-only" @checked($id === $planId)
                            data-name="{{ $p->name }}" data-description="{{ $p->description }}" data-price="{{ $p->price }}" data-unit="{{ $p->unit }}"
                        >
                        <span class="block text-sm font-bold">{{ $p->name }}</span>
                        <span class="shrink-0 text-right sm:text-left">
                            <span class="block text-lg font-extrabold text-brand-700 sm:mt-1 sm:text-xl">{{ $p->price }}</span>
                            <span class="block text-xs text-slate-500">{{ $p->unit }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            <x-form.error name="plan" />
        </fieldset>

        <fieldset class="min-w-0">
            <legend class="flex w-full flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                <span class="text-lg font-bold">2. Pick a date and time</span>
                <span class="text-xs font-semibold text-slate-500">Pacific Time · Mon–Fri</span>
            </legend>

            <div class="-mx-1 mt-4 flex snap-x gap-2 overflow-x-auto px-1 pb-2" role="radiogroup" aria-label="Date">
                @foreach ($days as $d)
                    <label class="group relative flex w-[4.25rem] shrink-0 cursor-pointer snap-start flex-col items-center rounded-xl border-2 border-slate-200 py-2.5 transition not-has-checked:hover:border-brand-600/40 has-checked:border-brand-700 has-checked:bg-brand-700 has-checked:text-white has-focus-visible:ring-4 has-focus-visible:ring-brand-100">
                        {{-- data-gone: the latest hour of that day that can no longer be booked --}}
                        <input
                            type="radio" name="preferred_date" value="{{ $d->toDateString() }}" class="sr-only" aria-label="{{ $d->format('l, F j, Y') }}" @checked($d->is($day))
                            data-short="{{ $d->format('D, M j') }}" data-gone="{{ BookingCalendar::lastGoneHour($d) }}"
                        >
                        <span class="text-[11px] font-bold uppercase text-slate-500 group-has-checked:text-gold-400">{{ BookingCalendar::isToday($d) ? 'Today' : $d->format('D') }}</span>
                        <span class="text-xl font-extrabold leading-tight">{{ $d->format('j') }}</span>
                        <span class="text-[11px] text-slate-500 group-has-checked:text-white/75">{{ $d->format('M') }}</span>
                    </label>
                @endforeach
            </div>

            <div class="mt-3 grid grid-cols-3 gap-2 sm:grid-cols-5" role="radiogroup" aria-label="Time">
                @foreach (BookingCalendar::HOURS as $h)
                    @php($gone = BookingCalendar::isGone($day, $h))
                    <label class="relative inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border-2 border-slate-200 px-1 py-2.5 text-sm font-semibold text-slate-700 transition not-has-checked:not-has-disabled:hover:border-brand-600/40 has-checked:border-brand-700 has-checked:bg-brand-50 has-checked:text-brand-700 has-disabled:cursor-not-allowed has-disabled:border-slate-100 has-disabled:text-slate-300 has-disabled:line-through has-focus-visible:ring-4 has-focus-visible:ring-brand-100">
                        <input type="radio" name="preferred_hour" value="{{ $h }}" class="sr-only" data-short="{{ BookingCalendar::hourLabel($h) }} PT" @checked(! $gone && $hour === (string) $h) @disabled($gone)>
                        <span class="hidden sm:inline"><x-icon name="clock" /></span>
                        {{ BookingCalendar::hourLabel($h) }}
                    </label>
                @endforeach
            </div>
            <x-form.error name="preferred_time" class="peer mt-2" />
            <p class="mt-2 hidden text-xs text-slate-500 peer-empty:block">Sessions last up to 60 minutes. We'll confirm this time by email, or suggest the closest free one.</p>
        </fieldset>

        <fieldset class="grid min-w-0 gap-5 sm:grid-cols-2">
            <legend class="mb-4 text-lg font-bold">3. Your details</legend>
            <x-form.field name="name" label="Name *">
                <x-form.input name="name" autocomplete="name" />
            </x-form.field>
            <x-form.field name="email" label="Email *">
                <x-form.input name="email" type="email" autocomplete="email" />
            </x-form.field>
            <x-form.field name="phone" label="Phone" class="sm:col-span-2">
                <x-form.input name="phone" type="tel" autocomplete="tel" />
            </x-form.field>
            <x-form.field name="issue" label="What needs fixing? *" class="sm:col-span-2">
                <textarea id="issue" name="issue" rows="4" placeholder="e.g. My laptop is very slow and Outlook keeps crashing" class="field-input" aria-describedby="issue-error">{{ old('issue') }}</textarea>
            </x-form.field>
        </fieldset>
        <x-form.honeypot />
    </div>

    <aside class="h-fit overflow-hidden rounded-2xl bg-brand-800 text-white shadow-2xl shadow-brand-900/20 lg:sticky lg:top-28">
        <div class="p-5 sm:p-6">
            <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-gold-400">Order summary</h2>

            <div class="mt-4 flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p data-summary="name" class="font-bold">{{ $plan->name }}</p>
                    <p data-summary="description" class="mt-0.5 text-sm leading-snug text-white/65">{{ $plan->description }}</p>
                </div>
                <p data-summary="price" class="shrink-0 text-right font-bold">{{ $plan->price }}</p>
            </div>

            <dl class="mt-5 space-y-2.5 rounded-xl bg-white/[0.07] p-4 text-sm ring-1 ring-white/10">
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-white/60"><x-icon name="calendar" /> Date</dt>
                    <dd data-summary="date" class="font-semibold">{{ $day->format('D, M j') }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="flex items-center gap-2 text-white/60"><x-icon name="clock" /> Time</dt>
                    <dd data-summary="time" class="text-white/45 data-picked:font-semibold data-picked:text-white">Not picked</dd>
                </div>
            </dl>

            <div class="mt-5 flex items-baseline justify-between border-t border-white/15 pt-5">
                <span class="text-sm font-semibold text-white/80">Total</span>
                <span class="flex items-baseline gap-1.5">
                    <span data-summary="price" class="text-3xl font-extrabold">{{ $plan->price }}</span>
                    <span data-summary="unit" class="text-xs text-white/55">{{ $plan->unit }}</span>
                </span>
            </div>

            <div class="mt-4"><x-form.alert /></div>
            <button type="submit" class="mt-1 inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-gold-500 py-4 text-sm font-bold uppercase tracking-wider text-brand-900 transition hover:bg-gold-400 disabled:opacity-60">
                <x-icon name="check" />
                <span data-label>Confirm booking</span>
            </button>
            <p class="mt-3 text-center text-xs text-white/55">No charge now. Pay after booking or from our confirmation email.</p>
        </div>

        <div class="flex items-center justify-center gap-2.5 border-t border-white/10 bg-brand-900/40 px-6 py-3.5 text-xs text-white/70">
            <x-icon name="lock" />
            <span>Secure checkout with</span>
            <span class="inline-flex items-center rounded bg-white px-1.5 py-0.5"><x-paypal-logo class="text-sm" /></span>
        </div>
    </aside>
</form>
