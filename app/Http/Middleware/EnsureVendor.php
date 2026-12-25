<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lets vendors into their dashboard. With `vendor:approved` the account must also be approved;
 * others see where their application stands.
 */
class EnsureVendor
{
    public function handle(Request $request, Closure $next, string $level = 'any'): Response
    {
        $user = $request->user();
        if ($user->isAdmin() && ! $user->vendor) {
            return redirect('/admin');
        }
        if ($user->vendor && ($level !== 'approved' || $user->vendor->isApproved())) {
            return $next($request);
        }

        return $request->isMethod('GET') && ! $request->expectsJson()
            ? response()->view('vendor.waiting', ['vendor' => $user->vendor])
            : abort(403, "Your vendor account isn't approved yet.");
    }
}
