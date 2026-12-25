@use('App\Models\Faq')

<x-dashboard-layout title="FAQs">
    <div class="space-y-6">
        <x-dash.page-title title="FAQs" text="Questions and answers on the FAQ page and the home page."><x-dash.add>Add question</x-dash.add></x-dash.page-title>

        <x-dash.tabs param="topic" :active="$topic" :items="['' => 'All', ...array_map(fn ($t) => $t['title'], Faq::TOPICS)]" :counts="$counts" />

        @forelse ($groups as $group)
            <x-dash.panel :title="$group['title']">
                <ul class="divide-y divide-slate-100">
                    @foreach ($group['faqs'] as $faq)
                        <li class="flex flex-col gap-3 px-5 py-4 hover:bg-slate-50/60 sm:flex-row sm:items-center sm:gap-5">
                            <div class="min-w-0 flex-1 {{ $faq->active ? '' : 'opacity-50' }}">
                                <p class="text-sm font-semibold text-ink">
                                    {{ $faq->question }}
                                    @if ($faq->home)
                                        <span class="ml-1 rounded-full bg-brand-50 px-2 py-0.5 text-[11px] font-semibold whitespace-nowrap text-brand-700">Home page</span>
                                    @endif
                                </p>
                                <p class="mt-0.5 line-clamp-2 max-w-3xl text-xs leading-relaxed text-slate-500">{{ strtr($faq->answer, $placeholders) }}</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <x-dash.switch :action="route('admin.faqs.toggle', $faq)" :on="$faq->active" label="Show this question on the website" />
                                <x-dash.row-actions :item="$faq" :delete="route('admin.faqs.destroy', $faq)" title="this question" :text="$faq->question" />
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-dash.panel>
        @empty
            <x-dash.panel><x-dash.empty title="No questions here yet" text="Add a question to show it on the website." /></x-dash.panel>
        @endforelse
    </div>

    @if ($editing)
        <x-dash.modal :title="$editing->exists ? 'Edit question' : 'Add a question'" text="Shown on the FAQ page." :close="route('admin.faqs')" width="max-w-4xl">
            <form id="faq-form" method="post" action="{{ $editing->exists ? route('admin.faqs.update', $editing) : route('admin.faqs.store') }}" data-ajax data-failed="Couldn't save question" novalidate class="grid gap-5 lg:grid-cols-[1fr_260px]">
                @csrf
                @method($editing->exists ? 'put' : 'post')
                <div class="space-y-4">
                    <x-dash.field name="question" label="Question *" :value="$editing->question" placeholder="How do I get a quote?" />
                    <x-dash.textarea name="answer" label="Answer *" :value="$editing->answer" rows="7" />
                    <details class="text-xs text-slate-500">
                        <summary class="font-semibold text-brand-700">Prices and details that fill in by themselves</summary>
                        <p class="mt-2">Type one of these in the answer. It changes by itself when you change it under Prices &amp; details.</p>
                        <dl class="mt-2 grid gap-x-4 gap-y-1 sm:grid-cols-2">
                            @foreach ($placeholders as $code => $value)
                                <div class="flex min-w-0 gap-2"><dt class="shrink-0 font-mono text-ink">{{ $code }}</dt><dd class="truncate">{{ $value }}</dd></div>
                            @endforeach
                        </dl>
                    </details>
                </div>
                <div class="space-y-4 rounded-xl bg-slate-50 p-4 ring-1 ring-slate-100">
                    <x-dash.field name="topic" label="Topic">
                        <select id="f-topic" name="topic" class="dash-input">
                            @foreach (Faq::TOPICS as $id => $t)
                                <option value="{{ $id }}" @selected($id === $editing->topic)>{{ $t['title'] }}</option>
                            @endforeach
                        </select>
                    </x-dash.field>
                    <div>
                        <x-dash.field name="sort" label="Display order" :value="$editing->sort" inputmode="numeric" />
                        <p class="mt-1 text-xs text-slate-500">Lower numbers show first.</p>
                    </div>
                    <x-dash.check name="home" :checked="$editing->home" label="Also on the home page" text="Keep the home page to five or six questions." />
                    <x-dash.check name="active" :checked="$editing->active" label="Show on website" text="Turn off to hide it without deleting." />
                </div>
            </form>
            <x-slot:footer><button type="submit" form="faq-form" class="btn-primary"><x-icon name="check" />{{ $editing->exists ? 'Save changes' : 'Add question' }}</button></x-slot:footer>
        </x-dash.modal>
    @endif
</x-dashboard-layout>
