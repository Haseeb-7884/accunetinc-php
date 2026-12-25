<?php

namespace Tests\Feature;

use App\Models\Submission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class HelpDeskAndBookingTest extends TestCase
{
    use RefreshDatabase;

    private const TICKET = [
        'name' => 'Jane Smith', 'email' => 'jane@example.com', 'category' => 'Website', 'priority' => 'High',
        'subject' => 'Site is down', 'description' => 'The home page shows an error.', 'system_info' => 'Browser: Chrome 140',
    ];

    private const BOOKING = [
        'plan' => 'care', 'preferred_date' => '2026-12-28', 'preferred_hour' => '14',
        'name' => 'Jane Smith', 'email' => 'jane@example.com', 'issue' => 'My laptop is slow.',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        // Friday, 10:30 AM in California.
        Carbon::setTestNow(Carbon::parse('2026-12-25 10:30', 'America/Los_Angeles')->utc());
    }

    public function test_a_ticket_is_saved(): void
    {
        $this->get('/help-desk?system=1')->assertOk()->assertSee('Open a support ticket');
        $ref = $this->postJson('/help-desk', self::TICKET)->assertOk()->json('ref');

        $ticket = Submission::sole();
        $this->assertStringStartsWith('ACC-', $ref);
        $this->assertSame([$ref, 'ticket', 'High', 'Browser: Chrome 140'], [$ticket->ref, $ticket->type, $ticket->priority, $ticket->meta['system']]);
    }

    public function test_a_ticket_needs_its_required_fields(): void
    {
        $this->postJson('/help-desk', ['email' => 'nope', 'description' => 'short', 'category' => 'x', 'priority' => 'x'])
            ->assertUnprocessable()
            ->assertJsonPath('errors.name.0', 'Please enter your name.')
            ->assertJsonPath('errors.email.0', 'Please enter a valid email address.')
            ->assertJsonPath('errors.subject.0', 'Please add a short summary.')
            ->assertJsonPath('errors.description.0', 'Please describe the problem in a few words.')
            ->assertJsonPath('errors.priority.0', 'Please choose a priority.');
        $this->postJson('/help-desk', [...self::TICKET, 'website_hp' => 'spam'])->assertOk();
        $this->assertDatabaseEmpty('submissions');
    }

    public function test_the_ticket_form_works_without_javascript(): void
    {
        $this->followingRedirects()->post('/help-desk', self::TICKET)->assertOk()->assertSee(Submission::sole()->ref);
        $this->post('/help-desk', [])->assertRedirect('/help-desk#ticket')->assertSessionHasErrors(['name', 'email']);
    }

    public function test_only_upcoming_weekdays_are_offered(): void
    {
        $this->get('/book?plan=care')->assertOk()
            ->assertSee('value="2026-12-25"', false)->assertSee('Today')
            ->assertDontSee('value="2026-12-26"', false)
            ->assertSee('value="2026-12-28"', false)
            ->assertSee('value="2027-01-07"', false)->assertDontSee('value="2027-01-08"', false);

        // After the last time of the day, today is no longer offered.
        Carbon::setTestNow(Carbon::parse('2026-12-25 16:05', 'America/Los_Angeles')->utc());
        $this->get('/book')->assertDontSee('value="2026-12-25"', false)->assertSee('value="2027-01-08"', false);
    }

    public function test_a_booking_is_saved_with_our_price(): void
    {
        $this->postJson('/book', [...self::BOOKING, 'amount' => 1])->assertOk()
            ->assertJsonPath('html', fn (string $html) => str_contains($html, 'Monday, December 28, 2026 at 2:00 PM Pacific Time'));

        $booking = Submission::sole();
        $this->assertStringStartsWith('BKG-', $booking->ref);
        $this->assertSame(['booking', 'care', '99.00', 'unpaid'], [$booking->type, $booking->plan_id, $booking->amount, $booking->payment_status]);
        $this->assertSame('Monday, December 28, 2026 at 2:00 PM Pacific Time', $booking->meta['preferred_time']);
    }

    public function test_times_that_cannot_be_booked_are_refused(): void
    {
        $gone = 'That time can no longer be booked. Please pick another.';
        foreach ([
            ['2026-12-25', '11', $gone],  // today, too soon
            ['2026-12-26', '14', $gone],  // Saturday
            ['2026-12-28', '20', $gone],  // outside office hours
            ['2027-03-01', '14', $gone],  // too far ahead
            [['x'], '14', $gone],
            ['2026-12-28', null, 'Please pick a date and time.'],
        ] as [$date, $hour, $message]) {
            $this->postJson('/book', [...self::BOOKING, 'preferred_date' => $date, 'preferred_hour' => $hour])
                ->assertUnprocessable()->assertJsonPath('errors.preferred_time.0', $message);
        }
        $this->postJson('/book', [...self::BOOKING, 'plan' => 'free'])->assertUnprocessable()->assertJsonPath('errors.plan.0', 'Please choose a plan.');
        $this->assertDatabaseEmpty('submissions');

        $this->postJson('/book', [...self::BOOKING, 'preferred_date' => '2026-12-25', 'preferred_hour' => '12'])->assertOk();
    }

    public function test_the_booking_form_works_without_javascript(): void
    {
        $this->followingRedirects()->post('/book', self::BOOKING)->assertOk()
            ->assertSee(Submission::sole()->ref)->assertSee('How would you like to pay?')->assertDontSee('Confirm booking');
        $this->post('/book', [...self::BOOKING, 'name' => ''])->assertRedirect('/book#booking')->assertSessionHasErrors('name');
    }
}
