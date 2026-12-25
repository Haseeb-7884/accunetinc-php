<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ContactController extends PublicFormController
{
    private const PAGE = '/#contact';

    public function store(ContactRequest $request): JsonResponse|RedirectResponse
    {
        if ($this->isBot($request)) {
            return $this->sent($request, 'OK', self::PAGE);
        }

        $service = $request->validated('service');

        return $this->receive($request, 'MSG', [
            'type' => 'contact',
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'category' => $service,
            'subject' => 'Website enquiry'.($service ? ": {$service}" : ''),
            'message' => $request->validated('message'),
        ], self::PAGE);
    }
}
