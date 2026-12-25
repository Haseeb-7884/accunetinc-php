@props(['title' => null, 'action' => null])

<section {{ $attributes->class('rounded-2xl bg-white shadow-sm shadow-slate-200/50 ring-1 ring-slate-200/80') }}>
    @if ($title)
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <h2 class="font-bold">{{ $title }}</h2>
            {{ $action }}
        </div>
    @endif
    {{ $slot }}
</section>
