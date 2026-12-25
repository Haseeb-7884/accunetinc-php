<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Support\Content;
use App\Support\TrackedRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** "Track my request": a reference shows the status, the history and the notes from our team. */
class TrackController extends Controller
{
    private const NOT_FOUND = "We couldn't find that booking number. Please check it and try again.";

    public function show(Request $request): View
    {
        $ref = Str::limit(Str::upper($this->text($request, 'ref')), 24, '');
        $found = $ref === '' ? null : $this->find($request, $ref);

        return view('track.show', [
            'ref' => $ref,
            'item' => $found instanceof Submission ? new TrackedRequest($found) : null,
            'error' => is_string($found) ? $found : session('track_error'),
        ]);
    }

    /** The same lookup for the page's script, which shows the result without reloading. */
    public function lookup(Request $request): JsonResponse
    {
        $found = $this->find($request, $this->text($request, 'ref'));

        return $found instanceof Submission
            ? response()->json($this->result($found))
            : response()->json(['message' => $found], 422);
    }

    /** The customer chooses to pay now (priority) or later, after booking or from the tracking page. */
    public function payChoice(Request $request): JsonResponse|RedirectResponse
    {
        $choice = $this->text($request, 'choice');
        $found = $this->choose($request, $choice);

        if ($request->expectsJson()) {
            return $found instanceof Submission
                ? response()->json($this->result($found))
                : response()->json(['message' => $found], 422);
        }

        return $found instanceof Submission
            ? redirect()->route('track', ['ref' => $found->ref])
            : redirect()->route('track')->with('track_error', $found);
    }

    /** Saves the choice. Answers with the booking, or with a message for the visitor. */
    private function choose(Request $request, string $choice): Submission|string
    {
        if (! isset(Content::payOptions()[$choice])) {
            return 'Please choose an option.';
        }
        if (! RateLimiter::attempt('pay-choice:'.$request->ip(), 20, fn () => true, 600)) {
            return 'Too many changes in a short time. Please wait a few minutes.';
        }
        $booking = Submission::findByRef($this->text($request, 'ref'));
        if (! $booking) {
            return self::NOT_FOUND;
        }
        if (! (new TrackedRequest($booking))->canPay()) {
            return 'This request has nothing to pay.';
        }

        if (($booking->meta['pay_choice'] ?? null) !== $choice) {
            $booking->meta = [...$booking->meta, 'pay_choice' => $choice];
            $booking->addToTimeline('customer', $choice === 'now'
                ? 'Chose to pay now (priority booking).'
                : 'Chose to pay later (standard booking).');
            $booking->save();
        }

        return $booking;
    }

    /** The request with this reference, or a message for the visitor. */
    private function find(Request $request, string $ref): Submission|string
    {
        // Limits guessing: references are the only key to this page.
        if (! RateLimiter::attempt('track:'.$request->ip(), 15, fn () => true, 600)) {
            return 'Too many lookups in a short time. Please wait a few minutes.';
        }

        return Submission::findByRef($ref) ?? self::NOT_FOUND;
    }

    /** @return array{ref: string, html: string} */
    private function result(Submission $found): array
    {
        return ['ref' => $found->ref, 'html' => view('track.result', ['item' => new TrackedRequest($found)])->render()];
    }
}
