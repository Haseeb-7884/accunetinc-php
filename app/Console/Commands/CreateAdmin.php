<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/** Asks for the password, so nothing secret is stored in the code or in the terminal's history. */
#[Signature('admin:create {email? : skips the questions; choose the password with "Forgot password" on the login page}')]
#[Description('Create an admin login, or give an existing login a new password and admin rights')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        if ($email = $this->argument('email')) {
            return $this->save($email, Str::random(40));
        }

        $email = text('Admin email', required: true, validate: fn (string $v) => filter_var(trim($v), FILTER_VALIDATE_EMAIL) ? null : 'Enter a valid email.');
        $password = password('Admin password (at least 8 characters)', required: true, validate: fn (string $v) => strlen($v) >= 8 ? null : 'Use at least 8 characters.');

        return $this->save($email, $password);
    }

    private function save(string $email, string $password): int
    {
        $user = User::firstOrNew(['email' => strtolower(trim($email))]);
        $user->name ??= 'Admin';
        $user->forceFill(['password' => $password, 'role' => 'admin', 'email_verified_at' => now()])->save();

        $this->info(($user->wasRecentlyCreated ? 'Admin created. ' : 'Login updated. ')."Sign in at /login with {$user->email}.");

        return self::SUCCESS;
    }
}
