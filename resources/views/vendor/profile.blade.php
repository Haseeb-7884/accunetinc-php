@use('App\Models\Vendor')

<x-dashboard-layout title="Company profile">
    <div class="space-y-6">
        <x-dash.page-title title="Company profile" text="Shown to our team and used on your product listings." />
        <x-dash.panel class="max-w-3xl">
            <form method="post" action="{{ route('vendor.profile.update') }}" data-ajax data-failed="Couldn't save your profile" novalidate class="grid gap-5 p-6 sm:grid-cols-2">
                @csrf
                @method('put')
                <x-form.field name="company" label="Company name"><input id="company" name="company" value="{{ $vendor->company }}" class="field-input"></x-form.field>
                <x-form.field name="contact_name" label="Contact name"><input id="contact_name" name="contact_name" value="{{ $vendor->contact_name }}" class="field-input"></x-form.field>
                <x-form.field name="email" label="Email">
                    <input id="email" value="{{ $vendor->email }}" disabled class="field-input bg-slate-50 text-slate-500">
                    <p class="mt-1.5 text-xs text-slate-500">Contact us to change your login email.</p>
                </x-form.field>
                <x-form.field name="phone" label="Phone"><input id="phone" name="phone" value="{{ $vendor->phone }}" class="field-input"></x-form.field>
                <x-form.field name="website" label="Website"><input id="website" name="website" value="{{ $vendor->website }}" class="field-input"></x-form.field>
                <x-form.field name="category" label="Category">
                    <select id="category" name="category" class="field-input">
                        <option value="">Choose…</option>
                        @foreach (Vendor::CATEGORIES as $category)
                            <option @selected($category === $vendor->category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </x-form.field>
                <x-form.field name="description" label="About your company" class="sm:col-span-2"><textarea id="description" name="description" rows="4" class="field-input">{{ $vendor->description }}</textarea></x-form.field>
                <div class="flex flex-wrap items-center justify-between gap-3 sm:col-span-2">
                    <p class="text-sm text-slate-500">Commission rate: <strong class="text-ink">{{ (float) $vendor->commission_rate }}%</strong> (set by Accunet)</p>
                    <button type="submit" class="btn rounded-md bg-brand-700 px-6 py-3 text-sm font-bold text-white hover:bg-brand-800"><x-icon name="check" />Save profile</button>
                </div>
            </form>
        </x-dash.panel>
    </div>
</x-dashboard-layout>
