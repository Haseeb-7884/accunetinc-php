<?php

namespace App\Checkers;

use GuzzleHttp\Psr7\Uri;
use Illuminate\Support\Str;

/** The Cloud Hosting Checker: where a site runs, and how its HTTPS, certificate, CDN and DNS look. */
class HostingChecker
{
    private const HOSTS = [
        '/cloudfront\.net$/' => 'Amazon Web Services (CloudFront)',
        '/(elb|elasticbeanstalk|awsglobalaccelerator|amplifyapp|amazonaws)\.com$/' => 'Amazon Web Services',
        '/(azurewebsites\.net|azurefd\.net|azureedge\.net|trafficmanager\.net|cloudapp\.azure\.com|cloudapp\.net|azurestaticapps\.net|windows\.net)$/' => 'Microsoft Azure',
        '/(googleusercontent\.com|appspot\.com|run\.app|web\.app|firebaseapp\.com|ghs\.googlehosted\.com|googlehosted\.com|1e100\.net)$/' => 'Google Cloud',
        '/(vercel-dns\.com|vercel\.app|now\.sh)$/' => 'Vercel',
        '/(netlify\.app|netlify\.com|netlifyglobalcdn\.com)$/' => 'Netlify',
        '/(cloudflare\.net|pages\.dev|workers\.dev)$/' => 'Cloudflare',
        '/(herokuapp\.com|herokudns\.com)$/' => 'Heroku',
        '/(digitaloceanspaces\.com|ondigitalocean\.app)$/' => 'DigitalOcean',
        '/github\.io$/' => 'GitHub Pages',
        '/(wpengine\.com|wpenginepowered\.com)$/' => 'WP Engine',
        '/(fastly\.net|fastlylb\.net)$/' => 'Fastly',
        '/(akamaiedge\.net|akamai\.net|edgekey\.net|edgesuite\.net)$/' => 'Akamai',
        '/secureserver\.net$/' => 'GoDaddy',
        '/(shopify\.com|myshopify\.com)$/' => 'Shopify',
        '/squarespace\.com$/' => 'Squarespace',
        '/(wixdns\.net|wix\.com)$/' => 'Wix',
        '/(linode\.com|linodeusercontent\.com)$/' => 'Akamai Cloud (Linode)',
        '/(hostgator\.com|bluehost\.com|websitewelcome\.com|unifiedlayer\.com)$/' => 'Newfold (Bluehost / HostGator)',
    ];

    private const DNS_HOSTS = [
        '/awsdns/' => 'Amazon Route 53',
        '/azure-dns\.(com|net|org|info)$/' => 'Azure DNS',
        '/googledomains\.com$/' => 'Google Cloud DNS',
        '/cloudflare\.com$/' => 'Cloudflare',
        '/domaincontrol\.com$/' => 'GoDaddy',
        '/registrar-servers\.com$/' => 'Namecheap',
        '/vercel-dns\.com$/' => 'Vercel',
        '/nsone\.net$/' => 'NS1',
        '/dnsmadeeasy\.com$/' => 'DNS Made Easy',
        '/ultradns\.(com|net|org|biz)$/' => 'UltraDNS',
        '/digitalocean\.com$/' => 'DigitalOcean',
        '/wixdns\.net$/' => 'Wix',
    ];

    /** @var array<int, array<string, ?string>> */
    private array $items = [];

    public function __construct(
        private readonly DnsLookup $dns,
        private readonly SafeFetch $fetch,
        private readonly TlsProbe $tls,
    ) {}

    /**
     * @return array<string, mixed>
     *
     * @throws CheckFailed
     * @throws DnsUnavailable
     */
    public function check(string $input): array
    {
        [$host, $v4, $v6] = $this->locate(DomainInput::domain($input));
        $apex = preg_replace('/^www\./', '', $host);

        $dns = $this->records($host, $apex, $v4[0] ?? null);
        $tls = $this->tls->run($host);
        $page = $this->attempt(fn () => $this->fetch->follow(new Uri("https://{$host}/"), 200_000));
        $plain = $this->attempt(fn () => $this->fetch->request(new Uri("http://{$host}/"), 20_000, 5));

        $cdn = $this->cdn($dns['chain'], $page);
        $provider = $this->host($dns['chain'], $dns['reverse'], $page) ?? ($cdn === 'Cloudflare' ? 'Behind Cloudflare (origin hidden)' : null);
        $dnsHost = self::pick($dns['ns'], self::DNS_HOSTS) ?? $dns['ns'][0] ?? 'Unknown';

        $this->items = [];
        $this->location($provider, $dns['reverse'], $dnsHost, count($v4), count($v6));
        $this->security($apex, $tls, $page, $plain, $dns['caa']);
        $this->performance($tls, $page, $cdn);

        return [
            'kind' => 'cloud',
            'domain' => $host,
            'headline' => $provider ?? 'Host not recognised',
            'sub' => (preg_match('/Amazon|Azure|Google Cloud/', $provider ?? '') ? 'Running on a major cloud. ' : '')."DNS by {$dnsHost}".($cdn ? ", served through {$cdn}" : '').'.',
            'score' => Score::of($this->items),
            'items' => $this->items,
            'address' => null,
        ];
    }

