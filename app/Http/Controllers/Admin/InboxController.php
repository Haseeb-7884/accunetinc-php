<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RequestStatus;
use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InboxController extends Controller
{
    private const TYPES = ['' => 'All', 'ticket' => 'Tickets', 'booking' => 'Bookings', 'contact' => 'Messages'];

    public function index(Request $request): View
    {
        $type = $this->text($request, 'type');
        $type = isset(self::TYPES[$type]) ? $type : '';
        $status = RequestStatus::tryFrom($this->text($request, 'status'));
        $search = mb_substr($this->text($request, 'q'), 0, 80);

        $new = Submission::where('status', 'new')->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');
        // Keeps the filters in every link of the page.
        $filters = array_filter(['type' => $type, 'status' => $status?->value, 'q' => $search]);

        return view('admin.inbox.index', [
            'types' => self::TYPES,
            'type' => $type,
            'status' => $status,
            'search' => $search,
            'filters' => $filters,
            'counts' => $new->isEmpty() ? [] : ['' => $new->sum(), ...$new],
            'submissions' => Submission::query()
                ->when($type, fn ($query) => $query->where('type', $type))
                ->when($status, fn ($query) => $query->where('status', $status))
                ->when($search, fn ($query) => $query->whereAny(['name', 'email', 'subject', 'ref'], 'like', "%{$search}%"))
                ->latest()->limit(200)->get(),
            'open' => Submission::find($this->text($request, 'open')),
        ]);
    }

    /**
     * A new status or a note for the customer goes into the request's history, which the
     * customer sees on "Track my request".
     */
    public function update(Request $request, Submission $submission): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::enum(RequestStatus::class)],
            'note' => ['nullable', 'string', 'max:2000'],
            'payment_status' => ['sometimes', Rule::in(['unpaid', 'paid', 'refunded'])],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $note = trim($data['note'] ?? '');

        $submission->fill(array_diff_key($data, ['note' => true]));
        $paid = $submission->isDirty('payment_status') && $submission->payment_status === 'paid';
        if ($paid || $note || $submission->isDirty('status')) {
            $submission->addToTimeline('team', $note ?: ($paid ? 'Payment received. Thank you!' : null));
        }
        $submission->save();

        return $this->done($request, $note ? "Update added to the customer's tracking page" : 'Saved');
    }

    public function destroy(Request $request, Submission $submission): JsonResponse|RedirectResponse
    {
        $submission->delete();

        return $this->done($request, 'Deleted', page: route('admin.inbox', $request->only('type', 'status', 'q')));
    }
}
