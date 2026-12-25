<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OverviewController extends Controller
{
    public function __invoke(Request $request): View
    {
        $vendor = $request->user()->vendor;

        return view('vendor.overview', [
            'vendor' => $vendor,
            'products' => $vendor->products()->latest()->get(),
            'clicks' => $vendor->clicks()->where('created_at', '>=', now()->subDays(30))->count(),
            'sales' => $vendor->sales()->where('status', '!=', 'rejected')->get(),
        ]);
    }
}