    /**
     * Finds the site's addresses, using www. if the bare domain has none.
     *
     * @return array{0: string, 1: array<int, string>, 2: array<int, string>}
     */
    private function locate(string $host): array
    {
        foreach (array_unique([$host, 'www.'.preg_replace('/^www\./', '', $host)]) as $name) {
            $found = $this->dns->many(['4' => [$name, 'A'], '6' => [$name, 'AAAA']], ['6']);
            $v4 = $found['4'] ?? [];
            $v6 = $found['6'] ?? [];
            if (! $v4 && ! $v6) {
                continue;
            }
            foreach ([...$v4, ...$v6] as $ip) {
                if (! SafeFetch::isPublic($ip)) {
                    throw new CheckFailed('Please enter a public domain, such as yourbusiness.com');
                }
            }

            return [$name, $v4, $v6];
        }

        throw new CheckFailed("We couldn't find a website at that address. Please check the spelling.");
    }

    /**
     * Name servers live on the registered domain and CAA records apply to every name below
     * them, so both are looked up on the name and each of its parents; the closest one counts.
     *
     * @return array{chain: array<int, string>, ns: array<int, string>, caa: array<int, string>, reverse: array<int, string>}
     */
    private function records(string $host, string $apex, ?string $ip): array
    {
        $questions = ['cname' => [$host, 'CNAME']];
        if ($ip) {
            $questions['reverse'] = [implode('.', array_reverse(explode('.', $ip))).'.in-addr.arpa', 'PTR'];
        }
        $labels = explode('.', $apex);
        for ($i = 0; $i < count($labels) - 1; $i++) {
            $name = implode('.', array_slice($labels, $i));
            $questions["ns-{$i}"] = [$name, 'NS'];
            $questions["caa-{$i}"] = [$name, 'CAA'];
        }
        $found = $this->dns->many($questions, array_map(strval(...), array_keys($questions)));
        $closest = function (string $type) use ($found): array {
            foreach ($found as $key => $records) {
                if (str_starts_with($key, $type) && $records) {
                    return $records;
                }
            }

            return [];
        };

        // Follow the CNAME chain a few steps.
        $chain = [];
        $next = $found['cname'][0] ?? null;
        while ($next && count($chain) < 6) {
            $chain[] = $next;
            $next = $this->dns->one($next, 'CNAME', optional: true)[0] ?? null;
        }

        return ['chain' => $chain, 'ns' => $closest('ns-'), 'caa' => $closest('caa-'), 'reverse' => $found['reverse'] ?? []];
    }

    /** @param array<int, string> $chain */
    private function cdn(array $chain, ?Page $page): ?string
    {
        $has = fn (string $name) => ($page?->header($name) ?? '') !== '';
        $server = strtolower($page?->header('server') ?? '');
        $via = strtolower($page?->header('via') ?? '');

        return match (true) {
            $has('cf-ray') => 'Cloudflare',
            $has('x-amz-cf-id') || str_contains($via, 'cloudfront') => 'Amazon CloudFront',
            $has('x-azure-ref') || $has('x-msedge-ref') => 'Azure Front Door',
            str_contains($via, 'google') || $has('x-goog-generation') || in_array($server, ['gws', 'google frontend'], true) => 'Google Cloud CDN',
            $has('x-vercel-id') => 'Vercel Edge Network',
            $has('x-nf-request-id') => 'Netlify Edge',
            str_contains($page?->header('x-served-by') ?? '', 'cache-') => 'Fastly',
            $has('x-akamai-transformed') || str_contains($server, 'akamai') => 'Akamai',
            preg_match('/cloudfront|akamai|fastly|azureedge|azurefd/', implode(' ', $chain)) === 1 => self::pick($chain, self::HOSTS),
            default => null,
        };
    }

