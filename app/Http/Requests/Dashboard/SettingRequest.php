<?php

namespace App\Http\Requests\Dashboard;

class SettingRequest extends DashboardRequest
{
    private const LISTS = ['pay_now_gets', 'pay_later_gets', 'pay_later_terms'];

    protected function prepareForValidation(): void
    {
        foreach (self::LISTS as $list) {
            $this->merge([$list => $this->lines($list, 8)]);
        }
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $text = ['required', 'string', 'max:120'];
        $link = ['required', 'string', 'max:500', 'url:http,https'];

        return [
            'title' => $text,
            'description' => ['required', 'string', 'max:300'],
            'email' => ['required', 'string', 'email', 'max:200'],
            'street' => $text,
            'city' => $text,
            'region' => $text,
            'postal_code' => ['required', 'string', 'max:20'],
            'maps_url' => $link,
            'founded' => ['required', 'digits:4'],
            'support_app_name' => $text,
            'support_app_url' => $link,
            ...array_fill_keys(self::LISTS, ['required', 'array']),
            ...array_fill_keys(array_map(fn (string $list) => "{$list}.*", self::LISTS), ['string', 'max:160']),
        ];
    }

    protected function fieldMessages(): array
    {
        return [
            'required' => 'Please fill this in.',
            'email' => 'Enter a valid email.',
            'maps_url.url' => 'Start the link with https://',
            'support_app_url.url' => 'Start the link with https://',
            'founded.digits' => 'Enter a year, such as 2004.',
        ];
    }
}
