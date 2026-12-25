<?php

namespace App\Checkers;

use App\Checkers\FetchFailed as Failed;
use GuzzleHttp\Psr7\Uri;

/** The Website Checker: loads one public page and reviews its security, SEO, speed and mobile basics. */
class WebsiteChecker
{
    /** @var array<int, array{id: string, status: string, value: ?string}> */
    private array $items = [];

    public function __construct(private readonly SafeFetch $fetch) {}

    /**
     * @return array{url: string, finalUrl: string, host: string, score: int, items: array<int, array{id: string, status: string, value: ?string}>}
     *
     * @throws CheckFailed
     */
    public function check(string $input): array
    {
        $typed = trim($input);
        if ($typed === '') {
            throw new CheckFailed('Please enter your website address.');
        }
        $hasScheme = preg_match('#^https?://#i', $typed) === 1;
        $start = SafeFetch::parse($hasScheme ? $typed : "https://{$typed}");
        if (! $start) {
            throw new CheckFailed("That doesn't look like a website address. Try something like yourbusiness.com");
        }
        if (! SafeFetch::isAllowed($start)) {
            throw new CheckFailed('Please enter a public website address, such as yourbusiness.com');
        }

        $page = $this->load($start, $hasScheme);
        $type = $page->header('content-type');
        if ($type !== '' && ! preg_match('/html/i', $type)) {
            throw new CheckFailed("That address didn't return a web page. Please enter your home page address.");
        }
        if ($page->status >= 400) {
            throw new CheckFailed("The site answered with an error (status {$page->status}), so we couldn't check the page. Please check the address.");
        }

        $this->items = [];
        $html = preg_replace('/<!--.*?-->/s', '', mb_scrub($page->body)) ?? '';
        $this->security($page, $html);
        $this->search($page, $html);
        $this->speed($page, $html);
        $this->mobile($html);

        return [
            'url' => (string) $start,
            'finalUrl' => (string) $page->url,
            'host' => $page->url->getHost(),
            'score' => Score::of($this->items),
            'items' => $this->items,
        ];
    }

    private function load(Uri $start, bool $hasScheme): Page
    {
        try {
            return $this->fetch->follow($start);
        } catch (Failed $e) {
            // Typed without https and the secure version failed? Try plain http once.
            if (! $hasScheme && in_array($e->reason, [Failed::TIMEOUT, Failed::REDIRECTS, Failed::OTHER], true)) {
                try {
                    return $this->fetch->follow($start->withScheme('http'));
                } catch (Failed) {
                    // Report the first problem.
                }
            }

            throw new CheckFailed(match ($e->reason) {
                Failed::BLOCKED => 'Please enter a public website address, such as yourbusiness.com',
                Failed::NOT_FOUND => "We couldn't find that website. Please check the address for typos.",
                Failed::TIMEOUT => 'The website took too long to answer. It may be down or very slow. Please try again.',
                Failed::REDIRECTS => "That address keeps redirecting, so we couldn't load the page.",
                Failed::CERTIFICATE => "The website's security certificate isn't valid, so browsers will warn visitors. Our team can fix this for you.",
                default => "We couldn't load that website. Please check the address and try again.",
            });
        }
    }

