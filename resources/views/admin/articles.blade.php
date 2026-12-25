@use('App\Models\Article')

<x-dashboard-layout title="Insights">
    <div class="space-y-6">
        <x-dash.page-title title="Insights" text="Tips and guides on the Insights page. The three newest also show on the home page."><x-dash.add>Add article</x-dash.add></x-dash.page-title>

        <x-dash.panel>
            @if ($articles->isNotEmpty())
                <ul class="divide-y divide-slate-100">
                    @foreach ($articles as $article)
                        <li class="flex flex-col gap-3 px-5 py-4 hover:bg-slate-50/60 sm:flex-row sm:items-center sm:gap-5">
                            <x-article-art :article="$article" class="h-14 w-24 shrink-0 rounded-lg max-sm:hidden {{ $article->active ? '' : 'opacity-50' }}" />
                            <div class="min-w-0 flex-1 {{ $article->active ? '' : 'opacity-50' }}">
                                <p class="text-sm font-semibold text-ink">{{ $article->title }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $article->category }} · {{ $article->published_on->format('M j, Y') }} · {{ $article->read_mins }} min read
                                    @if ($article->published_on->isFuture())
                                        <span class="ml-1 rounded-full bg-gold-500/20 px-2 py-0.5 font-semibold text-gold-600">Shows on this date</span>
                                    @elseif ($article->active)
                                        · <a href="/insights/{{ $article->slug }}" target="_blank" class="font-semibold text-brand-700 hover:underline">View</a>
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-4">
                                <x-dash.switch :action="route('admin.articles.toggle', $article)" :on="$article->active" label="Show this article on the website" />
                                <x-dash.row-actions :item="$article" :delete="route('admin.articles.destroy', $article)" title="this article" :text="$article->title.' will be removed from the website.'" />
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <x-dash.empty title="No articles yet" text="Add your first article to show it on the website." />
            @endif
        </x-dash.panel>
    </div>

    @if ($editing)
        <x-dash.modal :title="$editing->exists ? 'Edit article' : 'Add an article'" text="Shown on the Insights page." :close="route('admin.articles')">
            <form id="article-form" method="post" action="{{ $editing->exists ? route('admin.articles.update', $editing) : route('admin.articles.store') }}" data-ajax data-failed="Couldn't save article" novalidate class="grid gap-5 lg:grid-cols-[1fr_260px]">
                @csrf
                @method($editing->exists ? 'put' : 'post')
                <div class="space-y-4">
                    <x-dash.field name="title" label="Title *" :value="$editing->title" placeholder="7 quick fixes for a slow computer" />
                    <x-dash.textarea name="excerpt" label="Introduction *" :value="$editing->excerpt" rows="2" placeholder="One or two sentences, also shown in the list" />
                    <x-dash.textarea name="body" label="Article *" :value="$editing->body" rows="14" />
                </div>
                <div class="space-y-4 rounded-xl bg-slate-50 p-4 ring-1 ring-slate-100">
                    <x-dash.field name="category" label="Category">
                        <select id="f-category" name="category" class="dash-input">
                            @foreach (Article::CATEGORIES as $category)
                                <option @selected($category === $editing->category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </x-dash.field>
                    <x-dash.field name="published_on" label="Date" type="date" :value="$editing->published_on->toDateString()" />
                    <x-dash.field name="read_mins" label="Minutes to read" :value="$editing->read_mins" inputmode="numeric" />
                    <x-dash.check name="active" :checked="$editing->active" label="Show on website" text="Turn off to hide it without deleting." />
                    <div class="text-xs leading-relaxed text-slate-500">
                        <p class="font-semibold text-slate-600">Writing the article</p>
                        <p class="mt-1">Leave an empty line between the parts.</p>
                        <p class="mt-1"><code class="text-ink">## Text</code> is a heading</p>
                        <p><code class="text-ink">- Text</code> is a list item</p>
                        <p><code class="text-ink">&gt; Text</code> is a tip in a box</p>
                    </div>
                </div>
            </form>
            <x-slot:footer><button type="submit" form="article-form" class="btn-primary"><x-icon name="check" />{{ $editing->exists ? 'Save changes' : 'Add article' }}</button></x-slot:footer>
        </x-dash.modal>
    @endif
</x-dashboard-layout>
