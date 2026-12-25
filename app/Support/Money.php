<?php

namespace App\Support;

/** Prices as text. Written by hand because not every web hosting has PHP's intl extension. */
class Money
{
    private const SYMBOLS = ['USD' => '$', 'EUR' => '€', 'GBP' => '£', 'CAD' => 'CA$', 'AUD' => 'A$'];

    public static function format(float|string|null $amount, string $currency = 'USD'): string
    {
        return (self::SYMBOLS[$currency] ?? "{$currency} ").number_format((float) $amount, 2);
    }
}
