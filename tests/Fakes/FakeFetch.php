<?php

namespace Tests\Fakes;

use App\Checkers\FetchFailed;
use App\Checkers\Page;
use App\Checkers\SafeFetch;
use Psr\Http\Message\UriInterface;

/** Answers from a list of pages instead of the internet: url => [status, headers, body]. */
class FakeFetch extends SafeFetch
{
    /** @param array<string, array{0: int, 1?: array<string, string>, 2?: string}> $pages */
    public function __construct(private readonly array $pages) {}

    public function request(UriInterface $url, int $limit = 0, int $timeout = 0): Page
    {
        if (! self::isAllowed($url)) {
            throw new FetchFailed(FetchFailed::BLOCKED);
        }
        $page = $this->pages[(string) $url] ?? throw new FetchFailed(FetchFailed::NOT_FOUND);

        return new Page($url, $page[0], $page[1] ?? [], $page[2] ?? '', 100);
    }
}
