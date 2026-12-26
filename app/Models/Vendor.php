<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/** A partner company that sells through Accunet. */
class Vendor extends Model
{
    use HasUuids;

    /** What vendors sell. */
    public const CATEGORIES = [
        'Software & SaaS', 'Hardware & devices', 'Networking', 'Security',
        'Cloud & hosting', 'Telephony / VoIP', 'Training & courses', 'Other',
    ];

    public const STATUSES = ['pending', 'approved', 'suspended', 'rejected'];

    /** The highest commission that can be agreed, in percent. */
    public const MAX_COMMISSION = 90;

    protected $attributes = ['status' => 'pending', 'commission_rate' => 10];

    // The status, commission and key are set in code only, never straight from a form.
    protected $fillable = ['company', 'contact_name', 'email', 'phone', 'website', 'category', 'description'];

    protected $hidden = ['api_key', 'admin_notes'];

    protected static function booted(): void
    {
        static::creating(fn (self $vendor) => $vendor->api_key ??= bin2hex(random_bytes(18)));
    }

    protected function casts(): array
    {
        return ['commission_rate' => 'decimal:2'];
    }

    /** @return Attribute<string, string> */
    protected function email(): Attribute
    {
        return Attribute::set(fn (string $email) => Str::lower(trim($email)));
    }

    /** @return HasMany<Product, $this> */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /** @return HasMany<Click, $this> */
    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class);
    }

    /** @return HasMany<Sale, $this> */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** The account made for this vendor. An admin's account that was linked to it doesn't count. */
    public function login(): ?User
    {
        return $this->user?->isAdmin() ? null : $this->user;
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /** The number we give the applicant. */
    public function reference(): string
    {
        return 'VND-'.strtoupper(substr(str_replace('-', '', $this->id), -8));
    }
}
