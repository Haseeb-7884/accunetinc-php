{{-- One compact row: icon, name and tag, a line of text, and an arrow. --}}
@props(['tool', 'dark' => false])

<a
    href="{{ $tool['href'] }}"
    class="group flex items-center gap-4 rounded-2xl p-4 transition {{ $dark ? 'bg-white/[0.07] ring-1 ring-white/10 hover:bg-white/[0.13]' : 'bg-white ring-1 ring-brand-100 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-brand-700/10 hover:ring-brand-600/40' }}"
>
    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl transition [&_svg]:h-[22px] [&_svg]:w-[22px] {{ $dark ? 'bg-white/10 text-gold-400 group-hover:bg-gold-500 group-hover:text-brand-900' : 'bg-brand-50 text-brand-700 group-hover:bg-brand-700 group-hover:text-gold-500' }}">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $tool['icon'] !!}</svg>
    </span>
    <span class="min-w-0 flex-1">
        <span class="flex flex-wrap items-center gap-x-2 gap-y-1">
            <span class="font-bold {{ $dark ? 'text-white' : 'text-slate-900' }}">{{ $tool['title'] }}</span>
            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $dark ? 'bg-white/10 text-gold-400' : 'bg-brand-50 text-brand-700' }}">{{ $tool['tag'] }}</span>
        </span>
        <span class="mt-1 line-clamp-2 text-sm leading-relaxed {{ $dark ? 'text-white/70' : 'text-slate-600' }}">{{ $tool['text'] }}</span>
        <span class="sr-only">{{ $tool['cta'] }}</span>
    </span>
    <span aria-hidden="true" class="shrink-0 text-lg font-bold transition-transform group-hover:translate-x-1 {{ $dark ? 'text-gold-400' : 'text-brand-700' }}">→</span>
</a>
