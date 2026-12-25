<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\AdminProductRequest;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const TABS = ['' => 'All', 'pending' => 'Pending', 'active' => 'Active', 'draft' => 'Draft', 'rejected' => 'Rejected', 'archived' => 'Archived'];

    public function index(Request $request): View
    {
        $status = $this->text($request, 'status');
        $status = isset(self::TABS[$status]) ? $status : '';
        $counts = Product::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.products', [
            'status' => $status,
            'tabs' => self::TABS,
            'counts' => [...array_fill_keys(array_keys(self::TABS), 0), ...$counts, '' => $counts->sum()],
            'products' => Product::with('vendor')->withCount('clicks')
                ->when($status, fn ($query) => $query->where('status', $status))
                ->latest()->get(),
            'vendors' => $request->has('new') ? Vendor::where('status', 'approved')->orderBy('company')->get() : null,
        ]);
    }

    public function store(AdminProductRequest $request): JsonResponse|RedirectResponse
    {
        $product = new Product($request->product());
        $product->forceFill([
            'vendor_id' => $request->validated('vendor_id'),
            'commission_rate' => $request->validated('vendor_id') ? $request->validated('commission_rate') : null,
            'featured' => $request->boolean('featured'),
            'status' => $request->validated('status'),
        ])->save();

        return $this->done(
            $request,
            'Product added',
            $product->title.($product->status === 'draft' ? ' saved as draft.' : ' is live on the Deals page.'),
            route('admin.products'),
        );
    }

    /** Approving, rejecting, hiding and featuring. */
    public function update(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::in(['active', 'rejected', 'archived'])],
            'featured' => ['sometimes', 'boolean'],
        ]);
        if (($data['status'] ?? null) === 'active' && $product->vendor && ! $product->vendor->isApproved()) {
            $this->refuse('Approve this vendor first. Products only go live for approved vendors.');
        }
        $product->forceFill($data)->save();

        return $this->done($request, match ($data['status'] ?? null) {
            'active' => 'Product is live on the Deals page.',
            'rejected' => 'Product rejected.',
            'archived' => 'Product hidden from the Deals page.',
            default => $product->featured ? 'Featured' : 'Unfeatured',
        });
    }
}
