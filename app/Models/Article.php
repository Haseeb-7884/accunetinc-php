<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * An article on the Insights page. Its text is written in parts with an empty line between them:
 *
 *   ## A heading
 *   - a list, one line per item
 *   > a tip in a box, with buttons to our help desk and remote support
 *   Anything else is a paragraph.
 */
class Article extends Model
{
    use HasSlug, HasUuids;

    /** The category sets the colour and the cover picture. */
    public const CATEGORIES = ['Troubleshooting', 'Security', 'Google Workspace', 'Microsoft 365', 'Cloud', 'General'];

    protected $attributes = ['category' => 'Troubleshooting', 'read_mins' => 3, 'active' => true];

    protected $fillable = ['title', 'excerpt', 'category', 'body', 'read_mins', 'published_on', 'active'];

    protected function casts(): array
    {
        return ['published_on' => 'date', 'active' => 'boolean'];
    }

    /** @return array<int, array{type: string, text?: string, items?: array<int, string>}> */
    public function blocks(): array
    {
        $parts = preg_split('/\R\s*\R/', trim($this->body), flags: PREG_SPLIT_NO_EMPTY);

        return array_map(fn (string $part) => match (true) {
            str_starts_with($part, '## ') => ['type' => 'heading', 'text' => substr($part, 3)],
            str_starts_with($part, '> ') => ['type' => 'tip', 'text' => substr($part, 2)],
            str_starts_with($part, '- ') => ['type' => 'list', 'items' => array_map(fn (string $line) => preg_replace('/^- /', '', trim($line)), preg_split('/\R/', $part))],
            default => ['type' => 'paragraph', 'text' => $part],
        }, array_map('trim', $parts));
    }
}
