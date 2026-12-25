<?php

namespace App\Support;

/** Finds the onboarding questions, assistant answers and issue check of a service. */
class Guides
{
    /**
     * The guide written for a service: by its address, else by words in its title. Services
     * without their own guide use the general one.
     *
     * @param  array<string, mixed>  $service
     * @return array<string, mixed>
     */
    public static function for(array $service): array
    {
        $guides = collect(config('guides'))->except('general');

        return $guides->first(fn (array $g) => in_array($service['slug'], $g['slugs'], true))
            ?? $guides->first(fn (array $g) => str($service['title'])->lower()->contains($g['title_words']))
            ?? config('guides.general');
    }

    /**
     * Everything the assistant, the issue check and the free checker need in the browser.
     *
     * @param  array<string, mixed>  $service
     * @return array<string, mixed>
     */
    public static function forBrowser(array $service): array
    {
        $guide = self::for($service);

        return [
            'title' => $service['title'],
            'checker' => $guide['checker'],
            'qa' => $guide['qa'],
            'start' => $guide['diag_start'],
            'steps' => $guide['steps'],
            'results' => $guide['results'],
            'checks' => $guide['checker'] === 'website' ? config('checks') : null,
            'tool' => config("checkers.{$guide['checker']}"),
            // To notice questions that belong to another service.
            'others' => collect(config('guides'))
                ->reject(fn (array $g) => $g === $guide || ! $g['slugs'])
                ->map(fn (array $g) => ['href' => "/services/{$g['slugs'][0]}#ask", 'words' => $g['title_words']])
                ->values()->all(),
        ];
    }

    /**
     * Which project questions take a whole row in the form. Chips always do; a select or text
     * box does too when it would otherwise sit alone in its row, so both columns stay even.
     *
     * @param  array<int, array<string, mixed>>  $fields
     * @return array<int, bool>
     */
    public static function fullRows(array $fields): array
    {
        $full = [];
        $column = 0;
        foreach ($fields as $i => $field) {
            $next = $fields[$i + 1] ?? null;
            $full[$i] = $field['type'] === 'chips' || ($column === 0 && (! $next || $next['type'] === 'chips'));
            $column = $full[$i] ? 0 : ($column + 1) % 2;
        }

        return $full;
    }
}
