<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $vendor = $request->user()->vendor;
        $products = $vendor->products()->withCount('clicks')->latest()->get();

        return view('vendor.products', [
            'vendor' => $vendor,
            'products' => $products,
            'editing' => $request->has('new') ? new Product : $products->find($this->text($request, 'edit')),
        ]);
    }

    public function store(ProductRequest $request): JsonResponse|RedirectResponse
    {
        return $this->save($request, $request->user()->vendor->products()->make());
    }

    public function update(ProductRequest $request, string $product): JsonResponse|RedirectResponse
    {
        return $this->save($request, $request->user()->vendor->products()->findOrFail($product));
    }

    public function archive(Request $request, string $product): JsonResponse|RedirectResponse
    {
        $request->user()->vendor->products()->findOrFail($product)->forceFill(['status' => 'archived'])->save();

        return $this->done($request, 'Product hidden from the Deals page.');
    }

    /** Reported sales stay, without the product. */
    public function destroy(Request $request, string $product): JsonResponse|RedirectResponse
    {
        $request->user()->vendor->products()->findOrFail($product)->delete();

        return $this->done($request, 'Product deleted');
    }

    /** Every change goes back to our review before it is shown. */
    private function save(ProductRequest $request, Product $product): JsonResponse|RedirectResponse
    {
        $draft = $request->input('save') === 'draft';
        $product->fill($request->product())->forceFill(['status' => $draft ? 'draft' : 'pending'])->save();

        return $this->done(
            $request,
            $draft ? 'Saved as draft.' : 'Sent for review. It goes live once approved.',
            page: route('vendor.products'),
        );
    }
}
