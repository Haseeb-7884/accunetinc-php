<?php

namespace App\Checkers;

use GuzzleHttp\Psr7\Exception\MalformedUriException;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Psr\Http\Message\UriInterface;

/**
 * Opens web pages at addresses that visitors type. Because our server makes the request, it
 * must never reach private or internal addresses. Every host (redirects included) is resolved
 * and checked first, and the connection is then pinned to exactly the addresses we checked,
 * so a DNS trick can't point it somewhere it shouldn't go.
 */
class SafeFetch
{
    private const MAX_BYTES = 2_000_000;

    /** All pages of one check together, in seconds, so a slow site can't hold up the server. */
    private const BUDGET = 24;

    private ?float $deadline = null;

    /** Turns "example.com/page" or a full address into a URL, or null when it isn't one. */
    public static function parse(string $address): ?UriInterface
    {
        try {
            $url = new Uri($address);
        } catch (MalformedUriException) {
            return null;
        }
        $host = $url->getHost();
        if ($host !== '' && preg_match('/[^\x20-\x7e]/', $host) && function_exists('idn_to_ascii')) {
            $url = $url->withHost(idn_to_ascii($host) ?: '');
        }

        if ($url->getHost() === '') {
            return null;
        }

        return $url->withPath($url->getPath() ?: '/')->withFragment('');
    }

    public static function isAllowed(UriInterface $url): bool
    {
        if (! in_array($url->getScheme(), ['http', 'https'], true) || $url->getUserInfo() !== '') {
            return false;
        }
        if (! in_array($url->getPort(), [null, 80, 443], true)) {
            return false;
        }
        $host = trim($url->getHost(), '[]');
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return self::isPublic($host);
        }

