{{-- Received → Approved → In progress → Completed. "Waiting on you" shows on the current step. --}}
@php
    use App\Enums\RequestStatus;

    $waiting = $status === RequestStatus::Waiting;
    $finished = $status === RequestStatus::Resolved;
@endphp

<ol class="mt-6 grid grid-cols-4 gap-1.5">
    @foreach (RequestStatus::STEPS as $i => $step)
        @php
            $done = $i < $status->step() || ($finished && $i === $status->step());
            $current = $i === $status->step() && ! $finished;
        @endphp
        <li class="min-w-0" @if ($current) aria-current="step" @endif>
            <span @class(['block h-1.5 rounded-full', match (true) { $done => 'bg-green-500', $current && $waiting => 'bg-purple-500', $current => 'bg-brand-600', default => 'bg-slate-200' }])></span>
            <span @class(['mt-2 flex items-center gap-1 text-[11px] font-semibold sm:text-xs', match (true) { $done => 'text-green-700', $current => 'text-slate-900', default => 'text-slate-400' }])>
                @if ($done)<x-icon name="check" size="12" />@endif
                <span class="truncate">{{ ($current ? $status : $step)->customerLabel() }}</span>
            </span>
        </li>
    @endforeach
</ol>
