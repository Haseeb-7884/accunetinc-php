{{-- Everything a visitor can do on a service page, in one card with tabs: get started
     (onboarding), run the free checker, ask the service assistant, or check an issue.
     Every tab stays on the page, so switching never loses a half-filled form or the chat.
     The behaviour is in resources/js/desk. --}}
@props(['service', 'start' => 'start'])

@php
    $guide = App\Support\Guides::for($service);
    $title = $service['title'];
    $checker = config("checkers.{$guide['checker']}");
    $tabs = array_filter([
        'start' => ['label' => 'Get started', 'short' => 'Start', 'icon' => 'M5 12h14M13 6l6 6-6 6'],
        'analyze' => $checker ? ['label' => $checker['tab'], 'short' => $checker['short'], 'icon' => 'M11 4a7 7 0 100 14 7 7 0 000-14zM20 20l-4-4'] : null,
        'ask' => ['label' => 'Ask a question', 'short' => 'Ask', 'icon' => 'M21 12a8 8 0 01-11.6 7.1L4 20l1-4.6A8 8 0 1121 12z'],
        'check' => ['label' => 'Check an issue', 'short' => 'Check', 'icon' => 'M9 12l2 2 4-4M12 3a9 9 0 100 18 9 9 0 000-18z'],
    ]);
@endphp

<div id="desk" class="scroll-mt-16 overflow-clip bg-white max-sm:-mx-5 max-sm:border-y max-sm:border-slate-200 sm:scroll-mt-24 sm:rounded-2xl sm:shadow-sm sm:ring-1 sm:ring-slate-200">
    {{-- Phones: the tabs stay pinned under the header while the panel scrolls. --}}
    <div role="tablist" aria-label="{{ $title }} options" class="sticky top-16 z-20 grid gap-1 border-b border-slate-200 bg-slate-50/95 p-1.5 backdrop-blur sm:static sm:bg-slate-50 {{ $checker ? 'grid-cols-4' : 'grid-cols-3' }}">
        @foreach ($tabs as $id => $tab)
            <button
                type="button"
                role="tab"
                id="tab-{{ $id }}"
                data-tab="{{ $id }}"
                aria-selected="{{ $id === $start ? 'true' : 'false' }}"
                aria-controls="panel-{{ $id }}"
                class="flex flex-col items-center justify-center gap-1 rounded-xl px-1 py-2.5 text-xs font-bold text-slate-500 transition hover:bg-white/70 hover:text-slate-800 aria-selected:bg-white aria-selected:text-brand-700 aria-selected:shadow-sm aria-selected:ring-1 aria-selected:ring-slate-200 sm:flex-row sm:gap-2 sm:px-2 sm:py-3 sm:text-sm"
            >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="shrink-0"><path d="{{ $tab['icon'] }}" /></svg>
                <span class="sm:hidden">{{ $tab['short'] }}</span>
                <span class="hidden sm:inline">{{ $tab['label'] }}</span>
            </button>
        @endforeach
    </div>

    <div class="p-5 sm:p-8">
        <div role="tabpanel" id="panel-start" aria-labelledby="tab-start" @if ($start !== 'start') hidden @endif>
            <x-desk.onboarding :$service :$guide />
        </div>
        @if ($checker)
            <div role="tabpanel" id="panel-analyze" aria-labelledby="tab-analyze" @if ($start !== 'analyze') hidden @endif>
                <x-desk.intro :title="$checker['heading']" :text="$checker['intro']" />
                <x-desk.checker :name="$guide['checker']" :$checker />
            </div>
        @endif
        <div role="tabpanel" id="panel-ask" aria-labelledby="tab-ask" @if ($start !== 'ask') hidden @endif>
            <x-desk.intro :title="'Ask about '.$title" text="Answers are written by our team. If there isn't one for your question, it goes to our team instead of a guess." />
            <x-desk.assistant :$title />
        </div>
        <div role="tabpanel" id="panel-check" aria-labelledby="tab-check" @if ($start !== 'check') hidden @endif>
            <x-desk.intro :title="$guide['diag_title']" text="Answer a few quick questions. You'll get the likely cause, what to try now, and what we'd do." />
            <div id="issue-check"></div>
        </div>
    </div>

    <script type="application/json" id="desk-data">@json(App\Support\Guides::forBrowser($service))</script>
</div>
