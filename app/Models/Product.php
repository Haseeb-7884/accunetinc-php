<?php

namespace App\Models;

use App\Services\Cloudinary;
use App\Support\Money;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A product on the Deals page. Without a vendor it is Accunet's own. */
class Product extends Model
{
    use HasUuids;

    public const STATUSES = ['draft', 'pending', 'active', 'rejected', 'archived'];

    public const CURRENCIES = ['USD', 'EUR', 'GBP', 'CAD', 'AUD', 'PKR'];

    protected $attributes = ['status' => 'pending', 'currency' => 'USD', 'featured' => false];

    // The code, vendor, status, commission and "staff pick" are set in code only.
    protected $fillable = [
        'title', 'description', 'category', 'price', 'currency', 'destination_url',
        'image_url', 'image_public_id', 'gallery', 'options',
    ];

    protected static function booted(): void
    {
        static::creating(fn (self $product) => $product->code ??= bin2hex(random_bytes(5)));
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2', 'commission_rate' => 'decimal:2', 'featured' => 'boolean',
            'gallery' => 'array', 'options' => 'array',
        ];
    }

    /** @return BelongsTo<Vendor, $this> */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /** @return HasMany<Click, $this> */
    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class);
    }

    /**
     * Products visitors may see: active, and ours or from an approved vendor.
     *
     * @param  Builder<Product>  $query
     */
    #[Scope]
    protected function live(Builder $query): void
    {
        $query->where('status', 'active')->where(
            fn (Builder $q) => $q->whereNull('vendor_id')->orWhereRelation('vendor', 'status', 'approved')
        );
    }

    /** The price as text, or nothing when the product has none. */
    public function priceLabel(): string
    {
        return $this->price === null ? '' : Money::format($this->price, $this->currency);
    }

    /** The picture in a light format and size; Cloudinary does the resizing. */
    public function image(int $width = 600): ?string
    {
        return $this->image_url === null ? null : Cloudinary::resized($this->image_url, $width);
    }
}
