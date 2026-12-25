<?php

namespace App\Http\Controllers;

use App\Http\Requests\HelpDeskRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HelpDeskController extends PublicFormController
{
    private const PAGE = '/help-desk#ticket';

    public function show(): View
    {
        return view('help-desk');
    }

    public function store(HelpDeskRequest $request): JsonResponse|RedirectResponse
    {
        if ($this->isBot($request)) {
            return $this->sent($request, 'OK', self::PAGE);
        }

        $system = $request->validated('system_info');

        return $this->receive($request, 'ACC', [
            'type' => 'ticket',
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'company' => $request->validated('company'),
            'subject' => $request->validated('subject'),
            'category' => $request->validated('category'),
            'priority' => $request->validated('priority'),
            'message' => $request->validated('description'),
            'meta' => $system ? ['system' => $system] : [],
        ], self::PAGE);
    }
}
