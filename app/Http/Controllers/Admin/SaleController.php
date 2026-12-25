<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Click;
use App\Models\Sale;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(): View
    {
        $clicks = Click::where('created_at', '>=', now()->subDays(30))
            ->selectRaw('vendor_id, count(*) as total')->groupBy('vendor_id')->pluck('total', 'vendor_id');

        return view('admin.sales', [
            'clicks' => $clicks->sum(),
            'commission' => Sale::selectRaw('status, sum(commission) as total')->groupBy('status')->pluck('total', 'status'),
            'leaders' => $this->leaders($clicks),
            'sales' => Sale::with('vendor', 'product')->latest()->limit(200)->get(),
        ]);
    }

    public function update(Request $request, Sale $sale): JsonResponse|RedirectResponse
    {
        $sale->update($request->validate(['status' => ['required', Rule::in(Sale::STATUSES)]]));

        return $this->done($request, "Marked {$sale->status}.");
    }

    /**
     * The vendors with the most clicks in the last 30 days. Our own products count together.
     *
     * @param  Collection<string, int>  $clicks  by vendor
     * @return Collection<int, array{name: string, clicks: int, sales: int}>
     */
    private function leaders(Collection $clicks): Collection
    {
        $sales = Sale::where('created_at', '>=', now()->subDays(30))
            ->selectRaw('vendor_id, count(*) as total')->groupBy('vendor_id')->pluck('total', 'vendor_id');
        $ids = $clicks->keys()->merge($sales->keys())->unique();
        $names = Vendor::whereIn('id', $ids)->pluck('company', 'id');

        return $ids->map(fn (?string $id) => [
            'name' => $names[$id] ?? 'Accunet (own)',
            'clicks' => (int) ($clicks[$id] ?? 0),
            'sales' => (int) ($sales[$id] ?? 0),
        ])->sortByDesc('clicks')->take(8)->values();
    }
}
