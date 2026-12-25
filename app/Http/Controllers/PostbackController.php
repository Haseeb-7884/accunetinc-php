<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/** Called by a vendor's shop when an order is paid. The sale waits for our review. */
class PostbackController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $key = $request->input('key');
        $vendor = is_string($key) ? Vendor::where('status', 'approved')->firstWhere('api_key', $key) : null;
        if (! $vendor) {
            return $this->refused('invalid key', 401);
        }

        $data = Validator::make($request->all(), [
            'order_id' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999'],
            'click_id' => ['nullable', 'uuid'],
        ]);
        if ($data->fails()) {
            return $this->refused($data->errors()->has('click_id') ? 'invalid click_id' : 'order_id and a positive amount are required');
        }

        try {
            $sale = Sale::report($vendor, $request->input('order_id'), (float) $request->input('amount'), 'postback', clickId: $request->input('click_id'));
        } catch (ValidationException $e) {
            // Shops may call twice for the same order; that is fine.
            return isset($e->errors()['order_ref']) ? response()->json(['ok' => true, 'duplicate' => true]) : $this->refused('unknown click_id');
        }

        return response()->json(['ok' => true, 'id' => $sale->id]);
    }

    private function refused(string $error, int $status = 400): JsonResponse
    {
        return response()->json(['ok' => false, 'error' => $error], $status);
    }
}
