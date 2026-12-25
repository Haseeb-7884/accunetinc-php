<?php

namespace App\Checkers;

/** Turns a list of checks into a score out of 100: a pass counts fully and a warning half. */
class Score
{
    /** @param array<int, array{status: string}> $items */
    public static function of(array $items): int
    {
        $graded = array_filter($items, fn (array $i) => $i['status'] !== 'info');
        $points = array_sum(array_map(fn (array $i) => match ($i['status']) {
            'pass' => 1, 'warn' => 0.5, default => 0
        }, $graded));

        return $graded ? (int) round(100 * $points / count($graded)) : 0;
    }
}
