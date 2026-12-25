<?php

namespace App\Checkers;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * DNS lookups over HTTPS, so many records can be asked for at once and the hosting company's
 * own DNS settings don't matter. "No such record" is a real answer (an empty list); any other
 * failure is reported as an outage.
 */
class DnsLookup
{
    private const SERVERS = ['https://dns.google/resolve', 'https://cloudflare-dns.com/dns-query'];

    private const TYPES = ['A' => 1, 'NS' => 2, 'CNAME' => 5, 'PTR' => 12, 'MX' => 15, 'TXT' => 16, 'AAAA' => 28, 'CAA' => 257];

    /**
     * Looks up several records at the same time.
     *
     * @param  array<string, array{0: string, 1: string}>  $questions  key => [name, record type]
     * @param  array<int, string>  $optional  keys where a failure just means "not found"
     * @return array<string, array<int, string>|null> the records per key; null when the domain itself doesn't exist
     *
     * @throws DnsUnavailable
     */
    public function many(array $questions, array $optional = []): array
    {
        $answers = [];
        foreach (self::SERVERS as $server) {
            $open = array_diff_key($questions, $answers);
            if (! $open) {
                break;
            }
            $responses = Http::pool(fn (Pool $pool) => array_map(
                fn (string $key) => $pool->as($key)->connectTimeout(3)->timeout(5)
                    ->accept('application/dns-json')
                    ->get($server, ['name' => $open[$key][0], 'type' => $open[$key][1]]),
                array_map(strval(...), array_keys($open)),
            ));
            foreach ($open as $key => [, $type]) {
                $response = $responses[$key] ?? null;
                // 0 is an answer and 3 means the name doesn't exist. Anything else is a server problem.
                if ($response instanceof Response && $response->ok() && in_array($response->json('Status'), [0, 3], true)) {
                    $answers[$key] = $response->json('Status') === 3 ? null : $this->records($response->json('Answer') ?? [], $type);
                }
            }
        }

        foreach (array_keys(array_diff_key($questions, $answers)) as $key) {
            if (! in_array($key, $optional, true)) {
                throw new DnsUnavailable("No DNS server answered for {$questions[$key][0]}");
            }
            $answers[$key] = [];
        }

        return $answers;
    }

    /** @return array<int, string> */
    public function one(string $name, string $type, bool $optional = false): array
    {
        return $this->many(['it' => [$name, $type]], $optional ? ['it'] : [])['it'] ?? [];
    }

    /**
     * @param  array<int, array{type: int, data: string}>  $answer
     * @return array<int, string>
     */
    private function records(array $answer, string $type): array
    {
        $records = [];
        foreach ($answer as $record) {
            if (($record['type'] ?? null) === self::TYPES[$type]) {
                $data = mb_scrub((string) $record['data']);
                $records[] = match ($type) {
                    'TXT' => $this->text($data),
                    'CAA' => $this->authority($data),
                    'A', 'AAAA' => $data,
                    default => rtrim(strtolower($data), '.'),
                };
            }
        }

        return $records;
    }

    /** Long texts arrive in quoted parts ("v=spf1 ..." "...") that belong together. */
    private function text(string $data): string
    {
        if (! str_starts_with($data, '"')) {
            return $data;
        }
        preg_match_all('/"((?:[^"\\\\]|\\\\.)*)"/s', $data, $parts);

        return stripslashes(implode('', $parts[1]));
    }

    /** The certificate authority in a CAA record, which some servers send as raw bytes. */
    private function authority(string $data): string
    {
        if (preg_match('/^\\\\# \d+ ([0-9a-f ]+)$/i', $data, $m)) {
            $bytes = (string) hex2bin(str_replace(' ', '', $m[1]));
            $tag = ord($bytes[1] ?? "\0");
            $data = substr($bytes, 2, $tag).' "'.mb_scrub(substr($bytes, 2 + $tag)).'"';
        }

        return preg_match('/issue(?:wild)?\s+"?([^"]*)"?/i', $data, $m) ? $m[1] : '';
    }
}
