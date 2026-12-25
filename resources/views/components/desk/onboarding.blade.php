{{-- Onboarding form of a service. resources/js/desk/onboarding.js sends it without reloading
     the page; without JavaScript it posts normally and comes back here. --}}
@props(['service', 'guide'])

@php
    $title = $service['title'];
    $ref = session('form_ref');
    $fullRows = App\Support\Guides::fullRows($guide['fields']);
@endphp

<div id="onboarding-sent" @class(['py-6 text-center sm:py-10', 'hidden' => ! $ref])>
    <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-green-100 text-2xl text-green-600">✓</div>
    <h2 class="mt-5 text-2xl font-extrabold tracking-tight">You're on your way</h2>
    <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">
        Your request number is <x-copy-ref :value="$ref" class="mx-1" />. Our {{ $title }} team will review your request
        and reply within one business day to book a short kickoff call. Once you approve the quote, you can pay by PayPal or any card.
    </p>
    <div class="mt-6 flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm font-semibold">
        <a data-track href="/track?ref={{ $ref }}" class="text-brand-700 hover:underline">Track this request →</a>
        <a href="/#services" class="text-brand-700 hover:underline">Back to all services</a>
    </div>
</div>

<form id="onboarding" method="post" action="{{ route('services.store', $service['slug'], absolute: false) }}" novalidate @class(['hidden' => $ref])>
    @csrf
    <x-desk.intro :title="'Get started with '.$title" text="Takes about 2 minutes. We reply within one business day, then book a short call to plan the work." />
    <input type="text" name="website_hp" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
    <input type="hidden" name="diagnosis" value="{{ old('diagnosis') }}">

    {{-- Wide screens: project questions on the left, details and contact on the right. --}}
    <div class="grid gap-x-10 gap-y-5 lg:grid-cols-2">
        <div class="grid content-start gap-5 sm:grid-cols-2">
            <x-desk.section-label :number="1">Your project</x-desk.section-label>
            @foreach ($guide['fields'] as $i => $field)
                @php
                    $name = $field['name'];
                    $required = $field['required'] ?? false;
                @endphp
                <div @class(['sm:col-span-2' => $fullRows[$i]])>
                    @if ($field['type'] === 'chips')
                        <fieldset class="min-w-0">
                            <legend class="mb-2 text-sm font-medium">
                                {{ $field['label'] }}
                                @isset ($field['hint'])<span class="font-normal text-slate-400">({{ strtolower($field['hint']) }})</span>@endisset
                            </legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($field['options'] as $option)
                                    <label class="cursor-pointer">
                                        <input type="checkbox" name="{{ $name }}[]" value="{{ $option }}" class="peer sr-only" @checked(in_array($option, (array) old($name), true))>
                                        <span class="inline-flex items-center rounded-full border border-slate-200 px-3.5 py-2 text-sm text-slate-700 transition peer-checked:border-brand-700 peer-checked:bg-brand-700 peer-checked:text-white peer-focus-visible:ring-4 peer-focus-visible:ring-brand-100 hover:border-brand-600">{{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @else
                        <label for="f-{{ $name }}" class="mb-1.5 block text-sm font-medium">
                            {{ $field['label'] }}
                            @unless ($required)<span class="font-normal text-slate-400">(optional)</span>@endunless
                        </label>
                        @if ($field['type'] === 'select')
                            <select id="f-{{ $name }}" name="{{ $name }}" class="field-input" aria-describedby="{{ $name }}-error" @required($required)>
                                <option value="" @disabled($required) @selected(! old($name))>Choose…</option>
                                @foreach ($field['options'] as $option)
                                    <option @selected($option === old($name))>{{ $option }}</option>
                                @endforeach
                            </select>
                        @else
                            <input id="f-{{ $name }}" name="{{ $name }}" value="{{ old($name) }}" placeholder="{{ $field['placeholder'] ?? '' }}" class="field-input" aria-describedby="{{ $name }}-error" @required($required)>
                        @endif
                        <p id="{{ $name }}-error" data-error="{{ $name }}" class="mt-1.5 text-xs text-red-600 empty:hidden">{{ $errors->first($name) }}</p>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="grid content-start gap-5 max-sm:border-t max-sm:border-slate-100 max-sm:pt-6 sm:grid-cols-2 lg:border-l lg:border-slate-100 lg:pl-10">
            <x-desk.section-label :number="2">Your details</x-desk.section-label>
            <div id="attachment" @class(['rounded-xl border border-brand-100 bg-brand-50 p-4 sm:col-span-2', 'hidden' => ! old('diagnosis')])>
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-bold text-brand-800">Attached to your request</p>
                    <button type="button" class="text-xs font-semibold text-slate-500 hover:text-red-600">Remove</button>
                </div>
                <p data-text class="mt-2 max-h-32 overflow-y-auto whitespace-pre-line text-xs leading-relaxed text-slate-600">{{ old('diagnosis') }}</p>
            </div>

            @foreach ([
                ['name', 'Name', 'text', 'name', 'Jane Smith', true],
                ['email', 'Work email', 'email', 'email', 'jane@company.com', true],
                ['company', 'Company', 'text', 'organization', '', false],
                ['phone', 'Phone', 'tel', 'tel', '', false],
            ] as [$name, $label, $type, $autocomplete, $placeholder, $required])
                <div>
                    <label for="{{ $name }}" class="mb-1.5 block text-sm font-medium">
                        {{ $label }}
                        @unless ($required)<span class="font-normal text-slate-400">(optional)</span>@endunless
                    </label>
                    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" value="{{ old($name) }}" placeholder="{{ $placeholder }}" class="field-input" aria-describedby="{{ $name }}-error" @required($required)>
                    <p id="{{ $name }}-error" data-error="{{ $name }}" class="mt-1.5 text-xs text-red-600 empty:hidden">{{ $errors->first($name) }}</p>
                </div>
            @endforeach

            <div class="sm:col-span-2">
                <label for="details" class="mb-1.5 block text-sm font-medium">Tell us more <span class="font-normal text-slate-400">(optional)</span></label>
                <textarea id="details" name="details" rows="3" placeholder="{{ $guide['details_prompt'] }}" class="field-input" aria-describedby="details-error">{{ old('details') }}</textarea>
                <p id="details-error" data-error="details" class="mt-1.5 text-xs text-red-600 empty:hidden">{{ $errors->first('details') }}</p>
            </div>

            <p data-form-error role="alert" class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 empty:hidden sm:col-span-2">{{ session('form_error') }}</p>
            <div class="flex flex-col gap-3 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-1.5">
                    <p class="text-xs text-slate-500">We only use these details to reply about this request. You get a quote before any work starts.</p>
                    <x-accepts-paypal text="Approved quotes can be paid by PayPal or any major card" />
                </div>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-md bg-brand-700 px-7 py-3.5 text-sm font-bold uppercase tracking-wider text-white transition hover:bg-brand-800 focus:outline-none focus:ring-4 focus:ring-brand-100 disabled:opacity-60">
                    <x-icon name="send" />
                    <span data-label>Send request</span>
                </button>
            </div>
        </div>
    </div>
</form>
