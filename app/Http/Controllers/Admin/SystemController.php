<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Services\Cloudinary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** The state of the database, email and picture storage. */
class SystemController extends Controller
{
    private const TABLES = ['users', 'submissions', 'vendors', 'products', 'services', 'clicks', 'sales', 'plans', 'faqs', 'articles'];

    public function index(Cloudinary $cloudinary): View
    {
        $start = microtime(true);
        $tables = array_map(fn (string $table) => ['name' => $table, 'rows' => DB::table($table)->count()], self::TABLES);
        $latency = (int) round((microtime(true) - $start) * 1000);
        $media = $cloudinary->status();
        $mailer = config('mail.default');
        $sendsEmail = ! in_array($mailer, ['log', 'array'], true);

        return view('admin.system', [
            'database' => [
                ['label' => 'Database', 'ok' => true, 'detail' => DB::connection()->getDriverTitle().' '.DB::connection()->getServerVersion()],
                ['label' => 'Emails (invites, reset links)', 'ok' => $sendsEmail || app()->isLocal(), 'detail' => $sendsEmail ? $mailer : 'Not sent, saved in storage/logs'],
                ['label' => 'Website address', 'ok' => true, 'detail' => config('app.url')],
            ],
            'tables' => $tables,
            'latency' => $latency,
            'logins' => User::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role'),
            'media' => $media,
            'mediaSettings' => $this->mediaSettings($cloudinary),
            'images' => array_map(fn (array $image) => [...$image, 'own' => $cloudinary->owns($image['public_id'])], $media['images']),
            'folder' => $cloudinary->folder(),
            'usedBy' => $this->usedBy(),
        ]);
    }

    /** Deletes pictures from Cloudinary and takes them out of the products that used them. */
    public function destroyImages(Request $request, Cloudinary $cloudinary): JsonResponse|RedirectResponse
    {
        $ids = $request->validate(
            ['ids' => ['required', 'array', 'max:100'], 'ids.*' => ['string', 'max:255']],
            ['required' => 'Nothing selected.', 'max' => 'Please delete at most 100 images at once.'],
        )['ids'];
        if (! collect($ids)->every($cloudinary->owns(...))) {
            $this->refuse('Only pictures of this website can be deleted here.');
        }
        if (! $cloudinary->isConfigured() || ! $cloudinary->delete($ids)) {
            $this->refuse("Cloudinary didn't delete the images. Check the keys and try again.");
        }

        $changed = 0;
        foreach (Product::whereNotNull('image_public_id')->orWhereNotNull('gallery')->get() as $product) {
            if (in_array($product->image_public_id, $ids, true)) {
                $product->fill(['image_url' => null, 'image_public_id' => null]);
            }
            $product->gallery = array_values(array_filter($product->gallery ?? [], fn (array $image) => ! in_array($image['id'] ?? null, $ids, true)));
            if ($product->isDirty(['image_public_id', 'gallery'])) {
                $product->save();
                $changed++;
            }
        }
        $count = count($ids);

        return $this->done(
            $request,
            'Images deleted',
            $count.($count === 1 ? ' image' : ' images').' deleted'.($changed ? ", removed from {$changed} ".($changed === 1 ? 'product' : 'products') : '').'.',
        );
    }

    /** @return array<int, array{label: string, ok: bool, detail: string}> without showing the secret */
    private function mediaSettings(Cloudinary $cloudinary): array
    {
        ['cloud' => $cloud, 'key' => $key, 'secret' => $secret] = config('services.cloudinary');

        return [
            ['label' => 'Cloud name', 'ok' => (bool) $cloud, 'detail' => $cloud ?: 'Not set'],
            ['label' => 'API key', 'ok' => (bool) $key, 'detail' => $key ? '…'.substr($key, -4) : 'Not set'],
            ['label' => 'API secret', 'ok' => (bool) $secret, 'detail' => $secret ? 'Set (hidden)' : 'Not set'],
            ['label' => 'Upload folder', 'ok' => true, 'detail' => $cloudinary->folder()],
        ];
    }

    /** @return array<string, string> product title by picture id */
    private function usedBy(): array
    {
        $used = [];
        foreach (Product::get(['title', 'image_public_id', 'gallery']) as $product) {
            foreach ([$product->image_public_id, ...array_column($product->gallery ?? [], 'id')] as $id) {
                if ($id) {
                    $used[$id] = $product->title;
                }
            }
        }

        return $used;
    }
}
