<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\PlanRequest;
use App\Http\Requests\Dashboard\SettingRequest;
use App\Models\Plan;
use App\Models\Setting;
use App\Support\Content;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Remote support prices, company details and payment terms. */
class SettingController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.settings', [
            'plans' => Content::plans(),
            'editing' => Content::plans()->get($this->text($request, 'edit')),
        ]);
    }

    public function update(SettingRequest $request): JsonResponse|RedirectResponse
    {
        Setting::put($request->validated());

        return $this->done($request, 'Details saved', 'The website shows them now.');
    }

    public function updatePlan(PlanRequest $request, Plan $plan): JsonResponse|RedirectResponse
    {
        $plan->update($request->validated());

        return $this->done($request, 'Price updated', "{$plan->name}: {$plan->price} {$plan->unit}", route('admin.settings'));
    }
}
