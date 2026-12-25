<?php

namespace App\Checkers;

use RuntimeException;

/** A page that couldn't be loaded, with the reason as one of the constants. */
class FetchFailed extends RuntimeException
{
    public const BLOCKED = 'blocked';

    public const NOT_FOUND = 'not-found';

    public const TIMEOUT = 'timeout';

    public const CERTIFICATE = 'certificate';

    public const REDIRECTS = 'redirects';

    public const OTHER = 'other';

    public function __construct(public readonly string $reason)
    {
        parent::__construct("Fetch failed: {$reason}");
    }
}
