<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ProfileRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('vendor.profile', ['vendor' => $request->user()->vendor]);
    }

    public function update(ProfileRequest $request): JsonResponse|RedirectResponse
    {
        $request->user()->vendor->update($request->validated());

        return $this->done($request, 'Profile saved.');
    }
}
