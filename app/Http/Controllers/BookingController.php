<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Submission;
use App\Support\BookingCalendar;
use App\Support\Content;
use App\Support\TrackedRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends PublicFormController
{
    private const PAGE = '/book#booking';

    public function show(Request $request): View
    {
        $plans = Content::plans();
        $chosen = old('plan', $request->query('plan'));
        // After booking without JavaScript, the page shows the confirmation instead of the form.
        $booked = Submission::findByRef((string) session('form_ref'));

        return view('book.show', [
            'plans' => $plans,
            'planId' => is_string($chosen) && isset($plans[$chosen]) ? $chosen : $plans->keys()->first(),
            'days' => BookingCalendar::days(),
            'booked' => $booked ? new TrackedRequest($booked) : null,
        ]);
    }

    public function store(BookingRequest $request): JsonResponse|RedirectResponse
    {
        if ($this->isBot($request)) {
            return parent::sent($request, 'OK', self::PAGE);
        }

        $planId = $request->validated('plan');
        $plan = Content::plans()[$planId];
        $day = $request->day();
        $hour = $request->integer('preferred_hour');

        // A service is booked once, so there is no quantity.
        return $this->receive($request, 'BKG', [
            'type' => 'booking',
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'phone' => $request->validated('phone'),
            'subject' => $plan->name,
            'category' => 'Remote support',
            'plan_id' => $planId,
            'amount' => $plan->amount,
            'message' => $request->validated('issue'),
            'meta' => [
                'preferred_time' => BookingCalendar::describe($day, $hour),
                'preferred_date' => $day->toDateString(),
                'preferred_hour' => $hour,
                'timezone' => $request->validated('timezone'),
            ],
        ], self::PAGE);
    }

    /** With JavaScript the confirmation replaces the form, so it is sent along. */
    protected function sent(Request $request, string $ref, string $page): JsonResponse|RedirectResponse
    {
        if (! $request->expectsJson()) {
            return parent::sent($request, $ref, $page);
        }

        $booked = new TrackedRequest(Submission::firstWhere('ref', $ref));

        return response()->json(['ref' => $ref, 'html' => view('book.done', ['booked' => $booked])->render()]);
    }
}
