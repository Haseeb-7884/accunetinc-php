<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Vendor;
use Illuminate\Foundation\Http\FormRequest;

/** Forms in the dashboards. The routes already check who may use them. */
abstract class DashboardRequest extends FormRequest
{
    /** @var array<int, string> */
    protected const COMMISSION = ['numeric', 'min:0', 'max:'.Vendor::MAX_COMMISSION];

    /** @var array<int, string> */
    protected const WEBSITE = ['nullable', 'string', 'max:500', 'url:http,https'];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Fields that are typed one item per line.
     *
     * @return array<int, string>
     */
    protected function lines(string $field, int $max): array
    {
        $lines = array_map('trim', preg_split('/\R/', $this->string($field)->toString()));

        return array_slice(array_values(array_filter($lines)), 0, $max);
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'commission_rate' => 'Commission must be between 0 and '.Vendor::MAX_COMMISSION.'%.',
            'website' => 'Start the link with https://',
            'max' => 'Please make this shorter.',
            ...$this->fieldMessages(),
        ];
    }

    /** @return array<string, string> */
    protected function fieldMessages(): array
    {
        return [];
    }
}
