<?php

namespace App\Support;

use App\Enums\RequestStatus;
use App\Models\Plan;
use App\Models\Submission;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * What a customer may see about a request on "Track my request". The reference alone opens
 * that page, so contact details are partly hidden and internal notes are left out.
 */
readonly class TrackedRequest
{
    private const TYPES = ['booking' => 'Support booking', 'ticket' => 'Help desk ticket', 'contact' => 'Message'];

    public string $ref;

    public string $type;

    public string $subject;

    public RequestStatus $status;

    public Carbon $createdAt;

    public Carbon $updatedAt;

    public string $name;

    public string $email;

    public ?string $phone;

    public ?string $company;

    public bool $isBooking;

    /** @var array<string, mixed>|null */
    public ?Plan $plan;

    public bool $isMonthly;

    public ?string $amount;

    public string $paymentStatus;

    public ?string $payChoice;

    public ?string $preferredTime;

    /** @var array<int, array{status: RequestStatus, at: Carbon, by: string, note: ?string}> newest first */
    public array $timeline;

    public function __construct(Submission $request)
    {
        $meta = $request->meta ?? [];

        $this->ref = $request->ref;
        $this->type = self::TYPES[$request->type] ?? 'Request';
        $this->subject = $request->subject ?: 'Your request';
        $this->status = $request->status;
        $this->createdAt = $request->created_at;
        $this->updatedAt = $request->updated_at;
        $this->name = self::shortName($request->name);
        $this->email = self::maskEmail($request->email);
        $this->phone = $request->phone ? self::maskPhone($request->phone) : null;
        $this->company = $request->company;
        $this->isBooking = $request->isBooking();
        $this->plan = Content::plans()->get($request->plan_id);
        $this->isMonthly = $request->plan_id === Plan::MONTHLY;
        $this->amount = $request->amount;
        $this->paymentStatus = $request->payment_status;
        $this->payChoice = $meta['pay_choice'] ?? null;
        $this->preferredTime = $meta['preferred_time'] ?? null;
        $this->timeline = array_reverse(array_map(fn (array $entry) => [
            'status' => RequestStatus::from($entry['status']),
            'at' => Carbon::parse($entry['at']),
            'by' => $entry['by'],
            'note' => $entry['note'] ?? null,
        ], $meta['timeline'] ?? []));
    }

    public function canPay(): bool
    {
        return $this->isBooking && $this->paymentStatus === 'unpaid' && ! $this->status->isStopped();
    }

    /** @return array{status: RequestStatus, at: Carbon, by: string, note: ?string}|null */
    public function latestNote(): ?array
    {
        foreach ($this->timeline as $entry) {
            if ($entry['note'] && $entry['by'] === 'team') {
                return $entry;
            }
        }

        return null;
    }

    /** "Muhammad Usman" → "Muhammad U." */
    private static function shortName(string $name): string
    {
        $words = preg_split('/\s+/', trim($name));

        return count($words) > 1 ? $words[0].' '.Str::substr(end($words), 0, 1).'.' : $words[0];
    }

    /** "usman@gmail.com" → "us•••@gmail.com" */
    private static function maskEmail(string $email): string
    {
        return Str::substr(Str::before($email, '@'), 0, 2).'•••@'.Str::after($email, '@');
    }

    /** "+923306007684" → "••• 7684" */
    private static function maskPhone(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        return strlen($digits) > 4 ? '••• '.substr($digits, -4) : '•••';
    }
}