    private function security(Page $page, string $html): void
    {
        $secure = $page->url->getScheme() === 'https';
        $this->add('https', $secure ? 'pass' : 'fail', $secure ? null : 'Loads over http://');

        if ($secure) {
            $plain = $this->attempt(fn () => $this->fetch->request($page->url->withScheme('http')->withPort(null)->withPath('/')->withQuery(''), 20_000, 5));
            if ($plain) {
                $this->add('http-redirect', $plain->redirectsToHttps() ? 'pass' : 'warn', $plain->isRedirect() ? null : "http:// version doesn't redirect");
            }
        } else {
            $this->add('http-redirect', 'fail', 'No secure version to send visitors to');
        }

        $hsts = $page->header('strict-transport-security') !== '';
        $this->add('hsts', $hsts ? 'pass' : ($secure ? 'warn' : 'fail'), $hsts ? null : 'Header missing');
        $csp = $page->header('content-security-policy');
        $this->addHeader('csp', $csp !== '');
        $this->addHeader('nosniff', stripos($page->header('x-content-type-options'), 'nosniff') !== false);
        $this->addHeader('clickjacking', $page->header('x-frame-options') !== '' || stripos($csp, 'frame-ancestors') !== false);
        $this->add('referrer', $page->header('referrer-policy') !== '' || $this->meta($html, 'referrer') !== null ? 'pass' : 'warn');

        $powered = $page->header('x-powered-by');
        $server = $page->header('server');
        $leak = $powered !== '' ? "X-Powered-By: {$powered}" : (preg_match('/\d/', $server) ? "Server: {$server}" : null);
        $this->add('server-leak', $leak ? 'warn' : 'pass', $leak ? self::cut($leak, 50) : null);

        if ($secure) {
            $sheets = array_filter($this->tags($html, 'link'), fn (string $t) => stripos($this->attribute($t, 'rel') ?? '', 'stylesheet') !== false);
            $files = [...$this->tags($html, 'script'), ...$this->tags($html, 'img'), ...$this->tags($html, 'iframe'), ...$sheets];
            $insecure = count(array_filter($files, fn (string $t) => stripos($this->attribute($t, 'src') ?? $this->attribute($t, 'href') ?? '', 'http://') === 0));
            $this->add('mixed-content', $insecure ? 'fail' : 'pass', $insecure ? "{$insecure} file".($insecure > 1 ? 's' : '').' over http://' : null);
        }
    }

    private function search(Page $page, string $html): void
    {
        $title = preg_match('#<title[^>]*>(.*?)</title>#is', $html, $m) ? self::decode($m[1]) : '';
        $length = mb_strlen($title);
        $this->add('title', $title === '' ? 'fail' : ($length < 10 || $length > 65 ? 'warn' : 'pass'), $title === '' ? 'Missing' : '"'.self::cut($title)."\" ({$length} characters)");

        $length = mb_strlen($this->meta($html, 'description') ?? '');
        $this->add('description', $length === 0 ? 'fail' : ($length < 50 || $length > 165 ? 'warn' : 'pass'), $length === 0 ? 'Missing' : "{$length} characters");

        $h1 = count($this->tags($html, 'h1'));
        $this->add('h1', match ($h1) {
            1 => 'pass', 0 => 'fail', default => 'warn'
        }, match ($h1) {
            1 => null, 0 => 'No H1 found', default => "{$h1} H1 headings"
        });

        $canonical = $this->hasLink($html, 'canonical');
        $this->add('canonical', $canonical ? 'pass' : 'warn', $canonical ? null : 'Missing');
        $noindex = stripos(($this->meta($html, 'robots') ?? '').' '.$page->header('x-robots-tag'), 'noindex') !== false;
        $this->add('noindex', $noindex ? 'fail' : 'pass', $noindex ? 'Page is set to noindex' : null);

        $robots = $this->attempt(fn () => $this->fetch->follow($this->at($page, '/robots.txt'), 100_000, 5));
        $robotsOk = $robots && $robots->status === 200 && stripos($robots->body, '<html') === false && preg_match('/user-agent|sitemap|disallow|allow/i', $robots->body);
        $this->add('robots', $robotsOk ? 'pass' : 'warn', $robotsOk ? null : 'Not found');

        $listed = $robotsOk && preg_match('/^\s*sitemap:\s*(\S+)/im', $robots->body, $m) ? SafeFetch::parse($m[1]) : null;
        $sitemap = $this->attempt(fn () => $this->fetch->follow($listed ?? $this->at($page, '/sitemap.xml'), 50_000, 5));
        $sitemapOk = $sitemap && $sitemap->status === 200 && preg_match('/<(urlset|sitemapindex)\b/i', $sitemap->body);
        $this->add('sitemap', $sitemapOk ? 'pass' : 'warn', $sitemapOk ? null : 'Not found');

        $social = count(array_filter([$this->meta($html, 'og:title'), $this->meta($html, 'og:image')]));
        $this->add('social', $social === 2 ? 'pass' : 'warn', ['Missing', 'Partly set', null][$social]);
        $this->add('schema', preg_match('#application/ld\+json|itemtype=["\']https?://schema\.org#i', $html) ? 'pass' : 'warn');
    }

