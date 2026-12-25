<?php

namespace App\Models;

use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** A request sent from the website: contact message, help desk ticket or support booking. */
class Submission extends Model
{
    use HasUuids;

    /** The history shown to the customer keeps this many entries. */
    private const TIMELINE_LIMIT = 50;

    protected $attributes = ['status' => 'new', 'payment_status' => 'unpaid'];

    protected $fillable = [
        'ref', 'type', 'status', 'name', 'email', 'company', 'phone', 'subject', 'category',
        'priority', 'message', 'plan_id', 'amount', 'payment_status', 'meta', 'admin_notes',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'meta' => 'array', 'status' => RequestStatus::class];
    }

    /**
     * Saves a new request with its own reference, such as MSG-261225-4K7QZ. Its history
     * starts with "new", which is what the tracking page shows first.
     *
     * @param  array<string, mixed>  $data
     */
    public static function receive(string $prefix, array $data): self
    {
        do {
            $ref = $prefix.'-'.now()->utc()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (self::where('ref', $ref)->exists());

        $submission = new self([...$data, 'ref' => $ref]);
        $submission->addToTimeline('system');
        $submission->save();

        return $submission;
    }

    /** Finds a request by the reference a customer typed. */
    public static function findByRef(string $ref): ?self
    {
        $ref = Str::upper(trim($ref));

        return preg_match('/^[A-Z]{3}-\d{6}-[A-Z0-9]{4,6}$/', $ref) ? self::firstWhere('ref', $ref) : null;
    }

    /**
     * Adds the current status to the history. Customers can read the note.
     *
     * @param  'team'|'customer'|'system'  $by
     */
    public function addToTimeline(string $by, ?string $note = null): void
    {
        $entry = array_filter(['status' => $this->status->value, 'at' => now()->toIso8601String(), 'by' => $by, 'note' => $note]);
        $timeline = [...($this->meta['timeline'] ?? []), $entry];

        $this->meta = [...($this->meta ?? []), 'timeline' => array_slice($timeline, -self::TIMELINE_LIMIT)];
    }

    public function isBooking(): bool
    {
        return $this->type === 'booking';
    }
}
