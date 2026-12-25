<?php

namespace App\Support;

use App\Models\Article;
use Illuminate\Support\Collection;

/** Company and FAQ details in the schema.org format that search engines read. */
class StructuredData
{
    public static function business(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => config('site.name'),
            'url' => url('/'),
            'email' => Content::company('email'),
            'description' => Content::company('description'),
            'foundingDate' => Content::company('founded'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => Content::company('street'),
                'addressLocality' => Content::company('city'),
                'addressRegion' => Content::company('region'),
                'postalCode' => Content::company('postal_code'),
                'addressCountry' => 'US',
            ],
            'hasMap' => Content::company('maps_url'),
            'areaServed' => 'US',
            'knowsAbout' => ['Web development', 'Google Workspace', 'Cloud computing', 'Microsoft 365', 'AI consulting for small businesses', 'Remote IT support'],
        ];
    }

    /** @param array<string, mixed> $service */
    public static function service(array $service): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service['title'],
            'description' => $service['summary'],
            'url' => url("/services/{$service['slug']}"),
            'provider' => ['@type' => 'Organization', 'name' => config('site.name'), 'url' => url('/')],
            'areaServed' => 'US',
        ];
    }

    public static function article(Article $article): array
    {
        $company = ['@type' => 'Organization', 'name' => config('site.name')];

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article->title,
            'description' => $article->excerpt,
            'datePublished' => $article->published_on->toDateString(),
            'author' => $company,
            'publisher' => $company,
            'mainEntityOfPage' => url("/insights/{$article->slug}"),
        ];
    }

    /** @param Collection<int, array{q: string, a: string}> $faqs */
    public static function faqs(Collection $faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn (array $f) => [
                '@type' => 'Question',
                'name' => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ])->all(),
        ];
    }
}
