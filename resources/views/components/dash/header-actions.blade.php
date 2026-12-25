{{-- Right side of the top bar: website link, bell and account menu. --}}
@props(['area', 'notices'])

@php
    $button = 'inline-flex h-9 items-center gap-2 rounded-lg px-2.5 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-ink';
    $menu = 'fixed inset-x-3 top-[4.5rem] z-40 overflow-hidden rounded-xl bg-white shadow-2xl ring-1 shadow-brand-950/15 ring-slate-200 sm:absolute sm:inset-x-auto sm:top-auto sm:right-0 sm:mt-2';
    $dots = ['blue' => 'bg-sky-500', 'gold' => 'bg-gold-500', 'green' => 'bg-green-500', 'red' => 'bg-red-500'];
@endphp

<div class="flex items-center gap-1 sm:gap-1.5">
    @if ($area->user->isAdmin())
        <a href="/admin/system" class="{{ $button }}"><x-dash.icon name="server" size="17" /><span class="hidden lg:inline">Site management</span></a>
    @endif
    <a href="/" class="{{ $button }}"><x-dash.icon name="site" size="17" /><span class="hidden lg:inline">Website</span></a>
    <span class="mx-1 hidden h-6 w-px bg-slate-200 sm:block" aria-hidden="true"></span>

    <details data-menu data-bell class="relative">
        <summary aria-label="Notifications" class="relative grid h-9 w-9 list-none place-items-center rounded-lg text-slate-500 transition-colors hover:bg-slate-100 hover:text-ink [&::-webkit-details-marker]:hidden">
            <x-dash.icon name="bell" size="20" />
            <span data-unread hidden class="absolute top-1 right-1 grid h-4 min-w-4 place-items-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white ring-2 ring-white"></span>
        </summary>
        <div class="{{ $menu }} sm:w-[22rem]">
            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                <p class="font-bold">Notifications</p>
                <span class="text-xs text-slate-400">{{ $notices->count() }} recent</span>
            </div>
            @if ($notices->isNotEmpty())
                <ul class="max-h-[60dvh] divide-y divide-slate-100 overflow-y-auto sm:max-h-96">
                    @foreach ($notices as $notice)
                        <li>
                            <a href="{{ $notice->href }}" data-at="{{ $notice->at->toIso8601ZuluString() }}" class="group flex gap-3 px-4 py-3 transition hover:bg-slate-50">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $dots[$notice->tone] }}" aria-hidden="true"></span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center gap-2">
                                        <span class="truncate text-sm font-semibold">{{ $notice->title }}</span>
                                        <span class="hidden rounded bg-sky-500/10 px-1 text-[10px] font-bold text-sky-600 group-data-new:inline">NEW</span>
                                    </span>
                                    <span class="block truncate text-xs text-slate-500">{{ $notice->text }}</span>
                                </span>
                                <span class="shrink-0 text-[11px] text-slate-400">{{ App\Support\Dates::ago($notice->at) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="px-4 py-10 text-center text-sm text-slate-500">You're all caught up.</p>
            @endif
        </div>
    </details>

    <details data-menu class="relative">
        <summary aria-label="Account menu" class="flex h-9 list-none items-center gap-2 rounded-lg pr-1.5 pl-1 transition-colors hover:bg-slate-100 [&::-webkit-details-marker]:hidden">
            <span class="grid h-7 w-7 place-items-center rounded-full bg-gold-400 text-xs font-bold text-brand-950 uppercase">{{ Str::substr($area->userName(), 0, 1) }}</span>
            <span class="hidden max-w-32 truncate text-sm font-medium text-ink md:block">{{ $area->userName() }}</span>
            <svg class="hidden text-slate-400 md:block" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M6 9l6 6 6-6" /></svg>
        </summary>
        <div class="{{ $menu }} sm:w-64">
            <div class="border-b border-slate-100 px-4 py-3">
                <p class="truncate text-sm font-bold">{{ $area->userName() }}</p>
                <p class="truncate text-xs text-slate-500">{{ $area->name() }} · {{ $area->user->email }}</p>
            </div>
            <div class="p-1.5">
                <button type="button" data-open="change-password" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-semibold text-slate-700 hover:bg-slate-50"><x-dash.icon name="lock" size="17" />Change password</button>
                <a href="/" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 md:hidden"><x-dash.icon name="site" size="17" />View website</a>
                <button type="submit" form="logout" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-semibold text-red-600 hover:bg-red-50"><x-dash.icon name="logout" size="17" />Log out</button>
            </div>
        </div>
    </details>

    <form id="logout" method="post" action="{{ route('logout') }}" class="hidden sm:block">
        @csrf
        <button type="submit" class="ml-1 inline-flex h-9 items-center gap-2 rounded-lg bg-red-600 px-3.5 text-sm font-semibold text-white shadow-sm shadow-red-600/20 transition-all duration-200 hover:-translate-y-px hover:bg-red-700 hover:shadow-md hover:shadow-red-600/30 active:translate-y-0"><x-dash.icon name="logout" size="16" />Log out</button>
    </form>
</div>
