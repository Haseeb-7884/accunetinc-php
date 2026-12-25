<section class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 sm:p-6">
    <h3 class="flex items-center gap-2 text-sm font-bold"><x-icon name="clock" /> History</h3>
    <ol class="mt-4 space-y-4 border-l-2 border-slate-100 pl-4">
        @foreach ($timeline as $entry)
            <li class="relative text-sm">
                <span class="absolute top-1.5 -left-[21px] h-2.5 w-2.5 rounded-full ring-4 ring-white {{ $loop->first ? 'bg-brand-600' : 'bg-slate-300' }}" aria-hidden="true"></span>
                <p class="font-semibold">{{ $entry['status']->customerLabel() }}</p>
                @if ($entry['note'])
                    <p class="mt-0.5 whitespace-pre-wrap text-slate-600">{{ $entry['note'] }}</p>
                @endif
                <p class="mt-0.5 text-xs text-slate-400"><x-local-time :at="$entry['at']" />{{ match ($entry['by']) { 'team' => ' · Accunet team', 'customer' => ' · You', default => '' } }}</p>
            </li>
        @endforeach
    </ol>
</section>
