<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Faq;
use Illuminate\Validation\Rule;

class FaqRequest extends DashboardRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'home' => $this->boolean('home'),
            'active' => $this->boolean('active'),
            'sort' => $this->input('sort') ?? 100,
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'topic' => ['required', Rule::in(array_keys(Faq::TOPICS))],
            'question' => ['required', 'string', 'min:5', 'max:200'],
            'answer' => ['required', 'string', 'min:5', 'max:2000'],
            'home' => ['boolean'],
            'active' => ['boolean'],
            'sort' => ['integer', 'min:0', 'max:9999'],
        ];
    }

    protected function fieldMessages(): array
    {
        return [
            'topic' => 'Choose a topic.',
            'question' => 'Enter the question.',
            'question.max' => 'Please use a shorter question.',
            'answer' => 'Write the answer.',
            'answer.max' => 'Please use at most 2,000 characters.',
            'sort' => 'Enter a number, such as 10.',
        ];
    }
}
