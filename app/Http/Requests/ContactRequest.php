<?php

namespace App\Http\Requests;

class ContactRequest extends PublicFormRequest
{
    // Without JavaScript the page reloads: come back to the form, not the top of the page.
    protected $redirect = '/#contact';

    protected function formRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => self::EMAIL,
            'service' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    protected function formMessages(): array
    {
        return [
            'message.required' => 'Please tell us a little about your project.',
            'message.max' => 'Please keep your message under 5,000 characters.',
        ];
    }
}
