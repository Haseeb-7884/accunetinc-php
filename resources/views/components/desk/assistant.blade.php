{{-- The service assistant. Its messages and suggested questions are added by
     resources/js/desk/assistant.js. --}}
@props(['title'])

<div class="overflow-clip rounded-xl ring-1 ring-slate-200">
    <div id="assistant-log" class="min-h-56 space-y-3 bg-slate-50 p-4 sm:h-96 sm:overflow-y-auto sm:overscroll-contain" aria-live="polite"></div>
    <div id="assistant-questions" class="flex flex-wrap gap-2 border-t border-slate-100 bg-white px-4 py-3 empty:hidden sm:flex-nowrap sm:overflow-x-auto sm:[scrollbar-width:none]"></div>
    <form id="assistant-form" class="sticky bottom-0 z-10 flex gap-2 border-t border-slate-100 bg-white p-3 max-sm:pb-[calc(env(safe-area-inset-bottom)+0.75rem)] max-sm:shadow-[0_-6px_16px_-8px_rgba(15,23,42,0.15)] sm:static">
        <label for="assistant-q" class="sr-only">Your question</label>
        <input
            id="assistant-q"
            maxlength="300"
            autocomplete="off"
            placeholder="Ask about {{ $title }}…"
            class="min-w-0 flex-1 rounded-lg border border-slate-200 px-3 py-2.5 text-base outline-none focus:border-brand-600 focus:ring-4 focus:ring-brand-100 sm:text-sm"
        >
        <button type="submit" aria-label="Send" disabled class="grid h-11 w-11 shrink-0 place-items-center rounded-lg bg-brand-700 text-white hover:bg-brand-800 disabled:opacity-50">
            <x-icon name="send" />
        </button>
    </form>
</div>
