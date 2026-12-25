<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Vendor;
use Illuminate\Validation\Rule;

/** A vendor's own company details. */
class ProfileRequest extends DashboardRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'company' => ['required', 'string', 'min:2', 'max:140'],
            'contact_name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'website' => self::WEBSITE,
            'category' => ['nullable', Rule::in(Vendor::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function fieldMessages(): array
    {
        return [
            'company' => 'Enter your company name.',
            'contact_name' => 'Enter a contact name.',
        ];
    }
}
