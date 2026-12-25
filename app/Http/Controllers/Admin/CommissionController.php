<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\CommissionRequest;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommissionController extends Controller
{
    public function index(): View
    {
        $vendors = Vendor::whereIn('status', ['approved', 'suspended', 'pending'])
            ->with(['products' => fn ($query) => $query->where('status', '!=', 'archived')->orderBy('title'), 'sales'])
            ->orderBy('company')->get();
        $sales = $vendors->pluck('sales')->flatten();

        return view('admin.commissions', [
            'vendors' => $vendors,
            'approved' => $vendors->where('status', 'approved'),
            'sales' => $sales,
        ]);
    }

    public function vendor(CommissionRequest $request, Vendor $vendor): JsonResponse|RedirectResponse
    {
        $vendor->forceFill(['commission_rate' => $request->rate()])->save();

        return $this->done($request, "Vendor rate set to {$request->rate()}%");
    }

    /** An empty rate means the vendor's rate applies again. */
    public function product(CommissionRequest $request, Product $product): JsonResponse|RedirectResponse
    {
        $product->forceFill(['commission_rate' => $request->rate()])->save();

        return $this->done($request, $request->rate() === null ? 'Using the vendor rate' : "Product rate set to {$request->rate()}%");
    }

    /** Moves all of a vendor's sales one step on: pending to approved, or approved to paid. */
    public function settle(Request $request, Vendor $vendor): JsonResponse|RedirectResponse
    {
        $from = $request->validate(['from' => ['required', Rule::in(['pending', 'approved'])]])['from'];
        $to = $from === 'pending' ? 'approved' : 'paid';
        $count = $vendor->sales()->where('status', $from)->update(['status' => $to]);

        return $this->done($request, "{$count} ".($count === 1 ? 'sale' : 'sales')." marked {$to}");
    }
}
