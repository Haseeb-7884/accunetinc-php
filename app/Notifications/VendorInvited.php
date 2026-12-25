<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Sent to a vendor who was approved, with a link to choose a password. */
class VendorInvited extends Notification
{
    public function __construct(private readonly string $token) {}

    /** @return array<int, string> */
    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(User $user): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to the Accunet partner program')
            ->greeting("Hi {$user->name},")
            ->line('Your vendor application was approved. Set a password to open your dashboard, add products and get your own affiliate links.')
            ->action('Set your password', route('password.edit', ['kind' => 'invite', 'token' => $this->token, 'email' => $user->email]))
            ->line('This link works for 7 days. After that, use "Forgot password" on the sign-in page.')
            ->salutation('The Accunet team');
    }
}
