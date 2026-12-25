<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/** Dates as text in the dashboards, in our own time zone (San Ramon, CA). */
class Dates
{
    /** "Dec 25, 2026" */
    public static function short(Carbon $date): string
    {
        return $date->copy()->setTimezone('America/Los_Angeles')->format('M j, Y');
    }

    /** "just now", "5m ago", "3h ago", "12d ago", and after a month the date */
    public static function ago(Carbon $date): string
    {
        $minutes = (int) round(abs($date->diffInSeconds(now())) / 60);

        return match (true) {
            $minutes < 1 => 'just now',
            $minutes < 60 => "{$minutes}m ago",
            $minutes < 24 * 60 => round($minutes / 60).'h ago',
            $minutes < 30 * 24 * 60 => round($minutes / 60 / 24).'d ago',
            default => self::short($date),
        };
    }
}
