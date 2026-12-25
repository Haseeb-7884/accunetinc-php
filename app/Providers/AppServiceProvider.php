<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        ResetPassword::createUrlUsing(fn (User $user, string $token) => route('password.edit', [
            'kind' => 'password', 'token' => $token, 'email' => $user->email,
        ]));
    }
}
