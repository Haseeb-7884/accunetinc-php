{{-- Top of a panel on the "Site management" page: name, speed and whether it works. The slot is the logo. --}}
@props(['name', 'text', 'ok', 'latency' => 0, 'link' => null])

<div class="flex flex-wrap items-center gap-4 border-b border-slate-100 px-5 py-4">
    <span class="grid h-11 w-11 place-items-center rounded-xl bg-slate-50 ring-1 ring-slate-200">{{ $slot }}</span>
    <div class="min-w-0 flex-1">
        <p class="font-bold text-ink">{{ $name }}</p>
        <p class="text-sm text-slate-500">{{ $text }}</p>
    </div>
    <div class="flex items-center gap-3">
        @if ($ok)
            <span class="text-xs text-slate-500">{{ $latency }} ms</span>
        @endif
        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $ok ? 'bg-green-500/10 text-green-700 ring-green-500/20' : 'bg-red-500/10 text-red-600 ring-red-500/20' }}">
            <span class="h-1.5 w-1.5 rounded-full {{ $ok ? 'bg-green-500' : 'bg-red-500' }}" aria-hidden="true"></span>
            {{ $ok ? 'Connected' : 'Not connected' }}
        </span>
        @if ($link)
            <a href="{{ $link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50"><x-icon name="external" size="14" />Open dashboard</a>
        @endif
    </div>
</div>
