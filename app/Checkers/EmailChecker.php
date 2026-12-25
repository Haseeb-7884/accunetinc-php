<?php

namespace App\Checkers;

use Illuminate\Support\Str;

/** The Email Setup Checker: who hosts a domain's email, and whether MX, SPF, DKIM and DMARC are right. */
class EmailChecker
{
    /** Mail server name => [provider, what its SPF record must include]. */
    private const PROVIDERS = [
        '/(aspmx\.l\.google\.com|googlemail\.com|smtp\.google\.com)$/' => ['Google Workspace', '_spf.google.com'],
        '/mail\.protection\.outlook\.com$/' => ['Microsoft 365', 'spf.protection.outlook.com'],
        '/zoho\.(com|eu|in)$/' => ['Zoho Mail', 'zoho'],
        '/(protonmail\.ch|proton\.me)$/' => ['Proton Mail', 'protonmail.ch'],
        '/secureserver\.net$/' => ['GoDaddy email', 'secureserver.net'],
        '/mimecast\.com$/' => ['Mimecast (email security)', null],
        '/pphosted\.com$/' => ['Proofpoint (email security)', null],
        '/barracudanetworks\.com$/' => ['Barracuda (email security)', null],
        '/messagingengine\.com$/' => ['Fastmail', 'messagingengine.com'],
        '/yahoodns\.net$/' => ['Yahoo email', null],
        '/icloud\.com$/' => ['iCloud Mail', 'icloud.com'],
        '/emailsrvr\.com$/' => ['Rackspace email', 'emailsrvr.com'],
    ];

    private const DKIM_SELECTORS = ['google', 'selector1', 'selector2', 'default', 'k1', 's1', 's2', 'dkim', 'mail', 'zoho', 'protonmail'];

    /** @var array<int, array<string, ?string>> */
    private array $items = [];

    public function __construct(private readonly DnsLookup $dns) {}

    /**
     * @return array<string, mixed>
     *
     * @throws CheckFailed
     * @throws DnsUnavailable
     */
    public function check(string $input): array
    {
        $domain = DomainInput::domain($input);
        $selectors = [];
        foreach (self::DKIM_SELECTORS as $selector) {
            $selectors["dkim-{$selector}"] = ["{$selector}._domainkey.{$domain}", 'TXT'];
        }
        $found = $this->dns->many([
            'mx' => [$domain, 'MX'],
            'root' => [$domain, 'TXT'],
            'dmarc' => ["_dmarc.{$domain}", 'TXT'],
            'mta-sts' => ["_mta-sts.{$domain}", 'TXT'],
            'tls-rpt' => ["_smtp._tls.{$domain}", 'TXT'],
            'autodiscover' => ["autodiscover.{$domain}", 'CNAME'],
            ...$selectors,
        ], ['mta-sts', 'tls-rpt', ...array_keys($selectors)]);

        if ($found['mx'] === null && ! $found['root']) {
            throw new CheckFailed("We couldn't find that domain. Please check the spelling.");
        }

        $servers = $this->mailServers($found['mx'] ?? []);
        $refusesMail = $servers === [''];
        [$provider, $spfInclude] = $this->provider($servers);
        $provider ??= $servers && ! $refusesMail ? "Other ({$servers[0]})" : 'No email service';

        $this->items = [];
        $this->delivery($servers, $refusesMail, $provider);
        $this->spf($domain, $found['root'] ?? [], $provider, $spfInclude);
        $this->dkim(array_values(array_filter(
            self::DKIM_SELECTORS,
            fn (string $s) => (bool) preg_grep('/p=/', $found["dkim-{$s}"] ?? []),
        )), $provider);
        $this->dmarc($domain, $found['dmarc'] ?? []);
        $this->extras($domain, $found, $provider);

        $problems = count(array_filter($this->items, fn (array $i) => $i['status'] === 'fail'));

        return [
            'kind' => 'email',
            'domain' => $domain,
            'headline' => $provider,
            'sub' => $problems ? "{$problems} ".Str::plural('problem', $problems).' could send your email to spam or let others send as you.' : "Your domain's email records look healthy.",
            'score' => Score::of($this->items),
            'items' => $this->items,
            // Mail servers don't tell outside checks whether one mailbox exists, so the report
            // says it is about the domain instead of implying that the address is valid.
            'address' => DomainInput::address($input),
        ];
    }

    /**
     * Server names from records such as "10 mx.example.com", the preferred one first.
     *
     * @param  array<int, string>  $records
     * @return array<int, string>
     */
    private function mailServers(array $records): array
    {
        return collect($records)
            ->map(fn (string $r) => explode(' ', $r, 2) + [1 => ''])
            ->sortBy(fn (array $r) => (int) $r[0])
            ->map(fn (array $r) => rtrim(trim($r[1]), '.'))
            ->values()->all();
    }

