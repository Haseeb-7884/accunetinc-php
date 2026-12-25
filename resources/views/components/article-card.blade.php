@props(['article', 'featured' => false])

@php
    $categoryColor = match ($article->category) {
        'Troubleshooting' => 'bg-sky-500/10 text-sky-500',
        'Security' => 'bg-red-500/10 text-red-600',
        'Google Workspace' => 'bg-green-500/10 text-green-700',
        'Microsoft 365' => 'bg-gold-500/20 text-gold-600',
        default => 'bg-brand-100 text-brand-700',
    };
@endphp

<a
    href="/insights/{{ $article->slug }}"
    class="group flex h-full flex-col overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-700/10 {{ $featured ? 'lg:flex-row' : '' }}"
>
    <div class="relative overflow-hidden bg-brand-700 {{ $featured ? 'aspect-[16/9] lg:aspect-auto lg:w-2/5' : 'aspect-[16/9]' }}">
        <x-article-art :article="$article" class="absolute inset-0 h-full w-full transition-transform duration-500 group-hover:scale-105" />
    </div>
    <div class="flex flex-1 flex-col p-6 {{ $featured ? 'lg:p-8' : '' }}">
        <div class="flex items-center gap-3 text-xs">
            <span class="rounded-full px-2.5 py-1 font-bold {{ $categoryColor }}">{{ $article->category }}</span>
            <span class="text-slate-500">{{ $article->read_mins }} min read</span>
        </div>
        <h3 class="mt-4 font-bold leading-snug group-hover:text-brand-700 {{ $featured ? 'text-2xl' : 'text-lg' }}">{{ $article->title }}</h3>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600">{{ $article->excerpt }}</p>
        <p class="mt-5 text-xs text-slate-400">{{ $article->published_on->format('F j, Y') }}</p>
    </div>
</a>
