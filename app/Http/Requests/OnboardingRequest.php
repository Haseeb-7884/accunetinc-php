<?php

namespace App\Http\Requests;

use App\Support\Content;
use App\Support\Guides;
use Illuminate\Validation\Rule;

/** The onboarding form of a service page. Its project questions come from the service's guide. */
class OnboardingRequest extends PublicFormRequest
{
    /** @return array<string, mixed> */
    public function service(): array
    {
        return Content::service($this->route('slug')) ?? abort(404);
    }

    protected function formRules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => self::EMAIL,
            'company' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'details' => ['nullable', 'string', 'max:4000'],
            'diagnosis' => ['nullable', 'string', 'max:20000'],
        ];
        foreach ($this->fields() as $field) {
            $need = ($field['required'] ?? false) ? 'required' : 'nullable';
            if ($field['type'] === 'chips') {
                $rules[$field['name']] = ['nullable', 'array'];
                $rules["{$field['name']}.*"] = [Rule::in($field['options'])];
            } else {
                $rules[$field['name']] = $field['type'] === 'select'
                    ? [$need, Rule::in($field['options'])]
                    : [$need, 'string', 'max:300'];
            }
        }

        return $rules;
    }

    protected function formMessages(): array
    {
        $messages = ['details.max' => 'Please keep this under 4,000 characters.'];
        foreach ($this->fields() as $field) {
            $messages["{$field['name']}.required"] = $field['type'] === 'select' ? 'Please choose an option.' : 'Please fill this in.';
            $messages["{$field['name']}.in"] = 'Please choose an option.';
        }

        return $messages;
    }

    /**
     * The project questions that were answered, by their label.
     *
     * @return array<string, string>
     */
    public function answers(): array
    {
        $answers = [];
        foreach ($this->fields() as $field) {
            $answer = $this->validated($field['name']);
            if ($answer) {
                $answers[$field['label']] = is_array($answer) ? implode(', ', $answer) : $answer;
            }
        }

        return $answers;
    }

    protected function getRedirectUrl(): string
    {
        return url("/services/{$this->route('slug')}#start");
    }

    /** @return array<int, array<string, mixed>> */
    private function fields(): array
    {
        return Guides::for($this->service())['fields'];
    }
}
