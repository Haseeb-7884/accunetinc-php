<?php

namespace Tests\Feature;

use App\Models\Submission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private array $message = [
        'name' => 'Jane Smith',
        'email' => 'jane@example.com',
        'service' => 'Cloud Computing',
        'message' => 'We need help moving to the cloud.',
    ];

    public function test_a_message_is_saved_with_a_reference(): void
    {
        $ref = $this->postJson('/contact', $this->message)->assertOk()->json('ref');

        $this->assertMatchesRegularExpression('/^MSG-\d{6}-[A-Z0-9]{5}$/', $ref);
        $saved = Submission::sole();
        $this->assertSame($ref, $saved->ref);
        $this->assertSame('contact', $saved->type);
        $this->assertSame('Website enquiry: Cloud Computing', $saved->subject);
        $this->assertSame('new', $saved->meta['timeline'][0]['status']);
    }

    public function test_it_works_without_javascript(): void
    {
        $this->post('/contact', $this->message)->assertRedirect('/#contact');
        $this->get('/')->assertSee(Submission::sole()->ref);
    }

    public function test_missing_details_are_explained(): void
    {
        $this->postJson('/contact', ['email' => 'not-an-email'])->assertUnprocessable()->assertJsonValidationErrors([
            'name' => 'Please enter your name.',
            'email' => 'Please enter a valid email address.',
            'message' => 'Please tell us a little about your project.',
        ]);
        $this->assertDatabaseEmpty('submissions');
    }

    public function test_spam_bots_are_ignored(): void
    {
        $this->postJson('/contact', [...$this->message, 'website_hp' => 'http://spam.test'])->assertOk();
        $this->assertDatabaseEmpty('submissions');
    }

    public function test_too_many_messages_are_stopped(): void
    {
        foreach (range(1, 6) as $i) {
            $this->postJson('/contact', $this->message)->assertOk();
        }
        $this->postJson('/contact', $this->message)->assertTooManyRequests();
        $this->assertDatabaseCount('submissions', 6);
    }
}
