<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

use function Laravel\Prompts\password;

/** For when an invite email can't be used, for example with the demo vendor. */
#[Signature('vendor:login {email : the email of the vendor}')]
#[Description('Set the password of a vendor, without an invite email')]
class VendorLogin extends Command
{
    public function handle(): int
    {
        $vendor = Vendor::firstWhere('email', Str::lower($this->argument('email')));
        if (! $vendor) {
            $this->error('There is no vendor with this email.');

            return self::FAILURE;
        }
        $user = $vendor->user ?? User::firstOrNew(['email' => $vendor->email], ['name' => $vendor->contact_name]);
        if ($user->isAdmin()) {
            $this->error('This email belongs to an admin login.');

            return self::FAILURE;
        }

        $password = password('Password (at least 8 characters)', required: true, validate: fn (string $v) => strlen($v) >= 8 ? null : 'Use at least 8 characters.');
        $user->forceFill(['password' => $password, 'email_verified_at' => now()])->save();
        $vendor->forceFill(['user_id' => $user->id])->save();
        $this->info("Sign in at /login with {$user->email}.");

        return self::SUCCESS;
    }
}
