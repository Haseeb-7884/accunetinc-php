<?php

namespace App\Checkers;

/** What a visitor typed in the email or hosting checker. */
class DomainInput
{
    /**
     * The domain in "you@acme.com", "https://www.acme.com/page" or "acme.com".
     *
     * @throws CheckFailed
     */
    public static function domain(string $input): string
    {
        $text = strtolower(trim($input));
        if (str_contains($text, '@') && ! str_contains($text, '/')) {
            $text = substr($text, strrpos($text, '@') + 1);
        }
        $text = preg_replace('#^[a-z]+://#', '', $text);
        $text = preg_replace('/:\d+$/', '', preg_split('#[/?\#]#', $text)[0]);
        $text = preg_replace('/\.$/', '', $text);

        if (! preg_match('/^(?=.{4,253}$)([a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/D', $text)) {
            throw new CheckFailed('Please enter a domain, such as yourbusiness.com');
        }
        if (preg_match('/\.(local|localhost|internal|lan|home|corp|test|invalid|example)$/', $text)) {
            throw new CheckFailed('Please enter a public domain, such as yourbusiness.com');
        }

        return $text;
    }

    /** The full email address, when that is what was typed. */
    public static function address(string $input): ?string
    {
        $text = strtolower(trim($input));

        return preg_match('/^[^\s@\/]+@[^\s@\/]+$/', $text) ? mb_substr($text, 0, 120) : null;
    }
}
