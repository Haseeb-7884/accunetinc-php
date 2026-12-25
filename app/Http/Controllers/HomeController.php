<?php

namespace App\Http\Controllers;

use App\Support\Content;
use App\Support\StructuredData;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $services = Content::services();
        $faqs = Content::homeFaqs();

        return view('home', [
            'services' => $services,
            'faqs' => $faqs,
            'articles' => Content::articles()->take(3),
            'structuredData' => [StructuredData::business(), StructuredData::faqs($faqs)],
            // Hero tiles: up to five services plus remote support.
            'tiles' => $services->take(5)
                ->map(fn (array $s) => ['title' => $s['title'], 'note' => $s['points'][0] ?? '', 'icon' => $s['icon'], 'href' => "/services/{$s['slug']}"])
                ->push(['title' => 'Remote IT Support', 'note' => 'Fixed, upfront prices', 'icon' => 'support', 'href' => '/#remote-support']),
        ]);
    }
}
