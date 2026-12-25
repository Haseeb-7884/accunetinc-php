<?php

namespace App\Http\Controllers;

use App\Support\Content;
use App\Support\StructuredData;
use Illuminate\View\View;

class InsightController extends Controller
{
    public function index(): View
    {
        return view('insights.index', ['articles' => Content::articles()]);
    }

    public function show(string $slug): View
    {
        $articles = Content::articles();
        $article = $articles->firstWhere('slug', $slug) ?? abort(404);

        return view('insights.show', [
            'article' => $article,
            'related' => $articles->where('slug', '!=', $slug)->take(3),
            'structuredData' => [StructuredData::article($article)],
        ]);
    }
}
