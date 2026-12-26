<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** The website no longer shows an email address: customers use the contact form. */
return new class extends Migration
{
    private const EMAIL = 'info@accunetinc.net';

    /** Answers that named the email, each with its new text. Answers changed in the admin area stay as they are. */
    private const ANSWERS = [
        'Send us a message from the contact form or email us with a short description of what you need. We reply with questions or a quote, usually within one business day.' => 'Send us a message from the contact form with a short description of what you need. We reply with questions or a quote, usually within one business day.',
        'Email {email}, use the contact form on our home page, or open a ticket on the Help Desk.' => 'Use the contact form on our home page, or open a ticket on the Help Desk.',
    ];

    public function up(): void
    {
        DB::table('settings')->where('key', 'email')->delete();
        foreach (self::ANSWERS as $old => $new) {
            DB::table('faqs')->where('answer', $old)->update(['answer' => $new]);
        }
    }

    public function down(): void
    {
        DB::table('settings')->insertOrIgnore(['key' => 'email', 'value' => json_encode(self::EMAIL)]);
        foreach (self::ANSWERS as $old => $new) {
            DB::table('faqs')->where('answer', $new)->update(['answer' => $old]);
        }
    }
};
