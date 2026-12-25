<?php

namespace App\Http\Controllers;

use App\Checkers\CheckFailed;
use App\Checkers\DnsUnavailable;
use App\Checkers\EmailChecker;
use App\Checkers\HostingChecker;
use App\Checkers\WebsiteChecker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/** The free checkers. Each one answers with a report, or with a message for the visitor. */
class CheckerController extends Controller
{
    public function website(Request $request, WebsiteChecker $checker): JsonResponse
    {
        return $this->run($request, 'site-check', 8, $checker->check(...));
    }

    public function email(Request $request, EmailChecker $checker): JsonResponse
    {
        return $this->run($request, 'domain-check', 10, $checker->check(...));
    }

    public function cloud(Request $request, HostingChecker $checker): JsonResponse
    {
        return $this->run($request, 'domain-check', 10, $checker->check(...));
    }

    /** @param callable(string): array<string, mixed> $check */
    private function run(Request $request, string $limit, int $max, callable $check): JsonResponse
    {
        $key = "{$limit}:{$request->ip()}";
        if (RateLimiter::tooManyAttempts($key, $max)) {
            return response()->json(['message' => "You've run several checks in a short time. Please wait a few minutes and try again."], 429);
        }
        RateLimiter::hit($key, 600);

        try {
            return response()->json(['report' => $check(Str::limit($request->string('address')->trim()->value(), 300, ''))]);
        } catch (CheckFailed $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (DnsUnavailable $e) {
            report($e);

            return response()->json(['message' => "We couldn't reach the DNS servers to check that domain just now. Please try again in a minute."], 503);
        }
    }
}
