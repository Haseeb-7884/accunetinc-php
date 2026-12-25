{{-- Contact form. resources/js/site/contact-form.js sends it without reloading the page;
     without JavaScript it posts normally and comes back here. --}}
@php
    $options = $services->pluck('title')->push('Remote IT support', 'Careers')->unique();
    // "Get started" links can pre-select the service (?service=...).
    $selected = old('service', request()->query('service'));
    $ref = session('form_ref');
@endphp

<div id="contact-sent" @class(['h-full flex-col items-center justify-center rounded-3xl bg-white p-10 text-center shadow-2xl shadow-brand-950/20', $ref ? 'flex' : 'hidden'])>
    <div class="grid h-14 w-14 place-items-center rounded-full bg-green-100 text-2xl text-green-600">✓</div>
    <h3 class="mt-5 text-xl font-bold">Thanks, we got your message</h3>
    <p class="mt-2 text-sm text-slate-600">
        Your reference is <span id="contact-ref" class="font-mono font-bold text-brand-700">{{ $ref }}</span>. We'll reply within one business day.
    </p>
    <a href="/#contact" id="contact-again" class="mt-6 text-sm font-semibold text-brand-700 hover:underline">Write another message</a>
</div>

<form id="contact-form" method="post" action="{{ route('contact.store', absolute: false) }}" novalidate @class(['rounded-2xl bg-white p-6 shadow-2xl shadow-brand-950/20 sm:p-10', 'hidden' => $ref])>
    @csrf
    <h3 class="text-2xl font-bold">Say hello</h3>
    <p class="mt-1 text-sm text-slate-500">Tell us about your project and we'll get back to you.</p>

    <div class="mt-8 grid gap-5 sm:grid-cols-2">
        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium">Name</label>
            <input id="name" name="name" autocomplete="name" placeholder="Jane Smith" value="{{ old('name') }}" class="field-input" aria-describedby="name-error">
            <p id="name-error" data-error="name" class="mt-1.5 text-xs text-red-600 empty:hidden">{{ $errors->first('name') }}</p>
        </div>
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" placeholder="jane@company.com" value="{{ old('email') }}" class="field-input" aria-describedby="email-error">
            <p id="email-error" data-error="email" class="mt-1.5 text-xs text-red-600 empty:hidden">{{ $errors->first('email') }}</p>
        </div>
        <div class="sm:col-span-2">
            <label for="service" class="mb-1.5 block text-sm font-medium">I'm interested in</label>
            <select id="service" name="service" class="field-input">
                <option value="">Choose a service (optional)</option>
                @foreach ($options as $option)
                    <option @selected($option === $selected)>{{ $option }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <label for="message" class="mb-1.5 block text-sm font-medium">Message</label>
            <textarea id="message" name="message" rows="5" placeholder="What are you looking to build?" class="field-input" aria-describedby="message-error">{{ old('message') }}</textarea>
            <p id="message-error" data-error="message" class="mt-1.5 text-xs text-red-600 empty:hidden">{{ $errors->first('message') }}</p>
        </div>
    </div>

    <input type="text" name="website_hp" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
    <p data-form-error role="alert" class="mt-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 empty:hidden">{{ session('form_error') }}</p>
    <button type="submit" class="mt-8 inline-flex w-full items-center justify-center gap-1.5 rounded-md bg-brand-700 px-6 py-4 text-sm font-bold uppercase tracking-wider text-white transition hover:bg-brand-800 focus:outline-none focus:ring-4 focus:ring-brand-100 disabled:opacity-60">
        <x-icon name="send" />
        <span data-label>Send message</span>
    </button>
</form>
