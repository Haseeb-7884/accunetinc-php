{{-- The pictures on Cloudinary, with filters and deleting (resources/js/dashboard/media.js).
     Pictures outside this website's folder belong to other projects and can only be looked at. --}}
@use('App\Services\Cloudinary')
@use('App\Support\Dates')
@use('Illuminate\Support\Number')

@php
    $state = fn (array $image) => match (true) {
        isset($usedBy[$image['public_id']]) => 'used',
        $image['own'] => 'unused',
        default => 'other',
    };
    $totals = collect($images)->countBy($state);
    $badges = ['used' => ['In use', 'bg-green-600'], 'unused' => ['Unused', 'bg-slate-900/70'], 'other' => ['Other folder', 'bg-brand-600']];
@endphp

<form method="post" action="{{ route('admin.system.images') }}" data-media data-ajax data-failed="Couldn't delete">
    @csrf
    @method('delete')
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 px-5 py-3">
        <div class="flex rounded-lg bg-slate-100 p-0.5 text-xs font-semibold">
            @foreach (['all' => 'All ('.count($images).')', 'used' => 'In use', 'unused' => 'Unused ('.($totals['unused'] ?? 0).')', 'other' => 'Other folders ('.($totals['other'] ?? 0).')'] as $value => $label)
                <button type="button" data-filter="{{ $value }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" class="rounded-md px-3 py-1.5 text-slate-500 transition hover:text-ink aria-pressed:bg-white aria-pressed:text-ink aria-pressed:shadow-sm">{{ $label }}</button>
            @endforeach
        </div>
        <input type="search" data-find placeholder="Search by name or product…" aria-label="Search images" class="h-9 w-56 rounded-lg border border-slate-200 px-3 text-sm outline-none focus:border-brand-600">
        <div class="ml-auto flex items-center gap-2">
            <span data-count class="text-sm text-slate-500"></span>
            <button type="button" data-clear hidden class="btn h-9 rounded-lg px-3 text-sm font-semibold text-slate-600 hover:bg-slate-100"><x-icon name="x" />Clear</button>
            <button type="submit" data-delete hidden class="btn h-9 rounded-lg bg-red-600 px-3.5 text-sm font-bold text-white transition-colors hover:bg-red-700"><x-icon name="trash" />Delete selected</button>
            <button type="button" data-all class="btn h-9 rounded-lg px-3 text-sm font-semibold text-slate-600 hover:bg-slate-100"><x-icon name="select" />Select all</button>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3 p-5 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8">
        @foreach ($images as $image)
            @php
                $product = $usedBy[$image['public_id']] ?? null;
                [$badge, $colour] = $badges[$state($image)];
            @endphp
            <div data-image data-used="{{ $state($image) }}" data-text="{{ Str::lower("{$image['public_id']} {$product}") }}" class="group relative overflow-hidden rounded-xl bg-white ring-1 ring-slate-200 transition hover:ring-slate-300 has-checked:ring-2 has-checked:ring-brand-600">
                <label class="block w-full text-left has-enabled:cursor-pointer">
                    <input type="checkbox" name="ids[]" value="{{ $image['public_id'] }}" @disabled(! $image['own']) aria-label="Select {{ $product ?? $image['public_id'] }}" class="peer sr-only">
                    <span class="relative block aspect-square bg-slate-50">
                        <img src="{{ Cloudinary::resized($image['secure_url'], 240) }}" alt="" loading="lazy" class="h-full w-full object-cover">
                        <span class="absolute bottom-2 left-2 rounded px-1.5 py-0.5 text-[10px] font-bold text-white {{ $colour }}">{{ $badge }}</span>
                    </span>
                    <span class="absolute top-2 left-2 grid h-5 w-5 place-items-center rounded-md border-2 border-white bg-white/80 text-[10px] font-bold text-transparent opacity-0 transition group-hover:opacity-100 peer-disabled:hidden peer-checked:border-brand-600 peer-checked:bg-brand-600 peer-checked:text-white peer-checked:opacity-100 peer-focus-visible:opacity-100">✓</span>
                    <span class="block px-2 py-1.5">
                        <span class="block truncate text-[11px] font-medium text-ink" title="{{ $product ?? $image['public_id'] }}">{{ $product ?? basename($image['public_id']) }}</span>
                        <span class="block text-[10px] text-slate-400">{{ Number::fileSize($image['bytes']) }} · {{ $image['format'] }} · {{ Dates::ago(now()->parse($image['created_at'])) }}</span>
                    </span>
                </label>
                <a href="{{ $image['secure_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Open full image" class="absolute top-2 right-2 grid h-7 w-7 place-items-center rounded-md bg-white/95 text-slate-600 opacity-0 shadow ring-1 ring-slate-200 transition group-hover:opacity-100 hover:text-brand-700 focus-visible:opacity-100"><x-icon name="external" size="13" /></a>
            </div>
        @endforeach
    </div>
    <p data-empty @if ($images) hidden @endif class="px-5 pb-12 text-center text-sm text-slate-500">{{ $images ? 'No images match this filter.' : 'No images yet. Product images uploaded by vendors or admins will appear here.' }}</p>
</form>
