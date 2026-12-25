<?php

namespace App\Http\Requests;

use App\Support\BookingCalendar;
use App\Support\Content;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/** The remote support booking form. */
class BookingRequest extends PublicFormRequest
{
    protected $redirect = '/book#booking';

    protected function formRules(): array
    {
        return [
            'plan' => ['required', Rule::in(Content::plans()->keys())],
            'preferred_date' => ['nullable', 'string', 'max:10'],
            'preferred_hour' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:120'],
            'email' => self::EMAIL,
            'phone' => ['nullable', 'string', 'max:40'],
            'issue' => ['required', 'string', 'min:5', 'max:3000'],
            'timezone' => ['nullable', 'string', 'max:60'],
        ];
    }

    protected function formMessages(): array
    {
        return [
            'plan' => 'Please choose a plan.',
            'issue.max' => 'Please keep this under 3,000 characters.',
            'issue' => 'Please tell us briefly what needs fixing.',
        ];
    }

    /** @return array<int, callable> */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($this->filled('website_hp') || $this->day()) {
                return;
            }
            $validator->errors()->add('preferred_time', $this->filled(['preferred_date', 'preferred_hour'])
                ? 'That time can no longer be booked. Please pick another.'
                : 'Please pick a date and time.');
        }];
    }

    /** The chosen day, or null when that day and hour can't be booked. */
    public function day(): ?Carbon
    {
        $date = $this->input('preferred_date');
        $hour = $this->input('preferred_hour');

        return is_string($date) && is_numeric($hour) ? BookingCalendar::find($date, (int) $hour) : null;
    }
}
