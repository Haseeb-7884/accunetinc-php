{{-- Chat button. The chat window itself (resources/js/site/chat-panel.js) only downloads
     after the first click, so it adds almost nothing to the page's initial load. --}}
<div id="chat-launcher" data-url="{{ route('assistant', absolute: false) }}" class="fixed right-4 bottom-4 z-[55] flex items-end gap-3 sm:right-6 sm:bottom-6 [.menu-open_&]:hidden">
    <button type="button" id="chat-nudge" hidden class="animate-fade-up mb-2 rounded-2xl rounded-br-sm bg-white px-4 py-2.5 text-sm font-medium text-ink shadow-xl shadow-brand-950/20 max-sm:hidden">
        Need help? Ask me anything 👋
    </button>
    <button
        type="button"
        id="chat-button"
        aria-label="Open chat assistant"
        aria-expanded="false"
        class="group grid h-14 w-14 place-items-center rounded-full bg-gold-500 text-brand-900 shadow-xl shadow-brand-950/30 transition-transform duration-200 hover:scale-105 focus:outline-none focus-visible:ring-4 focus-visible:ring-gold-400/50 max-sm:aria-expanded:hidden"
    >
        <svg class="hidden group-aria-expanded:block" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
            <path d="M6 6l12 12M18 6L6 18" />
        </svg>
        <svg class="group-aria-expanded:hidden" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 12a8 8 0 01-11.6 7.1L4 20l1-4.6A8 8 0 1121 12z" />
            <path d="M8.5 12h.01M12 12h.01M15.5 12h.01" stroke-width="3" />
        </svg>
    </button>
</div>
