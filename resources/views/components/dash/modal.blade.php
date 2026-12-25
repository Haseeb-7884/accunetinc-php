{{-- Popup over the page. With `close` (an address) the server opens and closes it, so it has its
     own link. Without it, a button with data-open="{id}" opens it in the browser. --}}
@props(['title', 'text' => null, 'close' => null, 'footer' => null, 'width' => 'max-w-5xl'])

@php $tag = $close ? 'a' : 'button'; @endphp

<div data-modal @if (! $close) hidden @endif role="dialog" aria-modal="true" aria-label="{{ $title }}" {{ $attributes->class('fixed inset-x-0 top-0 z-[80] flex h-dvh items-center justify-center p-2 sm:p-4') }}>
    <{{ $tag }} data-close @if ($close) href="{{ $close }}" data-swap @else type="button" @endif tabindex="-1" aria-hidden="true" class="backdrop-fade absolute inset-0 bg-brand-950/45 backdrop-blur-sm"></{{ $tag }}>
    <div class="dialog-in relative flex max-h-[calc(100dvh-1rem)] w-full {{ $width }} flex-col overflow-hidden rounded-2xl bg-white shadow-2xl sm:max-h-[calc(100dvh-2rem)]">
        <div class="flex shrink-0 items-start justify-between gap-4 border-b border-slate-100 px-4 py-3.5 sm:px-6 sm:py-4">
            <div>
                <h2 class="text-lg font-bold text-ink">{{ $title }}</h2>
                @if ($text)
                    <p class="text-sm text-slate-500">{{ $text }}</p>
                @endif
            </div>
            <{{ $tag }} @if ($close) href="{{ $close }}" data-swap @else type="button" data-close @endif aria-label="Close" class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600"><x-icon name="x" /></{{ $tag }}>
        </div>
        <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain px-4 py-4 sm:px-6 sm:py-5">{{ $slot }}</div>
        @if ($footer)
            <div class="flex shrink-0 flex-wrap items-center justify-end gap-2 border-t border-slate-100 bg-slate-50/80 px-4 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] max-sm:[&>*]:min-w-[8rem] max-sm:[&>*]:flex-1 sm:px-6 sm:py-3.5 [&>*]:justify-center">
                @if ($close)
                    <a href="{{ $close }}" data-swap class="btn-cancel"><x-icon name="x" />Cancel</a>
                @else
                    <button type="button" data-close class="btn-cancel"><x-icon name="x" />Cancel</button>
                @endif
                {{ $footer }}
            </div>
        @endif
    </div>
</div>
