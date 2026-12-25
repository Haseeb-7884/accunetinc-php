@use('App\Support\Content')

<x-dashboard-layout title="Prices & details">
    <div class="space-y-6">
        <x-dash.page-title title="Prices & details" text="Change them here once. The pages, booking form, FAQs and chat assistant all follow." />

        <div class="grid gap-4 lg:grid-cols-3">
            @foreach ($plans as $plan)
                <x-dash.panel class="flex flex-col p-5">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="font-bold">{{ $plan->name }}</h2>
                        @if ($plan->featured)
                            <span class="rounded-full bg-gold-500/20 px-2 py-0.5 text-[11px] font-semibold whitespace-nowrap text-gold-600">Best value</span>
                        @endif
                    </div>
                    <p class="mt-2"><span class="text-3xl font-extrabold tracking-tight text-brand-700">{{ $plan->price }}</span> <span class="text-sm text-slate-500">{{ $plan->unit }}</span></p>
                    <p class="mt-2 flex-1 text-sm text-slate-500">{{ $plan->description }}</p>
                    <a href="?edit={{ $plan->id }}" data-swap class="btn mt-4 h-9 self-start rounded-lg border border-slate-200 px-3 text-xs font-bold text-slate-700 hover:bg-slate-50"><x-icon name="edit" />Edit price</a>
                </x-dash.panel>
            @endforeach
        </div>

        <form method="post" action="{{ route('admin.settings.update') }}" data-ajax data-failed="Couldn't save the details" novalidate class="space-y-6">
            @csrf
            @method('put')
            <x-dash.panel title="Company details">
                <div class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-4">
                    @php $fields = ['email' => 'Email', 'street' => 'Street', 'city' => 'City', 'region' => 'State', 'postal_code' => 'ZIP code', 'founded' => 'Founded in', 'maps_url' => 'Google Maps link', 'support_app_name' => 'Remote support app', 'support_app_url' => 'App download link', 'title' => 'Home page title in Google']; @endphp
                    @foreach ($fields as $name => $label)
                        <x-dash.field :name="$name" :label="$label" :value="Content::company($name)" class="{{ in_array($name, ['email', 'street', 'maps_url', 'title'], true) ? 'lg:col-span-2' : '' }}" />
                    @endforeach
                    <x-dash.textarea name="description" label="Home page description in Google" :value="Content::company('description')" rows="2" class="sm:col-span-2 lg:col-span-4" />
                </div>
            </x-dash.panel>

            <x-dash.panel title="Payment terms">
                <div class="grid gap-4 p-5 lg:grid-cols-3">
                    <x-dash.textarea name="pay_now_gets" label="Pay now: what they get (one per line)" :value="Content::company('pay_now_gets')" rows="6" />
                    <x-dash.textarea name="pay_later_gets" label="Pay later: what they get (one per line)" :value="Content::company('pay_later_gets')" rows="6" />
                    <x-dash.textarea name="pay_later_terms" label="Pay later: conditions (one per line)" :value="Content::company('pay_later_terms')" rows="6" />
                </div>
            </x-dash.panel>

            <div class="flex justify-end"><button type="submit" class="btn-primary"><x-icon name="check" />Save details</button></div>
        </form>
    </div>

    @if ($editing)
        <x-dash.modal :title="'Edit '.$editing->name" text="Bookings that were already made keep their old price." :close="route('admin.settings')" width="max-w-3xl">
            <form id="plan-form" method="post" action="{{ route('admin.settings.plan', $editing) }}" data-ajax data-failed="Couldn't save the price" novalidate class="grid gap-4 sm:grid-cols-2">
                @csrf
                @method('put')
                <x-dash.field name="name" label="Name *" :value="$editing->name" class="sm:col-span-2" />
                <x-dash.field name="amount" label="Price in USD *" :value="$editing->amount" inputmode="decimal" />
                <x-dash.field name="unit" label="Unit *" :value="$editing->unit" placeholder="per session" />
                <x-dash.field name="description" label="Short description *" :value="$editing->description" class="sm:col-span-2" />
                <x-dash.textarea name="features" label="What's included (one per line, up to 8)" :value="$editing->features" rows="5" class="sm:col-span-2" />
                <x-dash.field name="cta" label="Button text *" :value="$editing->cta" />
                <x-dash.check name="featured" :checked="$editing->featured" label="Best value" text="Highlighted on the home page." />
            </form>
            <x-slot:footer><button type="submit" form="plan-form" class="btn-primary"><x-icon name="check" />Save price</button></x-slot:footer>
        </x-dash.modal>
    @endif
</x-dashboard-layout>
