<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/** Stores the product pictures. Browsers upload straight to Cloudinary with a signature from us. */
class Cloudinary
{
    private const IMAGES = 'https://res.cloudinary.com/';

    public static function isImage(?string $url): bool
    {
        return Str::startsWith((string) $url, self::IMAGES);
    }

    /** The address of a picture in a light format and size. */
    public static function resized(string $url, int $width): string
    {
        return str_replace('/image/upload/', "/image/upload/f_auto,q_auto,c_limit,w_{$width}/", $url);
    }

    public function isConfigured(): bool
    {
        return config('services.cloudinary.cloud') && config('services.cloudinary.key') && config('services.cloudinary.secret');
    }

    public function folder(): string
    {
        return config('services.cloudinary.folder');
    }

    /**
     * What a browser needs to upload pictures into one folder for the next hour. The secret
     * stays on the server.
     *
     * @return array{url: string, fields: array<string, string|int>}
     */
    public function signedUpload(string $subfolder): array
    {
        $signed = ['folder' => $this->folder().'/'.$subfolder, 'timestamp' => now()->timestamp];
        // Cloudinary's rule: the values in alphabetical order, followed by the secret.
        $signature = sha1(urldecode(http_build_query($signed)).config('services.cloudinary.secret'));

        return [
            'url' => $this->api('image/upload'),
            'fields' => [...$signed, 'api_key' => config('services.cloudinary.key'), 'signature' => $signature],
        ];
    }

    /**
     * Deletes pictures for good.
     *
     * @param  array<int, string>  $publicIds
     */
    public function delete(array $publicIds): bool
    {
        // Cloudinary wants public_ids[]=a&public_ids[]=b, without numbers in the brackets.
        $query = implode('&', array_map(fn (string $id) => 'public_ids[]='.rawurlencode($id), $publicIds));

        return $this->client()->delete($this->api("resources/image/upload?{$query}&invalidate=true"))->successful();
    }

    /**
     * Whether the account works, how much of it is used, and the newest pictures.
     *
     * @return array{error: ?string, latency: int, usage: array<string, mixed>, images: array<int, array<string, mixed>>}
     */
    public function status(): array
    {
        $status = ['error' => null, 'latency' => 0, 'usage' => [], 'images' => []];
        if (! $this->isConfigured()) {
            return [...$status, 'error' => 'Add the Cloudinary keys to the .env file.'];
        }

        try {
            $start = microtime(true);
            $usage = $this->client()->get($this->api('usage'));
            $status['latency'] = (int) round((microtime(true) - $start) * 1000);
            if ($usage->failed()) {
                return [...$status, 'error' => $usage->status() === 401 ? 'Cloudinary rejected the API key or secret.' : "Cloudinary answered with error {$usage->status()}."];
            }
            $images = $this->client()->get($this->api('resources/image/upload'), ['prefix' => $this->folder(), 'max_results' => 100]);
        } catch (ConnectionException) {
            return [...$status, 'error' => "Couldn't reach Cloudinary."];
        }

        return [
            ...$status,
            'usage' => $usage->json(),
            'images' => collect($images->json('resources', []))->sortByDesc('created_at')->values()->all(),
        ];
    }

    private function client(): PendingRequest
    {
        return Http::withBasicAuth(config('services.cloudinary.key'), config('services.cloudinary.secret'))->timeout(10);
    }

    private function api(string $path): string
    {
        return 'https://api.cloudinary.com/v1_1/'.config('services.cloudinary.cloud').'/'.$path;
    }
}
