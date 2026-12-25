<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/** Makes the page address from the title. It stays the same when the title changes later, so links keep working. */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function (self $model) {
            $slug = Str::limit(Str::slug($model->title), 60, '');
            $model->slug ??= self::where('slug', $slug)->exists() ? $slug.'-'.Str::lower(Str::random(4)) : $slug;
        });
    }
}
