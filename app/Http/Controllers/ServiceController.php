<?php

namespace App\Http\Controllers;

use App\Http\Requests\OnboardingRequest;
use App\Support\Content;
use App\Support\Guides;
use App\Support\StructuredData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends PublicFormController
{
    public function show(string $slug): View
    {
        $service = Content::service($slug) ?? abort(404);

        return view('services.show', [
            'service' => $service,
            'guide' => Guides::for($service),
            'others' => Content::services()->where('slug', '!=', $slug)
                ->map(fn (array $s) => ['title' => $s['title'], 'icon' => $s['icon'], 'href' => "/services/{$s['slug']}"])
                ->push(['title' => 'Remote IT Support', 'icon' => 'support', 'href' => '/#remote-support']),
            'structuredData' => [StructuredData::service($service)],
        ]);
    }

    /** The onboarding form ("Get started") of a service. */
    public function store(OnboardingRequest $request, string $slug): JsonResponse|RedirectResponse
    {
        $page = "/services/{$slug}#start";
        if ($this->isBot($request)) {
            return $this->sent($request, 'OK', $page);
        }

        $answers = $request->answers();
        $details = $request->validated('details');
        $attachment = Str::limit((string) $request->validated('diagnosis'), 4000, '');
        $message = implode("\n", array_filter([
            ...array_map(fn (string $label, string $answer) => "{$label}: {$answer}", array_keys($answers), $answers),
            $details ? "\nDetails:\n{$details}" : null,
            $attachment ? "\nIssue check (from the service assistant):\n{$attachment}" : null,
        ]));

        $title = $request->service()['title'];

        return $this->receive($request, 'ONB', [
            'type' => 'contact',
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'company' => $request->validated('company'),
            'phone' => $request->validated('phone'),
            'category' => $title,
            'subject' => "Onboarding: {$title}",
            'message' => $message ?: '(no details)',
            'meta' => ['onboarding' => array_filter(['service' => $slug, 'answers' => $answers, 'diagnosis' => $attachment])],
        ], $page);
    }
}
