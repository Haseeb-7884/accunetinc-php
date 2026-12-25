@props(['title', 'text' => null])

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $title }}</h1>
        @if ($text)
            <p class="mt-1 text-sm text-slate-500">{{ $text }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="flex shrink-0 flex-wrap items-center gap-2 self-start sm:self-auto">{{ $slot }}</div>
    @endif
</div>
