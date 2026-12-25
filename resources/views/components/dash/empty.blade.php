{{-- Shown in place of an empty list. The slot can hold a button. --}}
@props(['title', 'text' => null])

<div class="px-6 py-14 text-center">
    <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-brand-50 text-brand-700"><x-dash.icon name="inbox" size="22" /></div>
    <p class="mt-4 font-semibold">{{ $title }}</p>
    @if ($text)
        <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">{{ $text }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
