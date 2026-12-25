<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

/** A sale a vendor made through one of our tracked links. */
class Sale extends Model
{
    use HasUuids;

    public const STATUSES = ['pending', 'approved', 'paid', 'rejected'];

    protected $attributes = ['status' => 'pending'];

    protected $fillable = [
        'vendor_id', 'product_id', 'click_id', 'order_ref', 'amount', 'commission_rate', 'commission', 'status', 'source',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'commission_rate' => 'decimal:2', 'commission' => 'decimal:2'];
    }

    /**
     * Saves a sale with the commission it earns. The product's own rate goes before the vendor's.
     *
     * @param  'vendor'|'postback'  $source
     *
     * @throws ValidationException when the click or product isn't this vendor's, or the order is already saved
     */
    public static function report(Vendor $vendor, string $orderRef, float $amount, string $source, ?string $productId = null, ?string $clickId = null): self
    {
        if ($clickId) {
            $click = Click::where('vendor_id', $vendor->id)->find($clickId);
            $productId = $click->product_id ?? throw ValidationException::withMessages(['click_id' => "That click ID isn't from one of your links."]);
        }
        $product = null;
        if ($productId) {
            $product = $vendor->products()->find($productId) ?? throw ValidationException::withMessages(['product_id' => 'Choose one of your products.']);
        }

        $rate = (float) ($product->commission_rate ?? $vendor->commission_rate);
        $sale = self::firstOrCreate(['vendor_id' => $vendor->id, 'order_ref' => $orderRef], [
            'product_id' => $product?->id,
            'click_id' => $clickId,
            'amount' => $amount,
            'commission_rate' => $rate,
            'commission' => round($amount * $rate / 100, 2),
            'source' => $source,
        ]);

        return $sale->wasRecentlyCreated
            ? $sale
            : throw ValidationException::withMessages(['order_ref' => 'That order number was already reported.']);
    }

    /** @return BelongsTo<Vendor, $this> */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
