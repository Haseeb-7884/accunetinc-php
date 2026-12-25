<?php

namespace App\Actions;

use App\Models\User;
use App\Models\Vendor;
use App\Notifications\VendorInvited;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

/** Approves a vendor and gives its contact person a login. */
class ApproveVendor
{
    /**
     * Nothing is saved when the invite email can't be sent.
     *
     * @return string what happened, for the admin
     */
    public function __invoke(Vendor $vendor, float $commission): string
    {
        return DB::transaction(function () use ($vendor, $commission) {
            $vendor->forceFill(['status' => 'approved', 'commission_rate' => $commission]);
            if ($vendor->user_id) {
                $vendor->save();

                return 'Vendor approved.';
            }

            $user = User::firstWhere('email', $vendor->email);
            $vendor->user_id = ($user ?? $this->newUser($vendor))->id;
            $vendor->save();
            if ($user) {
                return 'Approved and linked to the existing account.';
            }

            $vendor->user->notify(new VendorInvited(Password::broker('invites')->createToken($vendor->user)));

            return "Approved. Invite email sent to {$vendor->email}.";
        });
    }

    /** The random password can't be used; the vendor chooses their own from the invite. */
    private function newUser(Vendor $vendor): User
    {
        return User::create(['name' => $vendor->contact_name, 'email' => $vendor->email, 'password' => Str::random(40)]);
    }
}
