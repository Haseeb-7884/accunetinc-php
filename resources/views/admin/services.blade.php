@use('App\Http\Requests\Dashboard\ServiceRequest')
@use('App\Support\Dates')

<x-dashboard-layout title="Services">
    <div class="space-y-6">
        <x-dash.page-title title="Services" text="Manage the services shown on the website and track the enquiries each one brings in."><x-dash.add>Add service</x-dash.add></x-dash.page-title>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-dash.stat icon="box" label="Live services" :value="$services->where('active', true)->count()" hint="{{ $services->count() }} in total" />
            <x-dash.stat icon="mail" label="Enquiries" :value="$services->sum(fn ($s) => $s->enquiries->count())" hint="All time, from the contact form" />
            <x-dash.stat tone="blue" icon="chart" label="Last 30 days" :value="$services->sum(fn ($s) => $s->recent->count())" hint="New enquiries" />
            <x-dash.stat tone="gold" icon="review" label="Most requested" :value="$top?->title ?? 'None'" :hint="$top ? $top->recent->count().' enquiries this month' : 'No enquiries yet'" />
        </div>

        @if ($services->isNotEmpty())
            <x-dash.panel title="Website services">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-left text-xs font-semibold tracking-wider text-slate-500 uppercase">
                                <th class="px-5 py-3">Service</th>
                                <th class="px-3 py-3">Live</th>
                                <th class="px-3 py-3 text-right">Enquiries</th>
                                <th class="px-3 py-3 text-right">30 days</th>
                                <th class="px-3 py-3 text-right">Open</th>
                                <th class="px-3 py-3 text-right">Last</th>
                                <th class="px-5 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($services as $service)
                                @php $open = $service->enquiries->filter(fn ($e) => in_array($e->status->value, ['new', 'approved', 'in_progress', 'waiting']))->count(); @endphp
                                <tr class="align-middle hover:bg-slate-50/60">
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-3">
                                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg {{ $service->active ? 'bg-brand-700 text-gold-500' : 'bg-slate-100 text-slate-400' }}"><x-service-icon :name="$service->icon" size="20" /></span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-ink">{{ $service->title }}</p>
                                                <p class="max-w-md truncate text-xs text-slate-500">{{ $service->summary }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3">
                                        <x-dash.switch :action="route('admin.services.toggle', $service)" :on="$service->active" label="Show {{ $service->title }} on the website" />
                                    </td>
                                    <td class="px-3 py-3 text-right font-semibold">{{ $service->enquiries->count() }}</td>
                                    <td class="px-3 py-3 text-right">
                                        @if ($service->recent->isNotEmpty())
                                            <span class="font-semibold text-brand-700">+{{ $service->recent->count() }}</span>
                                        @else
                                            <span class="text-slate-400">0</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-right">
                                        @if ($open)
                                            <a href="{{ route('admin.inbox', ['type' => 'contact', 'q' => $service->title]) }}" class="font-semibold text-gold-600 hover:underline">{{ $open }} open</a>
                                        @else
                                            <span class="text-slate-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-right text-xs text-slate-500">{{ $service->enquiries->isEmpty() ? 'Never' : Dates::ago($service->enquiries->first()->created_at) }}</td>
                                    <td class="px-5 py-3">
                                        <x-dash.row-actions :item="$service" :delete="route('admin.services.destroy', $service)" :title="$service->title" text="It will be removed from the website. Past enquiries stay in your inbox." />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-dash.panel>
        @else
            <x-dash.panel><x-dash.empty title="No services yet" text="Add your first service to show it on the website." /></x-dash.panel>
        @endif
    </div>

    @if ($editing)
        <x-dash.modal :title="$editing->exists ? 'Edit '.$editing->title : 'Add a service'" text="Shown in the Services section of the home page and in the contact form." :close="route('admin.services')">
            <form id="service-form" method="post" action="{{ $editing->exists ? route('admin.services.update', $editing) : route('admin.services.store') }}" data-ajax data-failed="Couldn't save service" novalidate class="grid gap-5 lg:grid-cols-[1fr_1fr_260px]">
                @csrf
                @method($editing->exists ? 'put' : 'post')
                <div class="space-y-4">
                    <x-dash.field name="title" label="Service name *" :value="$editing->title" placeholder="Managed IT Support" />
                    <x-dash.textarea name="summary" label="Short description *" :value="$editing->summary" placeholder="One or two sentences about what you offer" />
                    <x-dash.textarea name="points" label="Key points (one per line, up to 6)" :value="$editing->points" rows="3" placeholder="24/7 monitoring&#10;On-site visits" />
                </div>
                <div class="space-y-4">
                    <fieldset>
                        <legend class="dash-label">Icon</legend>
                        <div class="grid grid-cols-5 gap-2">
                            @foreach (ServiceRequest::ICONS as $icon)
                                <label class="grid aspect-square place-items-center rounded-lg bg-white text-slate-500 ring-1 ring-slate-200 transition has-checked:bg-brand-700 has-checked:text-gold-400 has-checked:ring-brand-700 has-focus-visible:outline-2 not-has-checked:hover:text-brand-700 not-has-checked:hover:ring-brand-600">
                                    <input type="radio" name="icon" value="{{ $icon }}" @checked($icon === $editing->icon) aria-label="{{ $icon }}" class="sr-only">
                                    <x-service-icon :name="$icon" size="20" />
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-dash.field name="price_label" label="Price label" :value="$editing->price_label" placeholder="From $49/mo" />
                        <x-dash.field name="cta_label" label="Button text" :value="$editing->cta_label" placeholder="Get started" />
                    </div>
                    <x-dash.field name="cta_url" label="Button link" :value="$editing->cta_url" placeholder="Leave blank to open the contact form" />
                </div>
                <div class="space-y-4 rounded-xl bg-slate-50 p-4 ring-1 ring-slate-100">
                    <div>
                        <x-dash.field name="sort" label="Display order" :value="$editing->sort" inputmode="numeric" />
                        <p class="mt-1 text-xs text-slate-500">Lower numbers show first.</p>
                    </div>
                    <x-dash.check name="active" :checked="$editing->active" label="Show on website" text="Turn off to hide it without deleting." />
                    <div class="rounded-lg bg-white p-3 ring-1 ring-slate-200">
                        <p class="text-xs font-semibold text-slate-500">Preview</p>
                        <div class="mt-2 flex items-center gap-3">
                            <span data-icon-preview class="grid h-10 w-10 place-items-center rounded-lg bg-brand-700 text-gold-500"><x-service-icon :name="$editing->icon" size="20" /></span>
                            <span class="text-sm font-bold">{{ $editing->title ?? 'Your service' }}</span>
                        </div>
                    </div>
                </div>
            </form>
            <x-slot:footer><button type="submit" form="service-form" class="btn-primary"><x-icon name="check" />{{ $editing->exists ? 'Save changes' : 'Add service' }}</button></x-slot:footer>
        </x-dash.modal>
    @endif
</x-dashboard-layout>
