<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\FaqRequest;
use App\Models\Faq;
use App\Support\Content;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $topic = $this->text($request, 'topic');
        $topic = isset(Faq::TOPICS[$topic]) ? $topic : '';
        $faqs = Faq::orderBy('sort')->oldest()->get();

        return view('admin.faqs', [
            'topic' => $topic,
            'counts' => ['' => $faqs->count(), ...$faqs->countBy('topic')],
            // In the same order as on the website.
            'groups' => collect(Faq::TOPICS)->when($topic, fn ($topics) => $topics->only($topic))
                ->map(fn (array $t, string $id) => ['title' => $t['title'], 'faqs' => $faqs->where('topic', $id)])
                ->filter(fn (array $group) => $group['faqs']->isNotEmpty()),
            'editing' => $request->has('new') ? new Faq(['topic' => $topic ?: 'general']) : $faqs->find($this->text($request, 'edit')),
            'placeholders' => Content::placeholders(),
        ]);
    }

    public function store(FaqRequest $request): JsonResponse|RedirectResponse
    {
        Faq::create($request->validated());

        return $this->done($request, 'Question added', page: route('admin.faqs'));
    }

    public function update(FaqRequest $request, Faq $faq): JsonResponse|RedirectResponse
    {
        $faq->update($request->validated());

        return $this->done($request, 'Question updated', page: route('admin.faqs'));
    }

    /** The switch in the list. */
    public function toggle(Request $request, Faq $faq): JsonResponse|RedirectResponse
    {
        $faq->update(['active' => ! $faq->active]);

        return $this->done($request, $faq->active ? 'Question is visible on the website' : 'Question hidden from the website');
    }

    public function destroy(Request $request, Faq $faq): JsonResponse|RedirectResponse
    {
        $faq->delete();

        return $this->done($request, 'Question deleted');
    }
}
