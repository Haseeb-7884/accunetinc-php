{{-- Card that takes the place of a form once it was sent. --}}
@props(['title', 'action' => null, 'wide' => false])

<div {{ $attributes->class('rounded-2xl bg-white p-6 text-center shadow-xl shadow-brand-950/10 ring-1 ring-slate-200 sm:p-10') }}>
    <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-green-100 text-2xl text-green-600">✓</div>
    <h2 class="mt-5 text-xl font-bold">{{ $title }}</h2>
    <div class="mx-auto mt-3 text-sm text-slate-600 {{ $wide ? 'max-w-2xl' : 'max-w-md' }}">{{ $slot }}</div>
    @if ($action)
        <div class="mt-6">{{ $action }}</div>
    @endif
</div>
