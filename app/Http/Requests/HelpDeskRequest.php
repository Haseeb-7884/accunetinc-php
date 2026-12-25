<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

/** The "Open a support ticket" form. */
class HelpDeskRequest extends PublicFormRequest
{
    public const CATEGORIES = [
        'Computer or software problem', 'Email & Google Workspace', 'Network & internet', 'Website',
        'Cloud & servers', 'Remote support session', 'Other',
    ];

    public const PRIORITIES = [
        'Low' => 'Question or small request',
        'Normal' => "Something isn't working right",
        'High' => 'Work is slowed down',
        'Urgent' => 'Work has stopped',
    ];

    protected $redirect = '/help-desk#ticket';

    protected function formRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => self::EMAIL,
            'company' => ['nullable', 'string', 'max:120'],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'priority' => ['required', Rule::in(array_keys(self::PRIORITIES))],
            'subject' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'system_info' => ['nullable', 'string', 'max:3000'],
        ];
    }

    protected function formMessages(): array
    {
        return [
            'category' => 'Please choose a category.',
            'priority' => 'Please choose a priority.',
            'subject.required' => 'Please add a short summary.',
            'description.max' => 'Please keep this under 5,000 characters.',
            'description' => 'Please describe the problem in a few words.',
        ];
    }
}
