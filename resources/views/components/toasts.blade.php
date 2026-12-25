{{-- Where resources/js/site/toast.js shows its messages. A message from the server
     (session "toast") appears when the page opens. --}}
<div id="toasts" aria-live="polite" @if (session('toast')) data-first="{{ json_encode(session('toast')) }}" @endif class="pointer-events-none fixed right-4 bottom-4 left-4 z-[95] flex flex-col items-end gap-2 sm:left-auto sm:w-96"></div>
