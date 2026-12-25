<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/** One click on a tracked product link. */
class Click extends Model
{
    use HasUuids;

    public const UPDATED_AT = null;

    protected $fillable = ['product_id', 'vendor_id', 'referrer', 'user_agent'];
}
