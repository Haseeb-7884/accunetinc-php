<?php

namespace App\Http\Controllers;

use App\Models\Click;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DealController extends Controller
{
    public function index(): View
    {
        $products = Product::live()->with('vendor:id,company')
            ->orderByDesc('featured')->latest()->limit(120)->get();

        return view('deals', [
            'products' => $products,
            'categories' => $products->pluck('category')->filter()->unique()->values(),
        ]);
    }

    /** Tracked product link: saves the click, then sends the visitor to the vendor with its id. */
    public function go(Request $request, string $code): RedirectResponse
    {
        $product = Product::live()->firstWhere('code', $code);
        if (! $product || ! Str::isUrl($product->destination_url, ['http', 'https'])) {
            return redirect()->route('deals');
        }

        $click = Click::create([
            'product_id' => $product->id,
            'vendor_id' => $product->vendor_id,
            'referrer' => Str::limit((string) $request->headers->get('referer'), 500, '') ?: null,
            'user_agent' => Str::limit((string) $request->userAgent(), 300, '') ?: null,
        ]);

        return redirect()->away($this->withTracking($product->destination_url, ['ref' => 'accunet', 'click_id' => $click->id]))
            ->withHeaders(['Cache-Control' => 'no-store', 'X-Robots-Tag' => 'noindex, nofollow']);
    }

    /**
     * Adds our values to a product address, replacing values of the same name.
     *
     * @param  array<string, string>  $values
     */
    private function withTracking(string $url, array $values): string
    {
        [$address, $fragment] = [Str::before($url, '#'), Str::contains($url, '#') ? '#'.Str::after($url, '#') : ''];
        $existing = array_filter(
            explode('&', Str::contains($address, '?') ? Str::after($address, '?') : ''),
            fn (string $pair) => $pair !== '' && ! isset($values[Str::before($pair, '=')]),
        );

        return Str::before($address, '?').'?'.implode('&', [...$existing, http_build_query($values)]).$fragment;
    }
}
