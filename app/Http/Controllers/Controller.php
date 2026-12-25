<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

abstract class Controller
{
    /** A value from the address as plain text; anything else, such as ?q[]=x, counts as empty. */
    protected function text(Request $request, string $name): string
    {
        $value = $request->input($name);

        return is_string($value) ? trim($value) : '';
    }

    /**
     * Answers a dashboard form that worked. resources/js/dashboard shows the message and
     * refreshes the page; without JavaScript the browser is sent to the page instead.
     *
     * @param  string|null  $page  where to go next; by default people stay where they are
     */
    protected function done(Request $request, string $title, ?string $text = null, ?string $page = null): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['title' => $title, 'text' => $text, 'page' => $page]);
        }

        return ($page ? redirect($page) : back())->with('toast', ['kind' => 'success', 'title' => $title, 'text' => $text]);
    }

    /** Stops a dashboard form with a message that isn't about one field. */
    protected function refuse(string $message): never
    {
        throw ValidationException::withMessages(['form' => $message]);
    }
}
