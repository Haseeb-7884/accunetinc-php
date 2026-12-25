<?php

namespace Database\Seeders;

use App\Models\Click;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

/**
 * Demo vendors and products, to see the Deals page and the portal at work:
 *
 *   php artisan db:seed --class=DemoSeeder
 *
 * To see the vendor dashboard, give the demo vendor a password:
 *
 *   php artisan vendor:login dell-demo@example.com
 *
 * Safe to run again. Not for the live site.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $dell = $this->vendor('dell-demo@example.com', 'approved', 12, [
            'company' => 'Dell (Demo)',
            'contact_name' => 'Demo Partner Manager',
            'phone' => '+1 (800) 555-0142',
            'website' => 'https://www.dell.com',
            'category' => 'Hardware & devices',
            'description' => 'DEMO vendor for testing the Accunet partner portal: business laptops, monitors, docks and accessories.',
        ]);
        $this->vendor('northwind-demo@example.com', 'pending', 10, [
            'company' => 'Northwind Tech Supplies (Demo)',
            'contact_name' => 'Demo Applicant',
            'phone' => '+1 (510) 555-0199',
            'website' => 'https://example.com',
            'category' => 'Networking',
            'description' => 'DEMO application waiting for admin approval.',
        ]);

        // The newest comes first on the Deals page, so each one is a minute older than the last.
        $createdAt = now();
        foreach ($this->products() as $code => $product) {
            Product::firstOrNew(['code' => $code])->forceFill([
                ...$product,
                'code' => $code,
                'vendor_id' => $dell->id,
                'category' => 'Hardware & devices',
                'destination_url' => 'https://www.dell.com/en-us',
                'created_at' => $createdAt = $createdAt->copy()->subMinute(),
            ])->save();
        }

        if ($dell->sales()->doesntExist()) {
            $this->clicksAndSales($dell);
        }
    }

    /** 30 days of clicks, and sales in every status. */
    private function clicksAndSales(Vendor $vendor): void
    {
        $products = $vendor->products()->where('status', 'active')->orderBy('code')->get();
        $statuses = ['paid', 'paid', 'approved', 'approved', 'pending', 'pending', 'pending', 'rejected'];

        for ($i = 0; $i < 64; $i++) {
            $product = $products[$i % $products->count()];
            $click = new Click(['product_id' => $product->id, 'vendor_id' => $vendor->id, 'user_agent' => 'Demo visitor']);
            $click->created_at = now()->subMinutes(random_int(120, 29 * 24 * 60));
            $click->save();

            if ($i % 7 === 0 && $status = $statuses[$i / 7] ?? null) {
                $sale = Sale::report($vendor, 'DEMO-'.(1001 + $i / 7), $product->price, $i % 2 ? 'postback' : 'vendor', clickId: $click->id);
                $sale->forceFill(['status' => $status, 'created_at' => $click->created_at->addHour()])->save();
            }
        }
    }

    /** @param  array<string, string>  $details */
    private function vendor(string $email, string $status, int $commission, array $details): Vendor
    {
        $vendor = Vendor::firstOrNew(['email' => $email]);
        $vendor->forceFill([...$details, 'status' => $status, 'commission_rate' => $commission, 'admin_notes' => 'Demo data.'])->save();

        return $vendor;
    }

    /** @return array<string, array<string, mixed>> */
    private function products(): array
    {
        $color = fn (string ...$values) => ['name' => 'Color', 'type' => 'color', 'values' => $values];
        $text = fn (string $name, string ...$values) => ['name' => $name, 'type' => 'text', 'values' => $values];

        return [
            'demodell01' => [
                'title' => '14-inch Business Laptop (Demo)', 'price' => 1049, 'status' => 'active', 'featured' => true, 'commission_rate' => 15,
                'description' => 'Lightweight 14" laptop for remote teams: Intel Core Ultra 7, 16 GB RAM, 512 GB SSD, all-day battery.',
                'options' => [$color('#1f2937', '#9ca3af'), $text('Memory', '16 GB', '32 GB'), $text('Storage', '512 GB SSD', '1 TB SSD')],
            ],
            'demodell02' => [
                'title' => '27-inch 4K USB-C Monitor (Demo)', 'price' => 429, 'status' => 'active', 'featured' => true,
                'description' => '27" 4K IPS display with one-cable USB-C charging (90 W) and a built-in KVM switch.',
                'options' => [$text('Size', '24 inch', '27 inch', '32 inch')],
            ],
            'demodell03' => [
                'title' => 'Wireless Keyboard & Mouse Combo (Demo)', 'price' => 79, 'status' => 'active',
                'description' => 'Quiet keys, multi-device pairing and up to 36 months of battery life.',
                'options' => [$color('#111827', '#f8fafc', '#1d4ed8'), $text('Layout', 'US English', 'UK English')],
            ],
            'demodell04' => [
                'title' => 'USB-C Docking Station (Demo)', 'price' => 239, 'status' => 'active',
                'description' => 'Connect two 4K screens, Ethernet and USB with one cable. Works with most USB-C laptops.',
                'options' => [$text('Power', '130 W', '180 W')],
            ],
            'demodell05' => [
                'title' => 'Compact Tower Workstation (Demo)', 'price' => 1599, 'status' => 'active',
                'description' => 'Small-form workstation for design and engineering: Core i9, 32 GB RAM, pro graphics.',
                'options' => [$text('Variant', 'Standard', 'Pro graphics')],
            ],
            // Left "pending" on purpose, to test product approval.
            'demodell06' => [
                'title' => 'Noise-cancelling Headset (Demo)', 'price' => 149, 'status' => 'pending',
                'description' => 'Teams and Zoom certified headset with a boom mic. Waiting for admin approval.',
                'options' => [$color('#0f172a', '#e2e8f0')],
            ],
        ];
    }
}
