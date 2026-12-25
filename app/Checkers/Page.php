<?php

namespace App\Checkers;

use Psr\Http\Message\UriInterface;

/** One answer from a web server. */
class Page
{
    /**
     * @param  array<string, string>  $headers  names in lower case
     * @param  int  $wait  milliseconds until the server started answering
     */
    public function __construct(
        public readonly UriInterface $url,
        public readonly int $status,
        public readonly array $headers,
        public readonly string $body,
        public readonly int $wait,
    ) {}

    public function header(string $name): string
    {
        return $this->headers[$name] ?? '';
    }

    public function isRedirect(): bool
    {
        return $this->status >= 300 && $this->status < 400;
    }

    public function redirectsToHttps(): bool
    {
        return $this->isRedirect() && preg_match('/^https:/i', $this->header('location')) === 1;
    }
}
