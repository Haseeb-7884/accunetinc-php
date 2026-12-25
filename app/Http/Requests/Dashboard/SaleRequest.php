<?php

namespace App\Http\Requests\Dashboard;

/** A vendor reports a sale by hand. */
class SaleRequest extends DashboardRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'product_id' => ['nullable', 'uuid'],
            'order_ref' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999'],
            'click_id' => ['nullable', 'uuid'],
        ];
    }

    protected function fieldMessages(): array
    {
        return [
            'product_id' => 'Choose one of your products.',
            'order_ref' => 'Enter your order number.',
            'amount' => 'Enter the sale amount.',
            'click_id' => "That click ID doesn't look right.",
        ];
    }
}
