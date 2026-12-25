<?php

namespace Tests\Fakes;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

class FakeDns
{
    private const TYPES = ['A' => 1, 'NS' => 2, 'CNAME' => 5, 'PTR' => 12, 'MX' => 15, 'TXT' => 16, 'AAAA' => 28, 'CAA' => 257];

    /** @param array<string, array<int, string>> $records such as 'example.com MX' => ['10 mail.example.com.'] */
    public static function with(array $records): void
    {
        Http::fake(function (Request $request) use ($records) {
            ['name' => $name, 'type' => $type] = $request->data();
            $exists = collect($records)->keys()->contains(fn (string $k) => str_starts_with($k, "{$name} "));

            return Http::response([
                'Status' => $exists ? 0 : 3,
                'Answer' => array_map(fn (string $data) => ['type' => self::TYPES[$type], 'data' => $data], $records["{$name} {$type}"] ?? []),
            ]);
        });
    }
}
