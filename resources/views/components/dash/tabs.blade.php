{{-- Filter buttons above a list. They keep the other filters in the address (`keep`). --}}
@props(['param', 'items', 'active' => '', 'counts' => [], 'keep' => []])

<div class="-mx-1 flex gap-1 overflow-x-auto px-1 pb-1">
    @foreach ($items as $value => $label)
        @php $on = $active === $value; @endphp
        <a
            href="{{ url()->current().rtrim('?'.http_build_query(array_filter([...$keep, $param => $value])), '?') }}" data-swap @if ($on) aria-current="true" @endif
            class="flex shrink-0 items-center gap-2 rounded-full px-3.5 py-1.5 text-sm font-semibold transition {{ $on ? 'bg-brand-700 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-brand-700' }}"
        >
            {{ $label }}
            @isset($counts[$value])
                <span class="rounded-full px-1.5 text-[11px] {{ $on ? 'bg-white/20' : 'bg-slate-100' }}">{{ $counts[$value] }}</span>
            @endisset
        </a>
    @endforeach
</div>
