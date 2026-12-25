<?php

namespace App\Http\Requests\Dashboard;

class PlanRequest extends DashboardRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'amount' => ltrim($this->string('amount')->trim()->toString(), '$'),
            'features' => $this->lines('features', 8),
            'featured' => $this->boolean('featured'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:60'],
            'amount' => ['required', 'decimal:0,2', 'min:1', 'max:99999'],
            'unit' => ['required', 'string', 'max:40'],
            'description' => ['required', 'string', 'min:10', 'max:200'],
            'features' => ['required', 'array'],
            'features.*' => ['string', 'max:120'],
            'cta' => ['required', 'string', 'max:40'],
            'featured' => ['boolean'],
        ];
    }

    protected function fieldMessages(): array
    {
        return [
            'name' => 'Enter a name.',
            'amount' => 'Enter a price, such as 49 or 49.50.',
            'unit' => 'Enter what the price is for, such as "per session".',
            'description' => 'Write a short description.',
            'features' => 'Enter at least one point.',
            'features.*.max' => 'Please make the points shorter.',
            'cta' => 'Enter a short button text.',
        ];
    }
}
