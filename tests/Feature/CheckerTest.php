<?php

namespace Tests\Feature;

use App\Checkers\SafeFetch;
use App\Checkers\TlsProbe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Tests\Fakes\FakeDns;
use Tests\Fakes\FakeFetch;
use Tests\TestCase;

class CheckerTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_well_built_website_passes(): void
    {
        $this->fakeSite([
            'https://good.com/' => [200, [
                'content-type' => 'text/html',
                'content-encoding' => 'br',
                'strict-transport-security' => 'max-age=31536000',
                'content-security-policy' => "frame-ancestors 'none'",
                'x-content-type-options' => 'nosniff',
                'referrer-policy' => 'origin',
            ], <<<'HTML'
                <html lang="en"><head>
                <title>Plumber in San Ramon &amp; Danville</title>
                <meta name="description" content="We fix pipes, boilers and heating systems across the bay area, quickly and at a fair price.">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <meta property="og:title" content="Plumber"><meta property="og:image" content="/a.png">
                <link rel="canonical" href="https://good.com/"><link rel="icon" href="/favicon.ico">
                <script type="application/ld+json">{}</script>
                </head><body><h1>Plumber</h1><img src="/a.png" alt="A pipe"></body></html>
                HTML],
            'http://good.com/' => [301, ['location' => 'https://good.com/']],
            'https://good.com/robots.txt' => [200, [], "User-agent: *\nSitemap: https://good.com/pages.xml"],
            'https://good.com/pages.xml' => [200, [], '<urlset></urlset>'],
        ]);

        $report = $this->check('website', 'good.com')->assertOk()->json('report');

        $this->assertSame(100, $report['score']);
        $this->assertSame(array_keys(config('checks')), array_column($report['items'], 'id'));
        $this->assertSame('"Plumber in San Ramon & Danville" (31 characters)', $this->item($report, 'title')['value']);
    }

    public function test_website_problems_are_found(): void
    {
        $this->fakeSite(['https://bad.com/' => [200, ['server' => 'Apache/2.4.1'], '<html><!-- <h1>Old</h1> --><img src="http://bad.com/a.jpg"><meta name="robots" content="noindex">']]);

        $report = $this->check('website', 'https://bad.com')->assertOk()->json('report');

        foreach (['title', 'h1', 'noindex', 'viewport', 'mixed-content', 'alt'] as $id) {
            $this->assertSame('fail', $this->item($report, $id)['status'], $id);
        }
        $this->assertSame('Server: Apache/2.4.1', $this->item($report, 'server-leak')['value']);
    }

    public function test_private_addresses_are_refused(): void
    {
        $message = 'Please enter a public website address, such as yourbusiness.com';
        $this->fakeSite(['https://sneaky.com/' => [302, ['location' => 'http://169.254.169.254/latest']]]);

        foreach (['http://127.0.0.1', 'http://[::1]/', 'router.local', 'http://example.com:3306', 'sneaky.com'] as $address) {
            $this->check('website', $address)->assertUnprocessable()->assertJson(['message' => $message]);
        }
        foreach (['8.8.8.8' => true, '10.0.0.1' => false, '172.16.0.1' => false, '192.168.1.1' => false, '100.64.0.1' => false, '169.254.169.254' => false, '2606:4700::1' => true, 'fd00::1' => false, '::ffff:127.0.0.1' => false, '2002:7f00:1::' => false] as $ip => $public) {
            $this->assertSame($public, SafeFetch::isPublic($ip), $ip);
        }
    }

    public function test_email_setup_is_checked(): void
    {
        FakeDns::with([
            'shop.com MX' => ['5 alt1.aspmx.l.google.com.', '1 aspmx.l.google.com.'],
            'shop.com TXT' => ['"v=spf1 include:_spf.google.com " "~all"'],
            '_spf.google.com TXT' => ['"v=spf1 ip4:192.0.2.1 ~all"'],
            'google._domainkey.shop.com TXT' => ['"v=DKIM1; p=abc"'],
            '_dmarc.shop.com TXT' => ['"v=DMARC1; p=none"'],
        ]);

        $report = $this->check('email', 'Info@Shop.com')->assertOk()->json('report');

        $this->assertSame(['Google Workspace', 'shop.com', 'info@shop.com'], [$report['headline'], $report['domain'], $report['address']]);
        $this->assertSame('v=spf1 include:_spf.google.com ~all', $this->item($report, 'spf')['value']);
        $this->assertSame('1 DNS lookup', $this->item($report, 'spf-lookups')['value']);
        $this->assertSame('pass', $this->item($report, 'dkim')['status']);
        $this->assertSame('warn', $this->item($report, 'dmarc')['status']);

        $this->check('email', 'typo-domain.com')->assertUnprocessable()->assertJson(['message' => "We couldn't find that domain. Please check the spelling."]);
    }

    public function test_a_dns_outage_is_not_reported_as_missing_records(): void
    {
        Http::fake(['*' => Http::response('', 500)]);

        $this->check('email', 'shop.com')->assertServiceUnavailable()->assertJsonMissingPath('report');
    }

    public function test_hosting_is_checked(): void
    {
        FakeDns::with([
            'www.shop.com A' => ['3.5.1.1'],
            'www.shop.com CNAME' => ['d1.cloudfront.net.'],
            'shop.com NS' => ['ns-1.awsdns-01.org.'],
            'shop.com CAA' => ['\# 22 00 05 69 73 73 75 65 6c 65 74 73 65 6e 63 72 79 70 74 2e 6f 72 67'],
        ]);
        $this->fakeSite(['https://www.shop.com/' => [200, ['x-amz-cf-id' => 'abc']]]);
        $this->mock(TlsProbe::class)->shouldReceive('run')->with('www.shop.com')->andReturn([
            'protocol' => 'TLSv1.3', 'alpn' => 'h2', 'expires' => now()->addDays(10)->addHour()->timestamp, 'issuer' => 'Amazon', 'trusted' => true, 'error' => null,
        ]);

        $report = $this->check('cloud', 'shop.com')->assertOk()->json('report');

        $this->assertSame('Amazon Web Services (CloudFront)', $report['headline']);
        $this->assertSame('Running on a major cloud. DNS by Amazon Route 53, served through Amazon CloudFront.', $report['sub']);
        $this->assertSame('letsencrypt.org', $this->item($report, 'caa')['value']);
        $this->assertSame(['warn', 'Amazon, expires in 10 days'], [$this->item($report, 'cert')['status'], $this->item($report, 'cert')['value']]);
    }

    public function test_too_many_checks_are_stopped(): void
    {
        $this->fakeSite([]);
        foreach (range(1, 8) as $i) {
            $this->check('website', 'missing.com')->assertUnprocessable();
        }
        $this->check('website', 'missing.com')->assertTooManyRequests();
    }

    private function check(string $checker, string $address): TestResponse
    {
        return $this->postJson("/check/{$checker}", ['address' => $address]);
    }

    private function fakeSite(array $pages): void
    {
        $this->app->instance(SafeFetch::class, new FakeFetch($pages));
    }

    private function item(array $report, string $id): array
    {
        return collect($report['items'])->firstWhere('id', $id);
    }
}