    /**
     * @param  array<int, string>  $servers
     * @return array{0: ?string, 1: ?string}
     */
    private function provider(array $servers): array
    {
        foreach ($servers as $server) {
            foreach (self::PROVIDERS as $pattern => $provider) {
                if (preg_match($pattern, $server)) {
                    return $provider;
                }
            }
        }

        return [null, null];
    }

    /** @param array<int, string> $servers */
    private function delivery(array $servers, bool $refusesMail, string $provider): void
    {
        $works = $servers && ! $refusesMail;
        $this->add('mx', 'Delivery', 'MX records (where email is delivered)',
            $works ? 'pass' : 'fail',
            $refusesMail ? "Domain says it doesn't receive email" : ($works ? Str::limit(implode(', ', array_slice($servers, 0, 3)), 89, '…') : 'None found'),
            'MX records tell the world which servers receive email for your domain. Without them, email sent to you bounces.',
            'Add the MX records your email provider gives you (Google Workspace and Microsoft 365 both show them in the admin console).',
        );
        $this->add('provider', 'Delivery', 'Email provider', 'info', $provider,
            'Detected from your MX records. Security services like Mimecast or Proofpoint sit in front of the real mailbox provider.',
        );
        if ($works) {
            // Microsoft 365 and Google's smtp.google.com are redundant behind a single name.
            $redundant = count($servers) > 1 || $provider === 'Microsoft 365' || $servers[0] === 'smtp.google.com';
            $this->add('mx-backup', 'Delivery', 'Backup mail servers',
                $redundant ? 'pass' : 'warn',
                count($servers).' MX '.Str::plural('record', count($servers)),
                'More than one mail server (or a provider that is redundant behind one name) keeps email arriving if one server is down.',
                'Add the full set of MX records your email provider lists.',
            );
        }
    }

    /** @param array<int, string> $texts */
    private function spf(string $domain, array $texts, string $provider, ?string $include): void
    {
        $records = array_values(preg_grep('/^v=spf1\b/i', $texts));
        $spf = $records[0] ?? null;
        $example = match ($provider) {
            'Google Workspace' => ', e.g. v=spf1 include:_spf.google.com ~all',
            'Microsoft 365' => ', e.g. v=spf1 include:spf.protection.outlook.com -all',
            default => '',
        };
        [$status, $value, $fix] = match (true) {
            $spf === null => ['fail', 'Missing', "Add one TXT record on {$domain} starting with v=spf1 that lists your email provider{$example}."],
            count($records) > 1 => ['fail', count($records).' SPF records', 'Merge them into a single v=spf1 record. Two SPF records make both invalid.'],
            preg_match('/[+]all\b|\s\?all\b/i', $spf) || ! preg_match('/all\b|redirect=/i', $spf) => ['warn', $spf, "End the record with ~all (soft fail) or -all (hard fail) so unlisted servers aren't trusted."],
            $include && ! str_contains(strtolower($spf), $include) => ['warn', $spf, "Your SPF record doesn't include your provider. Add include:{$include}."],
            default => ['pass', $spf, null],
        };
        $this->add('spf', 'Sender protection', 'SPF record', $status, Str::limit($value, 89, '…'),
            'SPF lists the servers allowed to send email as your domain. Without it, your email lands in spam more often and anyone can pretend to be you.',
            $fix,
        );

        if (count($records) === 1) {
            $seen = [];
            $lookups = $this->spfLookups($spf, $seen);
            $this->add('spf-lookups', 'Sender protection', 'SPF stays under 10 lookups',
                $lookups <= 10 ? 'pass' : 'fail',
                "{$lookups} DNS ".Str::plural('lookup', $lookups),
                'SPF stops working if checking it takes more than 10 DNS lookups, so all your email can fail SPF at once.',
                'Remove services you no longer use from the record, or replace includes with ip4:/ip6: ranges.',
            );
        }
    }