    /**
     * The hosting company: CNAMEs first, then the server's answer, then the owner of the IP address.
     *
     * @param  array<int, string>  $chain
     * @param  array<int, string>  $reverse
     */
    private function host(array $chain, array $reverse, ?Page $page): ?string
    {
        $has = fn (string $name) => ($page?->header($name) ?? '') !== '';
        $server = strtolower($page?->header('server') ?? '');

        return self::pick($chain, self::HOSTS) ?? match (true) {
            preg_match('/amazons3|awselb/', $server) || $has('x-amz-request-id') || $has('x-amz-cf-id') => 'Amazon Web Services',
            $has('x-azure-ref') || (preg_match('/microsoft-iis|azure/', $server) && $has('x-ms-request-id')) => 'Microsoft Azure',
            $has('x-vercel-id') => 'Vercel',
            $has('x-nf-request-id') => 'Netlify',
            preg_match('/google frontend|gws/', $server) || $has('x-cloud-trace-context') => 'Google Cloud',
            default => self::pick($reverse, self::HOSTS),
        };
    }

    /** @param array<int, string> $reverse */
    private function location(?string $provider, array $reverse, string $dnsHost, int $v4, int $v6): void
    {
        $this->add('host', 'Where it runs', 'Hosting provider', 'info',
            $provider ?? ($reverse ? 'Not recognised ('.Str::limit($reverse[0], 49, '…').')' : 'Not recognised'),
            "Worked out from your DNS records, the server's answer and the owner of its IP address. A CDN in front of a site can hide the real host.",
        );
        $this->add('dns-host', 'Where it runs', 'DNS provider', 'info', $dnsHost,
            'The company that answers DNS lookups for your domain. Fast, reliable DNS keeps your site and email reachable.',
        );
        $this->add('ipv6', 'Where it runs', 'IPv6 support', $v6 ? 'pass' : 'warn',
            "{$v4} IPv4, {$v6} IPv6 ".Str::plural('address', $v6),
            'A growing share of mobile and home networks prefer IPv6. Supporting it can make your site faster for them.',
            'Turn on IPv6 at your host or CDN (one setting on CloudFront, Azure Front Door, Google Cloud load balancers and Cloudflare).',
        );
    }

    /**
     * @param  array{protocol: ?string, alpn: ?string, expires: ?int, issuer: ?string, trusted: bool, error: ?string}  $tls
     * @param  array<int, string>  $caa
     */
    private function security(string $apex, array $tls, ?Page $page, ?Page $plain, array $caa): void
    {
        $days = $tls['expires'] ? (int) floor(($tls['expires'] - now()->timestamp) / 86400) : null;
        $this->add('cert', 'Security', 'SSL certificate',
            match (true) {
                ! $tls['protocol'], ! $tls['trusted'], $days === null, $days < 7 => 'fail',
                $days < 21 => 'warn',
                default => 'pass',
            },
            match (true) {
                ! $tls['protocol'] => 'No secure connection on port 443',
                ! $tls['trusted'] => "Not trusted ({$tls['error']})",
                default => ($tls['issuer'] ?? 'Valid').", expires in {$days} ".Str::plural('day', $days ?? 0),
            },
            'An expired or untrusted certificate makes browsers show a full-page security warning, and most visitors leave.',
            "Renew the certificate or turn on automatic renewal (AWS Certificate Manager, Azure managed certificates, Google-managed certificates and Let's Encrypt all renew for free).",
        );
        $this->add('tls', 'Security', 'Modern TLS version',
            in_array($tls['protocol'], ['TLSv1.2', 'TLSv1.3'], true) ? 'pass' : 'fail',
            $tls['protocol'] ?? 'No connection',
            'TLS 1.2 and 1.3 are the secure versions of the protocol behind HTTPS. Older versions are blocked by modern browsers.',
            'Set the minimum TLS version to 1.2 on your load balancer, CDN or web server.',
        );
        $redirects = $plain?->redirectsToHttps() ?? false;
        $this->add('redirect', 'Security', 'HTTP sends visitors to HTTPS',
            $redirects || ! $plain ? 'pass' : 'warn',
            $redirects ? null : ($plain ? "http:// answers with status {$plain->status}" : 'http:// is closed'),
            'People and old links that use http:// should land on the secure version of your site.',
            'Add a permanent (301) redirect from http:// to https:// at your load balancer, CDN or web server.',
        );
        $hsts = $page?->header('strict-transport-security') ?? '';
        $this->add('hsts', 'Security', 'HSTS header',
            $hsts !== '' ? 'pass' : 'warn',
            $hsts !== '' ? Str::limit($hsts, 49, '…') : ($page ? 'Header missing' : "Couldn't load the page"),
            'HSTS tells browsers to always use HTTPS for your site, which blocks a common way of hijacking the first visit.',
            'Add Strict-Transport-Security: max-age=31536000; includeSubDomains at your CDN or web server.',
        );
        $this->add('caa', 'Security', 'CAA record (who may issue certificates)',
            $caa ? 'pass' : 'warn',
            $caa ? (Str::limit(implode(', ', array_unique(array_filter($caa))), 59, '…') ?: count($caa).' '.Str::plural('record', count($caa))) : 'Missing',
            "A CAA record lists the only certificate authorities allowed to issue certificates for your domain, so an attacker can't get one elsewhere.",
            "Add CAA records on {$apex} for the authorities you use, e.g. amazon.com, pki.goog, digicert.com or letsencrypt.org.",
        );
    }

