<?php

namespace App\Http\Requests\Dashboard;

use Closure;
use Illuminate\Support\Str;

class ServiceRequest extends DashboardRequest
{
    public const ICONS = ['web', 'mail', 'cloud', 'ai', 'phone', 'shield', 'support', 'server', 'code', 'chart', 'network'];

    protected function prepareForValidation(): void
    {
        $this->merge([
            'points' => $this->lines('points', 6),
            'sort' => $this->input('sort') ?? 100,
            'active' => $this->boolean('active'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:80'],
            'summary' => ['required', 'string', 'min:10', 'max:400'],
            'points' => ['array'],
            'points.*' => ['string', 'max:100'],
            'icon' => ['required', 'in:'.implode(',', self::ICONS)],
            'price_label' => ['nullable', 'string', 'max:60'],
            'cta_label' => ['nullable', 'string', 'max:40'],
            'cta_url' => ['nullable', 'string', 'max:300', function (string $attribute, string $link, Closure $fail) {
                if (! Str::isUrl($link, ['http', 'https']) && ! preg_match('#^/(?!/)#', $link)) {
                    $fail('Use https:// or a path like /book');
                }
            }],
            'sort' => ['integer', 'min:0', 'max:9999'],
            'active' => ['boolean'],
        ];
    }

    protected function fieldMessages(): array
    {
        return [
            'title' => 'Enter a service name.',
            'title.max' => 'Please use a shorter name.',
            'summary' => 'Write a short description.',
            'summary.max' => 'Please use at most 400 characters.',
            'points.*.max' => 'Please make the key points shorter.',
            'sort' => 'Enter a number, such as 10.',
        ];
    }
}
