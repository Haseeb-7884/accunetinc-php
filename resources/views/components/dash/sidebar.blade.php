@props(['area'])

<div class="flex h-full min-h-0 flex-col border-r border-white/5 bg-brand-950">
    <div class="flex shrink-0 items-center border-b border-white/[0.07] py-3.5 pr-14 pl-5 lg:h-16 lg:py-0 lg:pr-5">
        <a href="{{ $area->home() }}" aria-label="Accunet {{ $area->name() }} home" class="flex min-w-0 flex-col items-start gap-1.5 lg:flex-row lg:items-center lg:gap-2.5">
            <x-logo size="sm" />
            <span class="rounded-md bg-gold-400/15 px-1.5 py-0.5 text-[10px] font-bold tracking-wider text-gold-400 uppercase ring-1 ring-gold-400/30">{{ $area->name() }}</span>
        </a>
    </div>

    <nav class="flex-1 overflow-y-auto [scrollbar-color:rgba(255,255,255,0.2)_transparent] [scrollbar-width:thin] px-3 py-5" aria-label="{{ $area->name() }} menu">
        @foreach ($area->menu() as $group => $items)
            <div @class(['mt-6' => ! $loop->first])>
                <p class="mb-2 px-3 text-[11px] font-semibold tracking-[0.12em] text-slate-500 uppercase">{{ $group }}</p>
                <ul class="space-y-0.5">
                    @foreach ($items as $item)
                        @php $current = $area->isCurrent($item['href']); @endphp
                        <li>
                            <a href="{{ $item['href'] }}" title="{{ $item['hint'] }}" @if ($current) aria-current="page" @endif class="relative flex h-10 items-center gap-3 rounded-lg px-3 text-sm font-medium transition-colors {{ $current ? 'bg-white/[0.08] text-white' : 'text-slate-400 hover:bg-white/[0.04] hover:text-white' }}">
                                @if ($current)
                                    <span class="absolute top-2 bottom-2 left-0 w-[3px] rounded-r-full bg-gold-400" aria-hidden="true"></span>
                                @endif
                                <x-dash.icon :name="$item['icon']" :class="$current ? 'text-gold-400' : ''" />
                                <span class="flex-1 truncate">{{ $item['label'] }}</span>
                                @if ($item['badge'] ?? 0)
                                    <span class="min-w-5 rounded-md bg-gold-500/90 px-1.5 text-center text-[11px] leading-5 font-bold text-brand-950">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    <div class="shrink-0 border-t border-white/[0.07] px-3 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
        <div class="flex items-center gap-3 rounded-lg px-2 py-1.5">
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-gold-400 text-sm font-bold text-brand-950 uppercase">{{ Str::substr($area->userName(), 0, 1) }}</span>
            <div class="min-w-0 flex-1 leading-tight">
                <p class="truncate text-sm font-semibold text-white">{{ $area->userName() }}</p>
                <p class="truncate text-xs text-slate-500" title="{{ $area->user->email }}">{{ $area->name() }} account</p>
            </div>
        </div>
    </div>
</div>
