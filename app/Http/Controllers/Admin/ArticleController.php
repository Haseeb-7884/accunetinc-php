<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ArticleRequest;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $articles = Article::latest('published_on')->latest()->get();

        return view('admin.articles', [
            'articles' => $articles,
            'editing' => $request->has('new') ? new Article(['published_on' => today()]) : $articles->find($this->text($request, 'edit')),
        ]);
    }

    public function store(ArticleRequest $request): JsonResponse|RedirectResponse
    {
        $article = Article::create($request->validated());

        return $this->done($request, 'Article added', $article->title, route('admin.articles'));
    }

    public function update(ArticleRequest $request, Article $article): JsonResponse|RedirectResponse
    {
        $article->update($request->validated());

        return $this->done($request, 'Article updated', $article->title, route('admin.articles'));
    }

    /** The switch in the list. */
    public function toggle(Request $request, Article $article): JsonResponse|RedirectResponse
    {
        $article->update(['active' => ! $article->active]);

        return $this->done($request, $article->active ? 'Article is visible on the website' : 'Article hidden from the website');
    }

    public function destroy(Request $request, Article $article): JsonResponse|RedirectResponse
    {
        $article->delete();

        return $this->done($request, 'Article deleted');
    }
}
