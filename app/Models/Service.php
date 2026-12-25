<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/** A service shown on the website. */
class Service extends Model
{
    use HasSlug, HasUuids;

    protected $attributes = ['icon' => 'web', 'sort' => 100, 'active' => true, 'points' => '[]'];

    protected $fillable = ['title', 'summary', 'points', 'icon', 'price_label', 'cta_label', 'cta_url', 'sort', 'active'];

    protected function casts(): array
    {
        return ['points' => 'array', 'active' => 'boolean'];
    }
}
