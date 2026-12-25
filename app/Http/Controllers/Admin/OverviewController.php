<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Click;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Submission;
use App\Models\Vendor;
use Illuminate\View\View;

class OverviewController extends Controller
{
    public function __invoke(): View
    {
        $since = now()->subDays(30);
        $sales = Sale::where('created_at', '>=', $since)->get();

        return view('admin.overview', [
            'new' => Submission::where('status', 'new')->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type'),
            'pendingVendors' => Vendor::where('status', 'pending')->count(),
            'pendingProducts' => Product::where('status', 'pending')->count(),
            'clicks' => Click::where('created_at', '>=', $since)->count(),
            'orders' => $sales->count(),
            'validSales' => $sales->where('status', '!=', 'rejected'),
            'latest' => Submission::latest()->limit(8)->get(),
        ]);
    }
}
