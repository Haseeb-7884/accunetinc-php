<?php

namespace App\Dashboard;

use App\Models\Product;
use App\Models\Sale;
use App\Support\Money;
use Illuminate\Support\Collection;

class VendorArea extends Area
{
    public function name(): string
    {
        return 'Vendor';
    }

    public function home(): string
    {
        return '/vendor';
    }

    public function userName(): string
    {
        return $this->user->vendor->company ?? $this->user->name;
    }

    public function menu(): array
    {
        return once(fn () => [
            'Main' => [
                ['href' => '/vendor', 'label' => 'Overview', 'icon' => 'home', 'hint' => 'Clicks, sales & links'],
            ],
            'Store' => [
                ['href' => '/vendor/products', 'label' => 'Products', 'icon' => 'products', 'hint' => 'Add & manage listings', 'badge' => (int) $this->user->vendor?->products()->where('status', 'pending')->count()],
                ['href' => '/vendor/sales', 'label' => 'Sales & commission', 'icon' => 'sales', 'hint' => 'Report and track sales'],
            ],
            'Account' => [
                ['href' => '/vendor/profile', 'label' => 'Company profile', 'icon' => 'profile', 'hint' => 'Your business details'],
            ],
        ]);
    }

    public function notices(): Collection
    {
        $vendor = $this->user->vendor;
        if (! $vendor?->isApproved()) {
            return collect();
        }

        return collect()
            ->concat($vendor->products()->whereIn('status', ['active', 'rejected'])->latest('updated_at')->limit(5)->get()->map(fn (Product $p) => new Notice(
                $p->status === 'active' ? 'Product approved' : 'Product not approved', $p->title, '/vendor/products', $p->updated_at, $p->status === 'active' ? 'green' : 'red',
            )))
            ->concat($vendor->sales()->latest()->limit(5)->get()->map(fn (Sale $s) => new Notice(
                "Sale {$s->status}", Money::format($s->amount).' sale · '.Money::format($s->commission).' commission', '/vendor/sales', $s->created_at, 'gold',
            )))
            ->sortByDesc('at')->take(self::NOTICES)->values();
    }
}
