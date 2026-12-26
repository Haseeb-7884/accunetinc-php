@use('App\Models\Vendor')
@use('App\Support\{Dates, Money}')

<x-dashboard-layout title="Vendors">
    <div class="space-y-6">
        <x-dash.page-title title="Vendors" text="Review partner applications, set commission rates and manage vendor access."><x-dash.add>Add vendor</x-dash.add></x-dash.page-title>
        <x-dash.tabs param="status" :items="$statuses" :active="$status" :counts="$counts" />

        @php $firstPending = $vendors->firstWhere('status', 'pending'); @endphp
        <div class="space-y-3">
            @forelse ($vendors as $vendor)
                <x-dash.panel class="has-[details[open]]:ring-brand-600/40">
                    <details id="vendor-{{ $vendor->id }}" name="vendor" class="group" @if ($vendor->is($firstPending)) open @endif>
                        <summary class="flex w-full list-none items-center gap-4 px-5 py-4 text-left [&::-webkit-details-marker]:hidden">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 font-extrabold text-brand-700">{{ Str::upper(Str::substr($vendor->company, 0, 1)) }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-bold">{{ $vendor->company }}</span>
                                <span class="block truncate text-xs text-slate-500">{{ $vendor->contact_name }} · {{ $vendor->email }}</span>
                            </span>
                            <span class="hidden text-right text-xs text-slate-500 md:block">
                                <span class="block font-semibold text-ink">{{ $vendor->products_count }} products</span>
                                {{ Money::format($vendor->commission_total) }} commission
                            </span>
                            <x-dash.badge :value="$vendor->status" />
                            <svg class="shrink-0 text-slate-400 transition group-open:rotate-180" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
                        </summary>

                        <div class="grid gap-6 border-t border-slate-100 px-5 py-5 lg:grid-cols-2">
                            <dl class="grid grid-cols-[100px_1fr] gap-x-3 gap-y-2 text-sm">
                                <dt class="text-slate-500">Website</dt>
                                <dd>
                                    @if ($vendor->website)
                                        <a href="{{ $vendor->website }}" target="_blank" rel="noopener noreferrer" class="font-medium break-all text-brand-700 hover:underline">{{ $vendor->website }}</a>
                                    @else
                                        Not given
                                    @endif
                                </dd>
                                <dt class="text-slate-500">Category</dt>
                                <dd>{{ $vendor->category ?? 'Not given' }}</dd>
                                <dt class="text-slate-500">Phone</dt>
                                <dd>{{ $vendor->phone ?? 'Not given' }}</dd>
                                <dt class="text-slate-500">Applied</dt>
                                <dd>{{ Dates::short($vendor->created_at) }}</dd>
                                <dt class="text-slate-500">Account</dt>
                                <dd>{{ $vendor->user_id ? 'Invited / active' : 'Not invited yet' }}</dd>
                                @if ($vendor->description)
                                    <dt class="text-slate-500">About</dt>
                                    <dd class="whitespace-pre-wrap text-slate-700">{{ $vendor->description }}</dd>
                                @endif
                            </dl>

                            <div class="space-y-3 rounded-xl bg-slate-50 p-4">
                                <form id="terms-{{ $vendor->id }}" method="post" action="{{ $vendor->isApproved() ? route('admin.vendors.terms', $vendor) : route('admin.vendors.approve', $vendor) }}" data-ajax class="space-y-3">
                                    @csrf
                                    @method($vendor->isApproved() ? 'patch' : 'post')
                                    <label class="block text-xs font-semibold text-slate-500">
                                        Commission rate (%)
                                        <input name="commission_rate" type="number" min="0" max="{{ Vendor::MAX_COMMISSION }}" step="any" value="{{ (float) $vendor->commission_rate }}" class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-ink">
                                    </label>
                                    <x-dash.error name="commission_rate" />
                                    <label class="block text-xs font-semibold text-slate-500">
                                        Internal notes
                                        <textarea name="admin_notes" rows="2" class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-ink">{{ $vendor->admin_notes }}</textarea>
                                    </label>
                                </form>
                                <div class="flex flex-wrap gap-2 pt-1">
                                    @if ($vendor->isApproved())
                                        <button type="submit" form="terms-{{ $vendor->id }}" class="btn rounded-md bg-brand-700 px-4 py-2 text-sm font-bold text-white hover:bg-brand-800"><x-icon name="check" />Save terms</button>
                                        <x-dash.action
                                            :action="route('admin.vendors.status', $vendor)" :values="['status' => 'suspended']" class="rounded-md border border-red-200 px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-50"
                                            :confirm="['title' => 'Suspend '.$vendor->company.'?', 'text' => 'Their live products will be hidden from the Deals page until you approve them again.', 'yes' => 'Suspend', 'danger' => true]"
                                        ><x-icon name="pause" />Suspend</x-dash.action>
                                    @else
                                        <button type="submit" form="terms-{{ $vendor->id }}" class="btn rounded-md bg-green-600 px-4 py-2 text-sm font-bold text-white hover:bg-green-700"><x-icon name="approve" />{{ $vendor->status === 'pending' ? 'Approve & invite' : 'Re-approve' }}</button>
                                    @endif
                                    @if ($vendor->status === 'pending')
                                        <x-dash.action :action="route('admin.vendors.status', $vendor)" :values="['status' => 'rejected']" class="rounded-md border border-red-200 px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-50"><x-icon name="ban" />Reject</x-dash.action>
                                    @endif
                                </div>
                            </div>
                            <div class="border-t border-slate-100 pt-4 lg:col-span-2">
                                <x-dash.row-actions :item="$vendor" :delete="route('admin.vendors.destroy', $vendor)" :title="$vendor->company" text="Their login, products and clicks are removed for good. Vendors with reported sales can only be suspended." />
                            </div>
                        </div>
                    </details>
                </x-dash.panel>
            @empty
                <x-dash.panel><x-dash.empty title="No vendors here" text="Applications from the Partners page appear here for review." /></x-dash.panel>
            @endforelse
        </div>
    </div>

    @if ($editing)
        <x-dash.modal :title="$editing->exists ? 'Edit '.$editing->company : 'Add a vendor'" :text="$editing->exists ? 'The email is also what they sign in with.' : 'Register a partner directly. Approving sends them an email invite to set their password.'" :close="route('admin.vendors')">
            <form id="vendor-form" method="post" action="{{ $editing->exists ? route('admin.vendors.update', $editing) : route('admin.vendors.store') }}" data-ajax data-failed="Couldn't save vendor" novalidate class="grid gap-x-5 gap-y-4 lg:grid-cols-3">
                @csrf
                @method($editing->exists ? 'put' : 'post')
                <div class="grid gap-4 sm:grid-cols-2 lg:col-span-2">
                    <x-dash.field name="company" label="Company name *" :value="$editing->company" placeholder="TechParts Co" />
                    <x-dash.field name="contact_name" label="Contact person *" :value="$editing->contact_name" placeholder="Jane Smith" />
                    <x-dash.field name="email" label="Email *" type="email" :value="$editing->email" placeholder="partners@company.com" />
                    <x-dash.field name="phone" label="Phone" :value="$editing->phone" placeholder="+1 555 000 0000" />
                    <x-dash.field name="website" label="Website" :value="$editing->website" placeholder="https://company.com" />
                    <x-dash.field name="category" label="Category">
                        <select id="f-category" name="category" class="dash-input">
                            <option value="">Choose…</option>
                            @foreach (Vendor::CATEGORIES as $category)
                                <option @selected($category === $editing->category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </x-dash.field>
                    <x-dash.field name="description" label="What they sell" class="sm:col-span-2">
                        <textarea id="f-description" name="description" rows="3" class="dash-input h-auto py-2" placeholder="Short description of their products">{{ $editing->description }}</textarea>
                    </x-dash.field>
                </div>
                <div class="space-y-4 rounded-xl bg-slate-50 p-4 ring-1 ring-slate-100">
                    <p class="text-sm font-bold text-ink">Partnership terms</p>
                    <x-dash.field name="commission_rate" label="Commission rate *">
                        <div class="relative">
                            <input id="f-commission_rate" name="commission_rate" inputmode="decimal" value="{{ (float) $editing->commission_rate }}" class="dash-input pr-8">
                            <span class="absolute top-1/2 right-3 -translate-y-1/2 text-sm text-slate-400">%</span>
                        </div>
                    </x-dash.field>
                    <p class="-mt-3 text-xs text-slate-500">What the vendor pays you on each sale.</p>
                    @if (! $editing->exists)
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg bg-white p-3 ring-1 ring-slate-200">
                            <input type="checkbox" name="approve" value="1" checked class="mt-0.5 h-4 w-4 accent-brand-700">
                            <span class="text-sm">
                                <span class="block font-semibold">Approve now & send invite</span>
                                <span class="text-xs text-slate-500">They get an email to set a password and can add products right away.</span>
                            </span>
                        </label>
                    @endif
                </div>
            </form>
            <x-slot:footer><button type="submit" form="vendor-form" class="btn-primary"><x-icon :name="$editing->exists ? 'check' : 'plus'" />{{ $editing->exists ? 'Save changes' : 'Add vendor' }}</button></x-slot:footer>
        </x-dash.modal>
    @endif
</x-dashboard-layout>
