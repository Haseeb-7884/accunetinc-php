<?php

namespace Tests\Feature;

use App\Enums\RequestStatus;
use App\Models\Submission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackTest extends TestCase
{
    use RefreshDatabase;

    private function booking(): Submission
    {
        return Submission::receive('BKG', [
            'type' => 'booking', 'name' => 'Jane Mary Smith', 'email' => 'jane@example.com', 'phone' => '+1 510 555 0142',
            'subject' => 'Quick Fix Session', 'plan_id' => 'single', 'amount' => 49, 'message' => 'Private text',
        ]);
    }

    public function test_a_request_is_found_by_its_reference(): void
    {
        $booking = $this->booking();
        $booking->admin_notes = 'Internal remark';
        $booking->status = RequestStatus::Waiting;
        $booking->addToTimeline('team', 'Please send a photo <b>of the screen</b>.');
        $booking->save();

        $this->get('/track?ref=%20'.strtolower($booking->ref))->assertOk()
            ->assertSee('Waiting on you')->assertSee('Please send a photo <b>of the screen</b>.')
            ->assertSee('Jane S.')->assertSee('ja•••@example.com')->assertSee('••• 0142')->assertSee('$49.00')
            ->assertDontSee('jane@example.com')->assertDontSee('555 0142')
            ->assertDontSee('Internal remark')->assertDontSee('Private text');
        $this->getJson("/track/lookup?ref={$booking->ref}")->assertOk()->assertJsonPath('ref', $booking->ref);
    }

    public function test_every_status_can_be_shown(): void
    {
        $booking = $this->booking();
        foreach (RequestStatus::cases() as $status) {
            $booking->update(['status' => $status]);
            $this->getJson("/track/lookup?ref={$booking->ref}")->assertOk()
                ->assertJsonPath('html', fn (string $html) => str_contains($html, e($status->customerText())));
        }
    }

    public function test_unknown_references_are_refused_and_lookups_limited(): void
    {
        $this->get('/track')->assertOk()->assertSee('Lost it?');
        $this->get('/track?ref=BKG-261225-ZZZZZ')->assertOk()->assertSee("We couldn't find that booking number.");
        $this->get('/track?ref[]=x')->assertOk();
        for ($i = 0; $i < 14; $i++) {
            $this->getJson('/track/lookup?ref=nonsense')->assertUnprocessable();
        }
        $this->getJson("/track/lookup?ref={$this->booking()->ref}")->assertUnprocessable()
            ->assertJsonPath('message', 'Too many lookups in a short time. Please wait a few minutes.');
    }

    public function test_the_customer_chooses_how_to_pay(): void
    {
        $ref = $this->booking()->ref;

        $this->postJson('/track/pay-choice', ['ref' => $ref, 'choice' => 'later'])->assertOk();
        $this->postJson('/track/pay-choice', ['ref' => $ref, 'choice' => 'later'])->assertOk();
        $this->post('/track/pay-choice', ['ref' => $ref, 'choice' => 'now'])->assertRedirect("/track?ref={$ref}");

        $booking = Submission::sole();
        $this->assertSame('now', $booking->meta['pay_choice']);
        $this->assertSame('unpaid', $booking->payment_status);
        $this->assertSame([null, 'Chose to pay later (standard booking).', 'Chose to pay now (priority booking).'], array_map(fn ($e) => $e['note'] ?? null, $booking->meta['timeline']));
        $this->postJson('/track/pay-choice', ['ref' => $ref, 'choice' => 'free'])->assertUnprocessable();
    }

    public function test_there_is_nothing_to_pay_on_paid_or_cancelled_bookings_and_tickets(): void
    {
        $booking = $this->booking();
        foreach ([['payment_status' => 'paid'], ['payment_status' => 'unpaid', 'status' => 'cancelled'], ['status' => 'new', 'type' => 'ticket']] as $change) {
            $booking->update($change);
            $this->postJson('/track/pay-choice', ['ref' => $booking->ref, 'choice' => 'now'])->assertUnprocessable();
            $this->get("/track?ref={$booking->ref}")->assertOk()->assertDontSee('How would you like to pay?');
        }
    }
}