    /** @param array{protocol: ?string, alpn: ?string} $tls */
    private function performance(array $tls, ?Page $page, ?string $cdn): void
    {
        $http2 = $tls['alpn'] === 'h2';
        $this->add('http2', 'Performance', 'HTTP/2',
            $http2 ? 'pass' : ($tls['protocol'] ? 'warn' : 'fail'),
            $http2 ? 'Supported' : ($tls['protocol'] ? 'Only HTTP/1.1' : 'No connection'),
            "HTTP/2 loads all of a page's files over one connection at the same time, which makes pages noticeably faster.",
            'Turn on HTTP/2 at your load balancer or CDN, or put a CDN in front of the site.',
        );
        $this->add('cdn', 'Performance', 'Content delivery network (CDN)', $cdn ? 'pass' : 'warn', $cdn ?? 'None detected',
            'A CDN serves your site from locations close to each visitor, which cuts load time and absorbs traffic spikes and attacks.',
            'Put a CDN in front of the site: CloudFront on AWS, Azure Front Door, Cloud CDN on Google Cloud, or Cloudflare.',
        );
        if (! $page) {
            $this->add('response', 'Performance', 'Site answers over HTTPS', 'fail', 'No answer',
                "We couldn't load the home page over HTTPS, so visitors probably can't either.",
                'Check that the site is running and that port 443 is open on your firewall or security group.',
            );

            return;
        }
        $this->add('response', 'Performance', 'Server response time',
            $page->wait < 600 ? 'pass' : ($page->wait < 1500 ? 'warn' : 'fail'),
            number_format($page->wait / 1000, 2, '.', '').' s from our server',
            'How long the server takes to start answering. Slow answers usually mean an undersized server, no caching, or a host far from your visitors.',
            'Add caching or a CDN, move to a region closer to your visitors, or right-size the server.',
        );
        $encoding = $page->header('content-encoding');
        $this->add('compression', 'Performance', 'Compression',
            preg_match('/br|gzip|zstd|deflate/i', $encoding) ? 'pass' : 'warn',
            $encoding ?: 'Not compressed',
            'Compressing text files (gzip or Brotli) makes them 60 to 80 percent smaller, so pages load faster on mobile data.',
            'Turn on gzip or Brotli at your web server or CDN.',
        );
    }

    private function attempt(callable $load): ?Page
    {
        try {
            return $load();
        } catch (FetchFailed) {
            return null;
        }
    }

    /**
     * @param  array<int, string>  $names
     * @param  array<string, string>  $table
     */
    private static function pick(array $names, array $table): ?string
    {
        foreach ($names as $name) {
            foreach ($table as $pattern => $label) {
                if (preg_match($pattern, $name)) {
                    return $label;
                }
            }
        }

        return null;
    }

    /** Adds a check to the report. The fix is only shown when there is something to fix. */
    private function add(string $id, string $group, string $title, string $status, ?string $value, string $why, ?string $fix = null): void
    {
        $fix = in_array($status, ['warn', 'fail'], true) ? $fix : null;
        $this->items[] = compact('id', 'group', 'title', 'status', 'value', 'why', 'fix');
    }
}
