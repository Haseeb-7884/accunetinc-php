<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/** A question on the FAQ page. */
class Faq extends Model
{
    use HasUuids;

    public const TOPICS = [
        'general' => ['title' => 'General', 'text' => 'Who we are and how we work.'],
        'services' => ['title' => 'Services', 'text' => 'Websites, Google Workspace & Microsoft 365, cloud and AI consulting.'],
        'remote-support' => ['title' => 'Remote IT support', 'text' => 'Fixing your computer from a distance.'],
        'deals' => ['title' => 'IT deals & shopping', 'text' => 'How our recommended products work.'],
        'vendors' => ['title' => 'Vendors & partners', 'text' => 'Listing your products with Accunet.'],
    ];

    protected $attributes = ['topic' => 'general', 'home' => false, 'sort' => 100, 'active' => true];

    protected $fillable = ['topic', 'question', 'answer', 'home', 'sort', 'active'];

    protected function casts(): array
    {
        return ['home' => 'boolean', 'active' => 'boolean'];
    }
}
