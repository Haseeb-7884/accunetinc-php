<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

/** What the website's public forms share: spam protection, saving and answering. */
abstract class PublicFormController extends Controller
{
    /**
     * Saves a request and answers with its reference.
     *
     * @param  string  $prefix  start of the reference, such as MSG
     * @param  array<string, mixed>  $data
     * @param  string  $page  where visitors without JavaScript return to
     */
    protected function receive(Request $request, string $prefix, array $data, string $page): JsonResponse|RedirectResponse
    {
        return $this->accept($request, fn () => Submission::receive($prefix, $data)->ref, $page);
    }

    /**
     * Runs the save unless this visitor has sent too many forms.
     *
     * @param  Closure(): string  $save  returns the reference
     */
    protected function accept(Request $request, Closure $save, string $page): JsonResponse|RedirectResponse
    {
        // Six requests per visitor every 10 minutes, shared by all public forms.
        $key = 'form:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 6)) {
            $message = "You've sent several requests in a short time. Please wait a few minutes and try again.";

            return $request->expectsJson()
                ? response()->json(['message' => $message], 429)
                : redirect($page)->withInput()->with('form_error', $message);
        }
        RateLimiter::hit($key, 600);

        return $this->sent($request, $save(), $page);
    }

    /** Only bots fill in the hidden field. They get a normal-looking answer and nothing is saved. */
    protected function isBot(Request $request): bool
    {
        return $request->filled('website_hp');
    }

    protected function sent(Request $request, string $ref, string $page): JsonResponse|RedirectResponse
    {
        return $request->expectsJson()
            ? response()->json(['ref' => $ref])
            : redirect($page)->with('form_ref', $ref);
    }
}
