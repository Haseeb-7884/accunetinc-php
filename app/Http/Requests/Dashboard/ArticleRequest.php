<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Article;
use Illuminate\Validation\Rule;

class ArticleRequest extends DashboardRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['active' => $this->boolean('active')]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'excerpt' => ['required', 'string', 'min:10', 'max:300'],
            'category' => ['required', Rule::in(Article::CATEGORIES)],
            'body' => ['required', 'string', 'min:20', 'max:30000'],
            'read_mins' => ['required', 'integer', 'min:1', 'max:60'],
            'published_on' => ['required', 'date_format:Y-m-d'],
            'active' => ['boolean'],
        ];
    }

    protected function fieldMessages(): array
    {
        return [
            'title' => 'Enter a title.',
            'title.max' => 'Please use a shorter title.',
            'excerpt' => 'Write one or two sentences.',
            'excerpt.max' => 'Please use at most 300 characters.',
            'category' => 'Choose a category.',
            'body' => 'Write the article.',
            'body.max' => 'This article is too long.',
            'read_mins' => 'Enter the minutes, such as 4.',
            'published_on' => 'Choose a date.',
        ];
    }
}