    /**
     * Counts the DNS lookups an SPF record causes (the limit is 10), following includes.
     *
     * @param  array<string, true>  $seen
     */
    private function spfLookups(string $record, array &$seen, int $depth = 0): int
    {
        if ($depth > 4 || count($seen) > 30) {
            return 0;
        }
        $count = 0;
        $questions = [];
        foreach (array_slice(preg_split('/\s+/', $record), 1) as $term) {
            $term = strtolower(preg_replace('/^[+~?-]/', '', $term));
            if (preg_match('/^(?:include:|redirect=)(.+)$/', $term, $m)) {
                $count++;
                if (! isset($seen[$m[1]])) {
                    $seen[$m[1]] = true;
                    $questions[$m[1]] = [$m[1], 'TXT'];
                }
            } elseif (preg_match('#^(a|mx|ptr|exists)([:/]|$)#', $term)) {
                $count++;
            }
        }
        if ($questions) {
            foreach ($this->dns->many($questions, array_keys($questions)) as $texts) {
                $child = array_values(preg_grep('/^v=spf1\b/i', $texts ?? []))[0] ?? null;
                $count += $child ? $this->spfLookups($child, $seen, $depth + 1) : 0;
            }
        }

        return $count;
    }

    /** @param array<int, string> $selectors */
    private function dkim(array $selectors, string $provider): void
    {
        $this->add('dkim', 'Sender protection', 'DKIM signing',
            $selectors ? 'pass' : 'warn',
            $selectors ? 'Found '.Str::plural('selector', count($selectors)).': '.implode(', ', $selectors) : 'Not found at common selectors',
            "DKIM adds a digital signature to every email so receivers can tell it really came from you and wasn't changed.",
            match ($provider) {
                'Google Workspace' => 'In the Google Admin console go to Apps › Google Workspace › Gmail › Authenticate email, generate a key and publish the google._domainkey TXT record.',
                'Microsoft 365' => 'In Microsoft Defender go to Email authentication settings › DKIM, then add the selector1 and selector2 CNAME records and turn signing on.',
                default => "Turn on DKIM in your email provider's settings and publish the record it gives you. (If you use a custom selector, it may already be set up.)",
            },
        );
    }

    /** @param array<int, string> $texts */
    private function dmarc(string $domain, array $texts): void
    {
        $record = array_values(preg_grep('/^v=DMARC1\b/i', $texts))[0] ?? null;
        $policy = $record && preg_match('/\bp\s*=\s*(\w+)/i', $record, $m) ? strtolower($m[1]) : null;
        $enforced = in_array($policy, ['reject', 'quarantine'], true);
        $this->add('dmarc', 'Sender protection', 'DMARC policy',
            ! $record ? 'fail' : ($enforced ? 'pass' : 'warn'),
            $record ? 'p='.($policy ?? '?').(preg_match('/\brua=/i', $record) ? ', reports on' : '') : 'Missing',
            'DMARC tells receivers what to do with email that fails SPF and DKIM. Gmail and Yahoo now require it for bulk senders, and it is the main defence against people spoofing your domain.',
            $record
                ? 'p=none only monitors. Once your reports show your real email passing, change it to p=quarantine, then p=reject.'
                : "Add a TXT record at _dmarc.{$domain}: v=DMARC1; p=none; rua=mailto:dmarc@{$domain}. Review the reports, then move to p=quarantine.",
        );
    }

    /** @param array<string, array<int, string>|null> $found */
    private function extras(string $domain, array $found, string $provider): void
    {
        $sts = (bool) preg_grep('/^v=STSv1/i', $found['mta-sts'] ?? []);
        $reports = (bool) preg_grep('/^v=TLSRPTv1/i', $found['tls-rpt'] ?? []);
        $this->add('mta-sts', 'Extra protection', 'MTA-STS and TLS reporting',
            $sts ? 'pass' : 'warn',
            ($sts ? 'MTA-STS on' : 'MTA-STS off').', '.($reports ? 'TLS reports on' : 'TLS reports off'),
            "MTA-STS makes other mail servers use an encrypted connection when they deliver to you, so email can't be read on the way.",
            'Publish an MTA-STS policy file and the _mta-sts TXT record. Our team can set this up for you.',
        );
        if ($provider === 'Microsoft 365') {
            $set = (bool) preg_grep('/autodiscover\.outlook\.com$/i', $found['autodiscover'] ?? []);
            $this->add('autodiscover', 'Extra protection', 'Outlook Autodiscover',
                $set ? 'pass' : 'warn', $set ? 'Points to Microsoft 365' : 'Not set',
                'Autodiscover lets Outlook and phones set up mailboxes automatically from just an email address.',
                "Add a CNAME record: autodiscover.{$domain} → autodiscover.outlook.com.",
            );
        }
    }

    /** Adds a check to the report. The fix is only shown when there is something to fix. */
    private function add(string $id, string $group, string $title, string $status, ?string $value, string $why, ?string $fix = null): void
    {
        $fix = in_array($status, ['warn', 'fail'], true) ? $fix : null;
        $this->items[] = compact('id', 'group', 'title', 'status', 'value', 'why', 'fix');
    }
}
