@php
    use App\Models\Vendor;

    $ref = session('form_ref');
    $steps = [
        'Apply' => 'Tell us about your company and products. We review every application.',
        'Get approved' => 'You receive an email invite to set your password and open your vendor dashboard.',
        'Add products' => 'Upload products with images, prices and your product page link.',
        'Earn sales' => 'We share your products through tracked links. You see every click and report each sale.',
    ];
    $perks = [
        'Pay only for real sales, never for listings',
        'Live dashboard with clicks, sales and commission',
        'Recommended by a trusted IT support team',
        'Automatic sale reporting with a postback link',
    ];
@endphp

<x-layouts.app
    title="Become a Vendor Partner"
    description="List your IT products with Accunet Inc. We recommend them to our customers through tracked partner links and you pay commission only on real sales."
>
    <main id="main" class="flex-1 bg-brand-50/60">
        <x-page-hero
            eyebrow="Vendor partners"
            title="Sell your IT products through Accunet"
            text="We recommend tools our customers actually need. Join as a vendor, list your products and pay commission only when we send you a sale."
            :crumbs="['Home' => '/', 'Partners' => null]"
        >
            <div class="animate-fade-up mt-8 flex flex-wrap gap-3">
                <a href="#apply" class="rounded-md bg-gold-500 px-6 py-3.5 text-sm font-bold uppercase tracking-wider text-brand-900 hover:bg-gold-400">Apply now</a>
                <a href="/login" class="rounded-md border border-white/40 px-6 py-3.5 text-sm font-bold uppercase tracking-wider text-white hover:border-white">Vendor login</a>
            </div>
        </x-page-hero>

        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-6 sm:py-20 lg:px-8">
            <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as $title => $text)
                    <li data-reveal class="rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                        <span class="grid h-9 w-9 place-items-center rounded-full bg-gold-500 text-sm font-extrabold text-brand-900">{{ $loop->iteration }}</span>
                        <h2 class="mt-4 font-bold">{{ $title }}</h2>
                        <p class="mt-1 text-sm text-slate-600">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>

            <div class="mt-14 grid gap-10 lg:grid-cols-[1fr_360px]">
                {{-- resources/js/site/partners.js sends the form without reloading the page. --}}
                <div id="apply" class="scroll-mt-28">
                    <x-form.success title="Application received" id="application-sent" :class="$ref ? '' : 'hidden'">
                        <p>
                            Thanks! Your application <span data-value class="font-mono font-bold text-brand-700">{{ $ref }}</span> is with our partnerships team. Once approved, you'll
                            get an email invite to set your password and open your vendor dashboard.
                        </p>
                    </x-form.success>

                    <form id="application" method="post" action="{{ route('partners.store', absolute: false) }}" novalidate @class(['rounded-2xl bg-white p-6 shadow-xl shadow-brand-950/10 ring-1 ring-slate-200 sm:p-10', 'hidden' => $ref])>
                        @csrf
                        <h2 class="text-xl font-bold sm:text-2xl">Apply to become a vendor partner</h2>
                        <p class="mt-1 text-sm text-slate-500">Takes about two minutes. Fields marked * are required.</p>
                        <div class="mt-8 grid gap-5 sm:grid-cols-2">
                            <x-form.field name="company" label="Company name *">
                                <x-form.input name="company" autocomplete="organization" />
                            </x-form.field>
                            <x-form.field name="contact_name" label="Your name *">
                                <x-form.input name="contact_name" autocomplete="name" />
                            </x-form.field>
                            <x-form.field name="email" label="Work email *">
                                <x-form.input name="email" type="email" autocomplete="email" />
                            </x-form.field>
                            <x-form.field name="phone" label="Phone">
                                <x-form.input name="phone" type="tel" autocomplete="tel" />
                            </x-form.field>
                            <x-form.field name="website" label="Website *">
                                <x-form.input name="website" type="url" placeholder="https://" />
                            </x-form.field>
                            <x-form.field name="category" label="Product category">
                                <select id="category" name="category" class="field-input" aria-describedby="category-error">
                                    @foreach (Vendor::CATEGORIES as $category)
                                        <option @selected($category === old('category'))>{{ $category }}</option>
                                    @endforeach
                                </select>
                            </x-form.field>
                            <x-form.field name="description" label="What do you sell?" class="sm:col-span-2">
                                <textarea id="description" name="description" rows="4" placeholder="Tell us about your products and who they're for." class="field-input" aria-describedby="description-error">{{ old('description') }}</textarea>
                            </x-form.field>
                            <label class="flex items-start gap-3 text-sm sm:col-span-2">
                                <input type="checkbox" name="agree" value="1" class="mt-0.5 h-4 w-4 accent-brand-700" aria-describedby="agree-error" @checked(old('agree'))>
                                <span>
                                    I agree to the partner terms: Accunet earns a commission on sales made through its links, and I'll report those sales honestly.
                                    <span id="agree-error" data-error="agree" class="block text-xs text-red-600 empty:hidden">{{ $errors->first('agree') }}</span>
                                </span>
                            </label>
                        </div>
                        <x-form.honeypot />
                        <div class="mt-6"><x-form.alert /></div>
                        <button type="submit" class="mt-6 inline-flex w-full items-center justify-center gap-1.5 rounded-md bg-brand-700 px-6 py-4 text-sm font-bold uppercase tracking-wider text-white transition hover:bg-brand-800 disabled:opacity-60">
                            <x-icon name="send" />
                            <span data-label>Submit application</span>
                        </button>
                    </form>
                </div>

                <aside class="h-fit rounded-2xl bg-brand-800 p-6 text-white">
                    <h2 class="font-bold">Why partner with us</h2>
                    <ul class="mt-5 space-y-3 text-sm text-white/85">
                        @foreach ($perks as $perk)
                            <li class="flex gap-3"><span class="text-gold-400" aria-hidden="true">✓</span>{{ $perk }}</li>
                        @endforeach
                    </ul>
                    <p class="mt-6 border-t border-white/15 pt-5 text-xs text-white/60">
                        How tracking works: each product gets its own Accunet link. When a visitor clicks it, we record the click and send them to your page with a
                        click ID. Report the sale with that ID and the commission appears in both dashboards.
                    </p>
                </aside>
            </div>
        </div>
    </main>
</x-layouts.app>
