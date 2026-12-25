<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $login = $request->validate(
            ['email' => ['required', 'string'], 'password' => ['required', 'string'], 'next' => ['nullable', 'string']],
            ['required' => 'Please enter your email and password.'],
        );

        // Ten wrong attempts per visitor every 15 minutes.
        $key = 'signin:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            throw ValidationException::withMessages(['email' => 'Too many sign-in attempts. Please wait 15 minutes and try again.']);
        }
        if (! Auth::attempt(['email' => Str::lower(trim($login['email'])), 'password' => $login['password']], remember: true)) {
            RateLimiter::hit($key, 15 * 60);
            throw ValidationException::withMessages(['email' => "That email and password don't match. Please try again."]);
        }
        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect($this->nextPage($login['next'] ?? null) ?? $request->user()->home())
            ->with('toast', ['kind' => 'success', 'title' => 'Signed in', 'text' => 'Welcome back to your dashboard.']);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('toast', ['kind' => 'success', 'title' => "You've been logged out", 'text' => 'See you next time.']);
    }

    /** Only pages inside the dashboards, so a link can't send people to another website. */
    private function nextPage(?string $path): ?string
    {
        return $path && preg_match('#^/(admin|vendor)(/[\w/-]*)?$#', $path) ? $path : null;
    }
}
