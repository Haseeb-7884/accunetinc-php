{{-- List of settings with a tick or a cross. --}}
@props(['items'])

<div {{ $attributes }}>
    <p class="mb-1 text-xs font-semibold tracking-wider text-slate-500 uppercase">Configuration</p>
    <dl class="divide-y divide-slate-100">
        @foreach ($items as $item)
            <div class="flex items-center justify-between gap-3 py-2.5 text-sm">
                <dt class="text-slate-500">{{ $item['label'] }}</dt>
                <dd class="flex min-w-0 items-center gap-2 font-medium">
                    <span class="truncate font-mono text-xs" title="{{ $item['detail'] }}">{{ $item['detail'] }}</span>
                    <span role="img" aria-label="{{ $item['ok'] ? 'OK' : 'Missing' }}" class="{{ $item['ok'] ? 'text-green-600' : 'text-red-500' }}">{{ $item['ok'] ? '✓' : '✕' }}</span>
                </dd>
            </div>
        @endforeach
    </dl>
</div>
