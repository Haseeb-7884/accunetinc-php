<?php

namespace App\Http\Controllers;

use App\Support\Content;
use App\Support\StructuredData;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function __invoke(): View
    {
        $groups = Content::faqGroups();
        $faqs = $groups->pluck('items')->flatten(1);

        return view('faq', [
            'groups' => $groups,
            'total' => $faqs->count(),
            'structuredData' => [StructuredData::faqs($faqs)],
        ]);
    }
}
