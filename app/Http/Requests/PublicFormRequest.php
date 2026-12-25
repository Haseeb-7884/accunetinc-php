<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** What the website's public forms check in the same way: the hidden bot field and email addresses. */
abstract class PublicFormRequest extends FormRequest
{
    /** @var array<int, string> */
    protected const EMAIL = ['required', 'string', 'max:200', 'regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/'];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Bots get no error messages to learn from; the controller drops what they send.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->filled('website_hp') ? [] : $this->formRules();
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'name.max' => 'Please use a shorter name.',
            'email' => 'Please enter a valid email address.',
            'max' => 'Please make this shorter.',
            ...$this->formMessages(),
        ];
    }

    /** @return array<string, mixed> */
    abstract protected function formRules(): array;

    /** @return array<string, string> */
    protected function formMessages(): array
    {
        return [];
    }
}
