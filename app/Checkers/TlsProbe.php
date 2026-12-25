<?php

namespace App\Checkers;

/** Opens a secure connection to a site and reports its certificate and protocol. */
class TlsProbe
{
    public function __construct(private readonly SafeFetch $fetch) {}

    /**
     * @return array{protocol: ?string, alpn: ?string, expires: ?int, issuer: ?string, trusted: bool, error: ?string}
     */
    public function run(string $host): array
    {
        $result = ['protocol' => null, 'alpn' => null, 'expires' => null, 'issuer' => null, 'trusted' => false, 'error' => null];
        try {
            $ip = $this->fetch->resolve($host)[0];
        } catch (FetchFailed $e) {
            return [...$result, 'error' => $e->reason];
        }

        // First connect whatever the certificate looks like, to be able to describe it.
        [$socket, $error] = $this->connect($ip, $host, false);
        if (! $socket) {
            return [...$result, 'error' => $error];
        }
        $crypto = stream_get_meta_data($socket)['crypto'] ?? [];
        $peer = stream_context_get_params($socket)['options']['ssl']['peer_certificate'] ?? null;
        $cert = $peer ? openssl_x509_parse($peer) : [];
        fclose($socket);

        // Then connect the way a browser does, refusing certificates that can't be trusted.
        [$socket, $error] = $this->connect($ip, $host, true);
        if ($socket) {
            fclose($socket);
        }
        $issuer = $cert['issuer']['O'] ?? $cert['issuer']['CN'] ?? null;

        return [
            'protocol' => $crypto['protocol'] ?? null,
            'alpn' => $crypto['alpn_protocol'] ?? null,
            'expires' => $cert['validTo_time_t'] ?? null,
            'issuer' => is_array($issuer) ? $issuer[0] : $issuer,
            'trusted' => (bool) $socket,
            'error' => $error,
        ];
    }

    /** @return array{0: resource|null, 1: ?string} */
    private function connect(string $ip, string $host, bool $verify): array
    {
        $context = stream_context_create(['ssl' => [
            'peer_name' => $host,
            'SNI_enabled' => true,
            'verify_peer' => $verify,
            'verify_peer_name' => $verify,
            'capture_peer_cert' => true,
            'alpn_protocols' => 'h2,http/1.1',
        ]]);

        $messages = [];
        set_error_handler(function (int $level, string $message) use (&$messages): bool {
            $messages[] = $message;

            return true;
        });
        try {
            $address = str_contains($ip, ':') ? "[{$ip}]" : $ip;
            $socket = stream_socket_client("ssl://{$address}:443", $code, $message, 6, STREAM_CLIENT_CONNECT, $context);
        } finally {
            restore_error_handler();
        }

        return [$socket ?: null, $socket ? null : $this->describe(implode(' ', [...$messages, $message]))];
    }

    private function describe(string $messages): string
    {
        return match (true) {
            str_contains($messages, 'did not match expected') => 'issued for a different address',
            str_contains($messages, 'certificate verify failed') => 'expired or not from a trusted issuer',
            default => 'connection failed',
        };
    }
}
