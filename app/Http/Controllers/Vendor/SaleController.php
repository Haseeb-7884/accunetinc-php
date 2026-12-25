<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\SaleRequest;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $vendor = $request->user()->vendor;

        return view('vendor.sales', [
            'vendor' => $vendor,
            'commission' => $vendor->sales()->selectRaw('status, sum(commission) as total')->groupBy('status')->pluck('total', 'status'),
            'sales' => $vendor->sales()->with('product')->latest()->limit(200)->get(),
            'products' => $vendor->products()->orderBy('title')->get(),
            // The vendor's shop fills in the parts in braces.
            'postback' => route('postback')."?key={$vendor->api_key}&click_id={CLICK_ID}&order_id={ORDER_ID}&amount={AMOUNT}",
        ]);
    }

    public function store(SaleRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();
        $sale = Sale::report(
            $request->user()->vendor, $data['order_ref'], (float) $data['amount'], 'vendor', $data['product_id'] ?? null, $data['click_id'] ?? null,
        );

        return $this->done($request, 'Sale reported', 'Commission '.(float) $sale->commission_rate.'% is pending review.');
    }
}
