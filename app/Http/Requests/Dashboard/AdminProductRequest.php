<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Adding or editing a product in the admin area. The vendor and status are chosen only when adding. */
class AdminProductRequest extends ProductRequest
{
    /** Our own products may link to a page of this website, such as /book. */
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();
        $link = $this->string('destination_url')->trim()->toString();
        if (Str::startsWith($link, '/') && ! Str::startsWith($link, '//')) {
            $this->merge(['destination_url' => url($link)]);
        }
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'vendor_id' => [Rule::excludeIf($this->isMethod('put')), 'nullable', Rule::exists('vendors', 'id')->where('status', 'approved')],
            'commission_rate' => ['nullable', ...self::COMMISSION],
            'featured' => ['boolean'],
            'status' => [Rule::excludeIf($this->isMethod('put')), 'required', Rule::in(['draft', 'active'])],
        ];
    }

    protected function fieldMessages(): array
    {
        return [
            ...parent::fieldMessages(),
            'destination_url' => 'Use a full https:// link or a site path like /book',
            'vendor_id' => "That vendor isn't approved yet. Approve them first, or list it as Accunet's own product.",
        ];
    }
}
