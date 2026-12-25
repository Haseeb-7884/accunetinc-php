{{-- Heading in the onboarding form. On phones it has a step number, so the long form reads as two steps. --}}
@props(['number'])

<p class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.15em] text-brand-600 sm:col-span-2">
    <span class="grid h-6 w-6 place-items-center rounded-full bg-brand-700 text-[11px] tracking-normal text-white sm:hidden">{{ $number }}</span>
    {{ $slot }}
</p>
