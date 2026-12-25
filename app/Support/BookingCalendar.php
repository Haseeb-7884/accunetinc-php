<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/** The days and hours a remote session can be booked, in our own time zone (San Ramon, CA). */
class BookingCalendar
{
    private const TIMEZONE = 'America/Los_Angeles';

    public const HOURS = [9, 10, 11, 12, 13, 14, 15, 16, 17];

    /** How many weekdays are offered. */
    private const DAYS_AHEAD = 10;

    /**
     * The next weekdays, starting today if there is still a time left.
     *
     * @return array<int, Carbon>
     */
    public static function days(): array
    {
        $days = [];
        for ($day = self::now()->startOfDay(); count($days) < self::DAYS_AHEAD; $day = $day->copy()->addDay()) {
            if ($day->isWeekday() && ! self::isGone($day, max(self::HOURS))) {
                $days[] = $day;
            }
        }

        return $days;
    }

    /** Sessions need at least an hour's notice. */
    public static function isGone(Carbon $day, int $hour): bool
    {
        return $hour <= self::lastGoneHour($day);
    }

    /** The latest hour of a day that can no longer be booked, or -1 when the whole day is free. */
    public static function lastGoneHour(Carbon $day): int
    {
        return $day->isSameDay(self::now()) ? self::now()->hour + 1 : -1;
    }

    /** The offered day with this date (2026-12-28), if that hour can still be booked. */
    public static function find(string $date, int $hour): ?Carbon
    {
        foreach (self::days() as $day) {
            if ($day->toDateString() === $date) {
                return in_array($hour, self::HOURS, true) && ! self::isGone($day, $hour) ? $day : null;
            }
        }

        return null;
    }

    /** 14 → "2:00 PM" */
    public static function hourLabel(int $hour): string
    {
        return (($hour + 11) % 12 + 1).':00 '.($hour < 12 ? 'AM' : 'PM');
    }

    /** "Monday, December 28, 2026 at 2:00 PM Pacific Time" */
    public static function describe(Carbon $day, int $hour): string
    {
        return $day->format('l, F j, Y').' at '.self::hourLabel($hour).' Pacific Time';
    }

    public static function isToday(Carbon $day): bool
    {
        return $day->isSameDay(self::now());
    }

    private static function now(): Carbon
    {
        return Carbon::now(self::TIMEZONE);
    }
}