        return preg_match('/^[a-z0-9_-]+(\.[a-z0-9_-]+)+\.?$/i', $host) === 1
            && preg_match('/\.(local|localhost|internal|lan|home|corp)\.?$/i', $host) === 0;
    }

    /** True for addresses on the public internet; false for private, internal and reserved ones. */
    public static function isPublic(string $ip): bool
    {
        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return false;
        }
        $bytes = array_values(unpack('C*', inet_pton($ip)));
        [$a, $b, $c] = $bytes;

        if (count($bytes) === 4) {
            return ! ($a === 0 || $a === 10 || $a === 127 || $a >= 224
                || ($a === 100 && $b >= 64 && $b <= 127)
                || ($a === 169 && $b === 254)
                || ($a === 192 && $b === 0)
                || ($a === 198 && ($b === 18 || $b === 19)));
        }

        // Public IPv6 is 2000::/3. Leave out the ranges that carry an IPv4 address inside
        // (2001::/32 and 2002::/16) and the documentation range (2001:db8::/32).
        return ($a & 0xE0) === 0x20
            && ! ($a === 0x20 && $b === 0x02)
            && ! ($a === 0x20 && $b === 0x01 && $c === 0x00 && $bytes[3] === 0x00)
            && ! ($a === 0x20 && $b === 0x01 && $c === 0x0D && $bytes[3] === 0xB8);
    }

    /**
     * The addresses of a host, refused as a whole if any of them isn't public.
     *
     * @return array<int, string>
     *
     * @throws FetchFailed
     */
    public function resolve(string $host): array
    {
        $host = trim($host, '[]');
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $ips = [$host];
        } else {
            $ips = gethostbynamel($host) ?: array_column(@dns_get_record($host, DNS_AAAA) ?: [], 'ipv6');
        }
        if (! $ips) {
            throw new FetchFailed(FetchFailed::NOT_FOUND);
        }
        foreach ($ips as $ip) {
            if (! self::isPublic($ip)) {
                throw new FetchFailed(FetchFailed::BLOCKED);
            }
        }

        return $ips;
    }

    /**
     * Loads a page, following up to five redirects.
     *
     * @throws FetchFailed
     */
    public function follow(UriInterface $url, int $limit = self::MAX_BYTES, int $timeout = 9): Page
    {
        for ($i = 0; $i <= 5; $i++) {
            $page = $this->request($url, $limit, $timeout);
            if (! $page->isRedirect() || $page->header('location') === '') {
                return $page;
            }
            $next = self::parse((string) $this->join($url, $page->header('location')));
            $url = $next ?? throw new FetchFailed(FetchFailed::OTHER);
        }

        throw new FetchFailed(FetchFailed::REDIRECTS);
    }

    /**
     * Loads one address without following redirects.
     *
     * @throws FetchFailed
     */
    public function request(UriInterface $url, int $limit = self::MAX_BYTES, int $timeout = 9): Page
    {
        if (! self::isAllowed($url)) {
            throw new FetchFailed(FetchFailed::BLOCKED);
        }
        $this->deadline ??= microtime(true) + self::BUDGET;
        $left = $this->deadline - microtime(true);
        if ($left < 0.5) {
            throw new FetchFailed(FetchFailed::TIMEOUT);
        }

        $host = $url->getHost();
        $port = $url->getPort() ?? ($url->getScheme() === 'https' ? 443 : 80);
        $addresses = implode(',', array_map(fn (string $ip) => str_contains($ip, ':') ? "[{$ip}]" : $ip, $this->resolve($host)));

        $headers = [];
        $body = '';
        $full = false;
        $curl = curl_init();
        curl_setopt_array($curl, $this->options() + [
            CURLOPT_URL => (string) $url,
            CURLOPT_RESOLVE => ["{$host}:{$port}:{$addresses}"],
            CURLOPT_PROXY => '',
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT_MS => (int) (min($timeout, $left) * 1000),
            CURLOPT_NOSIGNAL => true,
            CURLOPT_ENCODING => '',
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; AccunetSiteCheck/1.0; +'.url('/services/website-development').')',
            CURLOPT_HTTPHEADER => ['Accept: text/html,application/xhtml+xml,*/*;q=0.8', 'Accept-Language: en'],
            CURLOPT_HEADERFUNCTION => function ($curl, string $line) use (&$headers): int {
                if (str_starts_with($line, 'HTTP/')) {
                    $headers = [];
                } elseif (str_contains($line, ':')) {
                    [$name, $value] = explode(':', $line, 2);
                    $name = strtolower(trim($name));
                    $value = mb_scrub(trim($value));
                    $headers[$name] = isset($headers[$name]) && $name !== 'location' ? "{$headers[$name]}, {$value}" : $value;
                }

                return strlen($line);
            },
            CURLOPT_WRITEFUNCTION => function ($curl, string $chunk) use (&$body, &$full, $limit): int {
                $body .= $chunk;
                if (strlen($body) > $limit) {
                    $body = substr($body, 0, $limit);
                    $full = true;

                    return 0; // Enough to review: stop the download.
                }

                return strlen($chunk);
            },
        ]);
        curl_exec($curl);
        $error = curl_errno($curl);
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $wait = (int) round(curl_getinfo($curl, CURLINFO_STARTTRANSFER_TIME) * 1000);

        // A page that started arriving and then broke off can still be reviewed.
        if ($error && ! $full && ! ($status && $body !== '')) {
            throw new FetchFailed(match ($error) {
                CURLE_COULDNT_RESOLVE_HOST => FetchFailed::NOT_FOUND,
                CURLE_OPERATION_TIMEOUTED => FetchFailed::TIMEOUT,
                CURLE_SSL_CACERT, 51 => FetchFailed::CERTIFICATE,
                default => FetchFailed::OTHER,
            });
        }

        return new Page($url, $status, $headers, $body, $wait);
    }

    /** Extra connection settings; tests use this to trust their own certificate. */
    protected function options(): array
    {
        return [];
    }

    private function join(UriInterface $base, string $location): UriInterface
    {
        try {
            return UriResolver::resolve($base, new Uri($location));
        } catch (MalformedUriException) {
            throw new FetchFailed(FetchFailed::OTHER);
        }
    }
}
