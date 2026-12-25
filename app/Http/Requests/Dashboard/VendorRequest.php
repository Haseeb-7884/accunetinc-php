<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Vendor;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

/** Adding a vendor in the admin area. */
class VendorRequest extends DashboardRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['email' => strtolower($this->string('email')->trim())]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'company' => ['required', 'string', 'min:2', 'max:140'],
            'contact_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:200', Rule::unique('vendors')],
            'phone' => ['nullable', 'string', 'max:40'],
            'website' => self::WEBSITE,
            'category' => ['nullable', Rule::in(Vendor::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:2000'],
            'commission_rate' => ['required', ...self::COMMISSION],
            'approve' => ['boolean'],
        ];
    }

    /** @return array<string, mixed> */
    public function details(): array
    {
        return Arr::except($this->validated(), ['commission_rate', 'approve']);
    }

    protected function fieldMessages(): array
    {
        return [
            'company' => 'Enter the company name.',
            'contact_name' => 'Enter a contact name.',
            'email' => 'Enter a valid email.',
            'email.unique' => 'A vendor with this email already exists.',
        ];
    }
}
