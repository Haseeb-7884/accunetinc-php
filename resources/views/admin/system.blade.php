@use('Illuminate\Support\Number')

@php
    $mediaOk = ! $media['error'];
    $usage = $media['usage'];
    $allOk = $mediaOk && collect($database)->every('ok');
    $percent = (float) ($usage['credits']['used_percent'] ?? 0);
@endphp

<x-dashboard-layout title="Site management">
    <div class="space-y-6">
        <x-dash.page-title title="Site management" text="Live status of the database and media services that power the website.">
            <a href="{{ route('admin.system') }}" data-swap class="btn-primary"><x-icon name="refresh" />Re-check status</a>
        </x-dash.page-title>

        <div class="flex items-center gap-3 rounded-xl px-5 py-4 ring-1 {{ $allOk ? 'bg-green-50 ring-green-200' : 'bg-amber-50 ring-amber-200' }}">
            <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $allOk ? 'bg-green-500' : 'bg-amber-500' }}" aria-hidden="true"></span>
            <p class="text-sm font-semibold text-ink">{{ $allOk ? 'All systems working normally.' : 'Something needs attention. See the details below.' }}</p>
        </div>

        <div class="grid items-start gap-6 xl:grid-cols-2">
            <x-dash.panel>
                <x-dash.service-status name="Database" text="Logins, form submissions, vendors and products" :ok="true" :latency="$latency"><x-dash.icon name="server" size="22" class="text-brand-700" /></x-dash.service-status>
                <div class="grid gap-6 p-5 md:grid-cols-5 xl:grid-cols-1 2xl:grid-cols-5">
                    <x-dash.settings :items="$database" class="md:col-span-2 xl:col-span-1 2xl:col-span-2" />
                    <div class="md:col-span-3 xl:col-span-1 2xl:col-span-3">
                        <p class="mb-3 text-xs font-semibold tracking-wider text-slate-500 uppercase">Tables</p>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($tables as $table)
                                <div class="rounded-xl p-3 ring-1 ring-slate-200">
                                    <div class="flex items-center justify-between">
                                        <p class="font-mono text-xs text-slate-500">{{ $table['name'] }}</p>
                                        <span class="h-2 w-2 rounded-full bg-green-500" aria-hidden="true"></span>
                                    </div>
                                    <p class="mt-1 text-lg font-bold">{{ number_format($table['rows']) }}</p>
                                    <p class="text-xs text-slate-400">rows</p>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 grid grid-cols-3 gap-3">
                            <x-dash.metric label="Logins" :value="$logins->sum()" />
                            <x-dash.metric label="Admins" :value="$logins['admin'] ?? 0" />
                            <x-dash.metric label="Vendors" :value="$logins['vendor'] ?? 0" />
                        </div>
                    </div>
                </div>
            </x-dash.panel>

            <x-dash.panel>
                <x-dash.service-status name="Cloudinary" text="Product images and media delivery" :ok="$mediaOk" :latency="$media['latency']" link="https://console.cloudinary.com/">
                    <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><path fill="#3448C5" d="M18.5 10.1A6.5 6.5 0 006.1 8.6 4.8 4.8 0 006.5 18h11.6a4 4 0 00.4-7.9z" /></svg>
                </x-dash.service-status>
                <div class="grid gap-6 p-5 md:grid-cols-5 xl:grid-cols-1 2xl:grid-cols-5">
                    <x-dash.settings :items="$mediaSettings" class="md:col-span-2 xl:col-span-1 2xl:col-span-2" />
                    <div class="md:col-span-3 xl:col-span-1 2xl:col-span-3">
                        @if ($mediaOk)
                            <div class="mb-4">
                                <div class="flex items-center justify-between text-sm">
                                    <p class="font-semibold">Monthly credits <span class="ml-1 rounded bg-brand-50 px-1.5 py-0.5 text-xs font-bold text-brand-700">{{ $usage['plan'] ?? '' }} plan</span></p>
                                    <p class="text-slate-500">{{ number_format((float) ($usage['credits']['usage'] ?? 0), 2) }} / {{ $usage['credits']['limit'] ?? 0 }} used</p>
                                </div>
                                <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full {{ $percent > 80 ? 'bg-red-500' : 'bg-brand-600' }}" style="width: {{ max(1, min(100, $percent)) }}%"></div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <x-dash.metric label="Images" :value="number_format($usage['resources'] ?? 0)" />
                                <x-dash.metric label="Storage" :value="Number::fileSize($usage['storage']['usage'] ?? 0, maxPrecision: 1)" />
                                <x-dash.metric label="Bandwidth" :value="Number::fileSize($usage['bandwidth']['usage'] ?? 0, maxPrecision: 1)" hint="this month" />
                                <x-dash.metric label="Transforms" :value="number_format($usage['transformations']['usage'] ?? 0)" />
                            </div>
                        @else
                            <p class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700">{{ $media['error'] }}</p>
                        @endif
                    </div>
                </div>
            </x-dash.panel>
        </div>

        @if ($mediaOk)
            <x-dash.panel title="Media library">
                <x-slot:action><span class="text-xs text-slate-500">Cloudinary folder: <span class="font-mono">{{ $folder }}</span></span></x-slot:action>
                @include('admin.media', ['images' => $media['images']])
            </x-dash.panel>
        @endif
    </div>
</x-dashboard-layout>
