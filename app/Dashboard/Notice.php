<?php

namespace App\Dashboard;

use Illuminate\Support\Carbon;

/** One line in the bell menu of a dashboard. */
readonly class Notice
{
    /** @param  'blue'|'gold'|'green'|'red'  $tone */
    public function __construct(
        public string $title,
        public string $text,
        public string $href,
        public Carbon $at,
        public string $tone = 'blue',
    ) {}
}
