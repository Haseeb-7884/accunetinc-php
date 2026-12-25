<?php

namespace App\Dashboard;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Submission;
use App\Models\Vendor;
use App\Support\Money;
use Illuminate\Support\Collection;

class AdminArea extends Area
{
    public function name(): string
    {
        return 'Admin';
    }

    public function home(): string
    {
        return '/admin';
    }

    public function userName(): string
    {
        return $this->user->name;
    }

    public function menu(): array
    {
        return once(fn () => [
            'Main' => [
                ['href' => '/admin', 'label' => 'Overview', 'icon' => 'home', 'hint' => 'Today at a glance'],
            ],
            'Manage' => [
                ['href' => '/admin/inbox', 'label' => 'Inbox', 'icon' => 'inbox', 'hint' => 'Tickets, bookings, mail', 'badge' => Submission::where('status', 'new')->count()],
                ['href' => '/admin/vendors', 'label' => 'Vendors', 'icon' => 'vendors', 'hint' => 'Applications & partners', 'badge' => Vendor::where('status', 'pending')->count()],
                ['href' => '/admin/products', 'label' => 'Products', 'icon' => 'products', 'hint' => 'Review & feature', 'badge' => Product::where('status', 'pending')->count()],
                ['href' => '/admin/services', 'label' => 'Services', 'icon' => 'grid', 'hint' => 'Website services & enquiries'],
            ],
            'Website' => [
                ['href' => '/admin/faqs', 'label' => 'FAQs', 'icon' => 'help', 'hint' => 'Questions & answers'],
                ['href' => '/admin/insights', 'label' => 'Insights', 'icon' => 'article', 'hint' => 'Tips and guides'],
                ['href' => '/admin/settings', 'label' => 'Prices & details', 'icon' => 'money', 'hint' => 'Support prices, contact details'],
            ],
            'Affiliate' => [
                ['href' => '/admin/commissions', 'label' => 'Commission', 'icon' => 'percent', 'hint' => 'Rates & payouts per vendor'],
                ['href' => '/admin/sales', 'label' => 'Clicks & sales', 'icon' => 'sales', 'hint' => 'Affiliate performance'],
            ],
        ]);
    }

    public function currentLabel(): ?string
    {
        return $this->isCurrent('/admin/system') ? 'Site management' : parent::currentLabel();
    }

    public function notices(): Collection
    {
        $titles = ['ticket' => 'New ticket', 'booking' => 'New booking', 'contact' => 'New message'];

        return collect()
            ->concat(Submission::where('status', 'new')->latest()->limit(6)->get()->map(fn (Submission $s) => new Notice(
                $titles[$s->type] ?? 'New submission', "{$s->name}: {$s->subject}", "/admin/inbox?open={$s->id}", $s->created_at, $s->isBooking() ? 'gold' : 'blue',
            )))
            ->concat(Vendor::where('status', 'pending')->latest()->limit(3)->get()->map(fn (Vendor $v) => new Notice(
                'Vendor application', $v->company, '/admin/vendors?status=pending', $v->created_at, 'green',
            )))
            ->concat(Product::with('vendor')->where('status', 'pending')->latest('updated_at')->limit(3)->get()->map(fn (Product $p) => new Notice(
                'Product to review', "{$p->title} · {$p->vendor?->company}", '/admin/products?status=pending', $p->updated_at, 'gold',
            )))
            ->concat(Sale::with('vendor')->where('status', 'pending')->latest()->limit(3)->get()->map(fn (Sale $s) => new Notice(
                'Sale reported', "{$s->vendor->company} · ".Money::format($s->amount), '/admin/sales', $s->created_at, 'green',
            )))
            ->sortByDesc('at')->take(self::NOTICES)->values();
    }
}