    private function speed(Page $page, string $html): void
    {
        $this->add('response', $page->wait < 800 ? 'pass' : ($page->wait < 1800 ? 'warn' : 'fail'), number_format($page->wait / 1000, 2, '.', '').' s');
        $kb = (int) round(strlen($page->body) / 1024);
        $this->add('page-size', $kb < 300 ? 'pass' : ($kb < 1000 ? 'warn' : 'fail'), "{$kb} KB of HTML");
        $encoding = $page->header('content-encoding');
        $this->add('compression', preg_match('/gzip|br|deflate|zstd/i', $encoding) ? 'pass' : 'warn', $encoding ?: ($kb < 10 ? null : 'Not compressed'));

        $end = stripos($html, '</head>');
        $head = substr($html, 0, $end ?: 20_000);
        $blocking = count(array_filter(
            $this->tags($head, 'script'),
            fn (string $s) => $this->attribute($s, 'src') && ! preg_match('/\s(async|defer)\b|type\s*=\s*["\']?module/i', $s),
        ));
        $this->add('blocking-scripts', $blocking <= 2 ? 'pass' : 'warn', $blocking ? "{$blocking} in the page head" : null);

        $images = $this->tags($html, 'img');
        $lazy = array_filter($images, fn (string $i) => preg_match('/loading\s*=\s*["\']?lazy/i', $i) || $this->attribute($i, 'data-src'));
        $slow = count($images) > 4 && ! $lazy;
        $this->add('lazy-images', $slow ? 'warn' : 'pass', $slow ? count($images).' images, none lazy' : null);
    }

    private function mobile(string $html): void
    {
        $viewport = preg_match('/width\s*=\s*device-width/i', $this->meta($html, 'viewport') ?? '') === 1;
        $this->add('viewport', $viewport ? 'pass' : 'fail', $viewport ? null : 'Viewport tag missing');

        $images = $this->tags($html, 'img');
        $total = count($images);
        $missing = count(array_filter($images, fn (string $i) => $this->attribute($i, 'alt') === null));
        $this->add('alt', $missing === 0 ? 'pass' : ($missing / $total > 0.5 ? 'fail' : 'warn'), $total ? "{$missing} of {$total} images missing alt" : 'No images');

        $lang = $this->attribute($this->tags($html, 'html')[0] ?? '', 'lang');
        $this->add('lang', $lang ? 'pass' : 'warn', $lang ?: 'Missing');
        $this->add('favicon', $this->hasLink($html, 'icon') ? 'pass' : 'warn');
    }

    private function add(string $id, string $status, ?string $value = null): void
    {
        $this->items[] = ['id' => $id, 'status' => $status, 'value' => $value];
    }

    private function addHeader(string $id, bool $present): void
    {
        $this->add($id, $present ? 'pass' : 'warn', $present ? null : 'Header missing');
    }

    private function at(Page $page, string $path): Uri
    {
        return $page->url->withPath($path)->withQuery('');
    }

    /** Side checks may fail without failing the whole report. */
    private function attempt(callable $load): ?Page
    {
        try {
            return $load();
        } catch (Failed) {
            return null;
        }
    }

    /** @return array<int, string> */
    private function tags(string $html, string $tag): array
    {
        return preg_match_all("/<{$tag}\\b[^>]*>/i", $html, $m) ? $m[0] : [];
    }

    private function attribute(string $tag, string $name): ?string
    {
        if (! preg_match('/\s'.preg_quote($name, '/').'\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))/i', $tag, $m, PREG_UNMATCHED_AS_NULL)) {
            return null;
        }

        return trim($m[1] ?? $m[2] ?? $m[3] ?? '');
    }

    private function meta(string $html, string $key): ?string
    {
        foreach ($this->tags($html, 'meta') as $tag) {
            if (strtolower($this->attribute($tag, 'name') ?? $this->attribute($tag, 'property') ?? '') === $key) {
                return self::decode($this->attribute($tag, 'content') ?? '');
            }
        }

        return null;
    }

    private function hasLink(string $html, string $rel): bool
    {
        foreach ($this->tags($html, 'link') as $tag) {
            if (preg_match("/\\b{$rel}\\b/i", $this->attribute($tag, 'rel') ?? '')) {
                return true;
            }
        }

        return false;
    }

    private static function decode(string $text): string
    {
        return trim(preg_replace('/[\s\x{A0}]+/u', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
    }

    private static function cut(string $text, int $length = 70): string
    {
        return mb_strlen($text) > $length ? mb_substr($text, 0, $length - 1).'…' : $text;
    }
}
