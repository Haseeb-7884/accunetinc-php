<?php

namespace App\Http\Requests;

use App\Models\Vendor;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** The "Apply to become a vendor partner" form. */
class VendorApplicationRequest extends PublicFormRequest
{
    protected $redirect = '/partners#apply';

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower($this->input('email'))]);
        }
    }

    protected function formRules(): array
    {
        return [
            'company' => ['required', 'string', 'max:160'],
            'contact_name' => ['required', 'string', 'max:120'],
            'email' => [...self::EMAIL, Rule::unique(Vendor::class)],
            'phone' => ['nullable', 'string', 'max:40'],
            'website' => ['required', 'string', 'max:300', 'regex:/^https?:\/\/\S+\.\S+$/i'],
            'category' => ['nullable', Rule::in(Vendor::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:2000'],
            'agree' => ['accepted'],
        ];
    }

    protected function formMessages(): array
    {
        return [
            'company.required' => 'Please enter your company name.',
            'contact_name.required' => 'Please enter your name.',
            'email.unique' => 'We already have an application for this email address.',
            'website.max' => 'Please use a shorter address.',
            'website' => 'Please enter your website, starting with https://',
            'category' => 'Please choose a category.',
            'description.max' => 'Please keep this under 2,000 characters.',
            'agree' => 'Please accept the partner terms.',
        ];
    }
}
