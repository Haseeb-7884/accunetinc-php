<?php

namespace App\Http\Controllers\Admin;

use App\Actions\ApproveVendor;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\CommissionRequest;
use App\Http\Requests\Dashboard\VendorRequest;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class VendorController extends Controller
{
    public function index(Request $request): View
    {
        $status = $this->text($request, 'status');
        $status = in_array($status, Vendor::STATUSES, true) ? $status : '';
        $counts = Vendor::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.vendors', [
            'status' => $status,
            'statuses' => ['' => 'All', ...array_combine(Vendor::STATUSES, array_map(Str::ucfirst(...), Vendor::STATUSES))],
            'counts' => ['' => $counts->sum(), ...array_fill_keys(Vendor::STATUSES, 0), ...$counts],
            'vendors' => Vendor::query()
                ->when($status, fn ($query) => $query->where('status', $status))
                ->withCount('products')
                ->withSum(['sales as commission_total' => fn ($query) => $query->where('status', '!=', 'rejected')], 'commission')
                ->latest()->get(),
            'editing' => $request->has('new') ? new Vendor : Vendor::find($this->text($request, 'edit')),
        ]);
    }

    public function store(VendorRequest $request, ApproveVendor $approve): JsonResponse|RedirectResponse
    {
        $vendor = new Vendor($request->details());
        $vendor->forceFill(['commission_rate' => $request->validated('commission_rate'), 'admin_notes' => 'Added by admin'])->save();

        $text = "{$vendor->company} added as pending.";
        if ($request->boolean('approve')) {
            try {
                $text = "{$vendor->company} added. ".$approve($vendor, (float) $vendor->commission_rate);
            } catch (TransportExceptionInterface $e) {
                report($e);
                $text .= " The invite email couldn't be sent. Check the email settings, then approve them from the list.";
            }
        }

        return $this->done($request, 'Vendor added', $text, route('admin.vendors'));
    }

    public function approve(CommissionRequest $request, Vendor $vendor, ApproveVendor $approve): JsonResponse|RedirectResponse
    {
        try {
            return $this->done($request, $approve($vendor, $request->rate()));
        } catch (TransportExceptionInterface $e) {
            report($e);
            $this->refuse("The invite email couldn't be sent, so nothing was changed. Check the email settings and try again.");
        }
    }

    /** The company details. A changed email is also what the vendor signs in with from now on. */
    public function update(VendorRequest $request, Vendor $vendor): JsonResponse|RedirectResponse
    {
        DB::transaction(function () use ($request, $vendor) {
            $login = $vendor->login();
            $vendor->fill($request->details())->forceFill(['commission_rate' => $request->validated('commission_rate')])->save();
            $login?->update(['email' => $vendor->email]);
        });

        return $this->done($request, 'Vendor updated', "{$vendor->company} updated.", route('admin.vendors'));
    }

    /** The agreed commission and our own notes. */
    public function terms(CommissionRequest $request, Vendor $vendor): JsonResponse|RedirectResponse
    {
        $notes = $request->validate(['admin_notes' => ['nullable', 'string', 'max:3000']]);
        $vendor->forceFill([...$notes, 'commission_rate' => $request->rate()])->save();

        return $this->done($request, 'Saved');
    }

    /** The products of a vendor that isn't approved are hidden from the Deals page by themselves. */
    public function status(Request $request, Vendor $vendor): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['rejected', 'suspended'])]]);
        $vendor->forceFill($data)->save();

        return $this->done($request, "Vendor {$vendor->status}.");
    }

    /** Removes the vendor with its products and login. Sales are money records, so those vendors can only be suspended. */
    public function destroy(Request $request, Vendor $vendor): JsonResponse|RedirectResponse
    {
        if ($vendor->sales()->exists()) {
            $this->refuse("{$vendor->company} has reported sales, and deleting them would erase your commission records. Suspend the vendor instead.");
        }
        DB::transaction(function () use ($vendor) {
            $login = $vendor->login();
            $vendor->delete();
            $login?->delete();
        });

        return $this->done($request, 'Vendor deleted');
    }
}
