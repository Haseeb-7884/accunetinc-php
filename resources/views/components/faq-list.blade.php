{{-- Accordion of questions. Uses native <details>, so it works without JavaScript.
     Cards sharing a group name work as one accordion: opening one closes the others. --}}
@props(['items', 'group', 'openFirst' => false, 'startAt' => 1])

<div class="space-y-3">
    @foreach ($items as $i => $f)
        <details
            name="{{ $group }}"
            @if ($openFirst && $loop->first) open @endif
            class="group rounded-xl bg-white shadow-sm ring-1 ring-slate-200 transition-shadow open:shadow-md open:ring-brand-600/30 hover:ring-brand-600/40 [&_summary::-webkit-details-marker]:hidden"
        >
            <summary class="flex list-none items-center gap-4 rounded-xl p-4 text-left sm:p-5">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brand-50 text-sm font-extrabold text-brand-700 transition-colors group-open:bg-brand-700 group-open:text-white">
                    {{ str_pad($startAt + $i, 2, '0', STR_PAD_LEFT) }}
                </span>
                <span class="flex-1 text-[0.95rem] font-semibold leading-snug text-slate-900 sm:text-base">{{ $f['q'] }}</span>
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full text-slate-400 ring-1 ring-slate-200 transition-all duration-200 group-open:rotate-180 group-open:bg-gold-500 group-open:text-brand-900 group-open:ring-gold-500" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6" /></svg>
                </span>
            </summary>
            <div class="px-4 pb-5 sm:px-5 sm:pl-[4.75rem]">
                <p class="border-l-2 border-gold-500 pl-4 text-sm leading-relaxed text-slate-600 sm:text-[0.95rem]">{{ $f['a'] }}</p>
            </div>
        </details>
    @endforeach
</div>
