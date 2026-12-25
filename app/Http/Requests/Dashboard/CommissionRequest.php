<?php

namespace App\Http\Requests\Dashboard;

/** The commission of a vendor or product. A product can also go back to its vendor's rate (empty). */
class CommissionRequest extends DashboardRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['commission_rate' => [$this->route('product') ? 'nullable' : 'required', ...self::COMMISSION]];
    }

    public function rate(): ?float
    {
        $rate = $this->validated('commission_rate');

        return $rate === null ? null : round((float) $rate, 2);
    }
}
