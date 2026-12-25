<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Setting a password from an emailed link, and changing it inside the dashboard. */
class PasswordController extends Controller
{
    /** "Forgot password": emails a link. The answer is the same whether or not the account exists. */
    public function sendLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'string']], ['required' => 'Enter your email above first.']);
        $this->limit('reset:'.$request->ip(), 3, 'email', 'Too many reset requests. Please wait a few minutes.');

        Password::broker('users')->sendResetLink(['email' => Str::lower(trim($request->input('email')))]);

        return redirect()->route('login')->withInput($request->only('email'))
            ->with('link_sent', 'If that email has an account, a reset link is on its way.');
    }

    /** The page behind the link in a reset or invite email. */
    public function edit(Request $request, string $kind, string $token): View|RedirectResponse
    {
        $email = $this->text($request, 'email');
        $broker = Password::broker($this->broker($kind));
        $user = $broker->getUser(['email' => $email]);
        if (! $user || ! $broker->tokenExists($user, $token)) {
            return $this->expired();
        }

        return view('auth.password', ['kind' => $kind, 'token' => $token, 'email' => $email]);
    }

    public function store(Request $request, string $kind): RedirectResponse
    {
        $request->validate(['email' => ['required', 'string'], 'token' => ['required', 'string'], ...$this->newPassword()], $this->messages());

        $status = Password::broker($this->broker($kind))->reset(
            $request->only('email', 'token', 'password'),
            fn (User $user, string $password) => $this->save($user, $password),
        );
        if ($status !== Password::PASSWORD_RESET) {
            return $this->expired();
        }
        $request->session()->regenerate();

        return redirect($request->user()->home())
            ->with('toast', ['kind' => 'success', 'title' => 'Password saved', 'text' => "You're all set."]);
    }

    /** Changing the password while signed in needs the current one. */
    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate(['current' => ['required', 'string'], ...$this->newPassword(), 'password' => [...$this->newPassword()['password'], 'different:current']], [
            ...$this->messages(),
            'current.required' => 'Enter your current password.',
            'password.different' => 'Choose a password different from the current one.',
        ]);

        $user = $request->user();
        $this->limit("password:{$user->id}", 5, 'current', 'Too many attempts. Please wait 15 minutes.');
        if (! Hash::check($request->input('current'), $user->password)) {
            throw ValidationException::withMessages(['current' => "Your current password isn't right."]);
        }
        $this->save($user, $request->input('password'));

        return $this->done($request, 'Password changed', 'Use your new password next time you sign in.');
    }

    /** Signing in again renews this browser's login; "remember me" on other devices stops working. */
    private function save(User $user, string $password): void
    {
        $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)]);
        $user->email_verified_at ??= now();
        $user->save();
        Auth::login($user, remember: true);
    }

    private function broker(string $kind): string
    {
        return $kind === 'invite' ? 'invites' : 'users';
    }

    private function expired(): RedirectResponse
    {
        return redirect()->route('login')
            ->withErrors(['email' => 'That link has expired or was already used. Sign in or request a new one.']);
    }

    /** @return array<string, array<int, string>> */
    private function newPassword(): array
    {
        return ['password' => ['required', 'string', 'min:8', 'max:200'], 'confirm' => ['required', 'same:password']];
    }

    /** @return array<string, string> */
    private function messages(): array
    {
        return [
            'password' => 'Use at least 8 characters.',
            'password.max' => 'Please use a shorter password.',
            'confirm' => "The two passwords don't match.",
        ];
    }

    /** Counts an attempt, or stops after too many in 15 minutes. */
    private function limit(string $key, int $attempts, string $field, string $message): void
    {
        if (RateLimiter::tooManyAttempts($key, $attempts)) {
            throw ValidationException::withMessages([$field => $message]);
        }
        RateLimiter::hit($key, 15 * 60);
    }
}
