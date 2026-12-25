<?php

namespace App\Enums;

/** Where a request stands, as shown in the admin inbox and on "Track my request". */
enum RequestStatus: string
{
    case New = 'new';
    case Approved = 'approved';
    case InProgress = 'in_progress';
    case Waiting = 'waiting';
    case Resolved = 'resolved';
    case Closed = 'closed';
    case Cancelled = 'cancelled';

    /** The main steps shown on the progress bar. */
    public const STEPS = [self::New, self::Approved, self::InProgress, self::Resolved];

    /** What our team sees. */
    public function label(): string
    {
        return match ($this) {
            self::New => 'New',
            self::Approved => 'Approved',
            self::InProgress => 'In progress',
            self::Waiting => 'Waiting on customer',
            self::Resolved => 'Resolved',
            self::Closed => 'Closed',
            self::Cancelled => 'Cancelled',
        };
    }

    /** What the customer sees. */
    public function customerLabel(): string
    {
        return match ($this) {
            self::New => 'Received',
            self::Waiting => 'Waiting on you',
            self::Resolved => 'Completed',
            default => $this->label(),
        };
    }

    public function customerText(): string
    {
        return match ($this) {
            self::New => 'We have your request and will review it within one business day.',
            self::Approved => 'Your request is approved and on our schedule.',
            self::InProgress => 'A technician is working on it now.',
            self::Waiting => 'We need something from you to carry on. See the latest note.',
            self::Resolved => "All done. Reply to our email if anything still isn't right.",
            self::Closed => 'This request is closed.',
            self::Cancelled => 'This request was cancelled.',
        };
    }

    /** Colours of the status badge. */
    public function badge(): string
    {
        return match ($this) {
            self::New => 'bg-sky-100 text-sky-700',
            self::Approved, self::Resolved => 'bg-green-100 text-green-700',
            self::InProgress => 'bg-gold-500/20 text-ink',
            self::Waiting => 'bg-purple-100 text-purple-700',
            self::Closed => 'bg-slate-200 text-slate-700',
            self::Cancelled => 'bg-red-100 text-red-700',
        };
    }

    /** No more work follows, so there is nothing left to pay or to wait for. */
    public function isStopped(): bool
    {
        return $this === self::Closed || $this === self::Cancelled;
    }

    /** How far along the progress bar this status is. */
    public function step(): int
    {
        return (int) array_search($this === self::Waiting ? self::InProgress : $this, self::STEPS, true);
    }
}
