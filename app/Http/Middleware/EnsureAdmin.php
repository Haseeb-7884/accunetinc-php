<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Only admins may use the admin area. Vendors go to their own dashboard. */
class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->isAdmin()) {
            return $next($request);
        }

        return $request->isMethod('GET') && ! $request->expectsJson() ? redirect('/vendor') : abort(403, "You don't have permission to do that.");
    }
}
