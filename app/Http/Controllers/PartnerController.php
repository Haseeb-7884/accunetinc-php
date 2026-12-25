<?php

namespace App\Http\Controllers;

use App\Http\Requests\VendorApplicationRequest;
use App\Models\Vendor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class PartnerController extends PublicFormController
{
    private const PAGE = '/partners#apply';

    public function show(): View
    {
        return view('partners');
    }

    /** A new vendor waits for approval by an admin before anything is shown. */
    public function store(VendorApplicationRequest $request): JsonResponse|RedirectResponse
    {
        if ($this->isBot($request)) {
            return $this->sent($request, 'OK', self::PAGE);
        }

        return $this->accept(
            $request,
            fn () => Vendor::create(Arr::except($request->validated(), 'agree'))->reference(),
            self::PAGE,
        );
    }
}
