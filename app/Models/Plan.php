<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/** A remote support price: one session, a monthly plan or extra time. */
class Plan extends Model
{
    /** The plan that is paid every month. */
    public const MONTHLY = 'care';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['name', 'amount', 'unit', 'description', 'features', 'cta', 'featured'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'features' => 'array', 'featured' => 'boolean'];
    }

    /** "$49", or "$49.50" when there are cents */
    protected function price(): Attribute
    {
        return Attribute::get(fn () => str_replace('.00', '', Money::format($this->amount)));
    }
}
