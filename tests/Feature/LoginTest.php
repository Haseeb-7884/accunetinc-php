<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_be_made_without_a_terminal(): void
    {
        $this->artisan('admin:create', ['email' => 'Boss@Example.com'])->assertSuccessful();
        $this->assertTrue(User::firstWhere('email', 'boss@example.com')->isAdmin());
    }

    private function user(string $role): User
    {
        return tap(User::factory()->create(['password' => 'correct-horse']), fn (User $u) => $u->forceFill(['role' => $role])->save());
    }

    public function test_people_go_to_their_own_dashboard(): void
    {
        $this->get('/login')->assertOk()->assertSee('Sign in');
        foreach (['admin' => '/admin', 'vendor' => '/vendor'] as $role => $home) {
            $user = $this->user($role);
            $this->post('/login', ['email' => strtoupper($user->email), 'password' => 'correct-horse'])->assertRedirect($home);
            $this->assertAuthenticatedAs($user);
            $this->get('/login')->assertRedirect($home);
            $this->post('/logout')->assertRedirect('/login');
            $this->assertGuest();
        }
    }

    public function test_wrong_passwords_are_refused_and_limited(): void
    {
        $user = $this->user('admin');
        for ($i = 0; $i < 10; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors(['email' => "That email and password don't match. Please try again."]);
        }
        $this->post('/login', ['email' => $user->email, 'password' => 'correct-horse'])->assertSessionHasErrors(['email' => 'Too many sign-in attempts. Please wait 15 minutes and try again.']);
        $this->assertGuest();
    }

    public function test_the_next_page_stays_on_this_website(): void
    {
        $user = $this->user('admin');
        $login = ['email' => $user->email, 'password' => 'correct-horse'];

        $this->get('/admin/inbox?type=ticket')->assertRedirect('/login?next=%2Fadmin%2Finbox');
        $this->post('/login', [...$login, 'next' => '/admin/inbox'])->assertRedirect('/admin/inbox');
        foreach (['https://evil.example', '//evil.example', '/admin.evil.example', '/admin/..//evil.example'] as $next) {
            $this->post('/logout');
            $this->post('/login', [...$login, 'next' => $next])->assertRedirect('/admin');
        }
    }

    public function test_a_forgotten_password_can_be_reset_once(): void
    {
        Notification::fake();
        $user = $this->user('vendor');

        $answer = 'If that email has an account, a reset link is on its way.';
        $this->post('/login/reset', ['email' => 'nobody@example.com'])->assertSessionHas('link_sent', $answer);
        $this->post('/login/reset', ['email' => $user->email])->assertSessionHas('link_sent', $answer);

        $link = null;
        Notification::assertSentTo($user, function (ResetPassword $mail) use ($user, &$link) {
            $link = $mail->toMail($user)->actionUrl;

            return true;
        });
        $this->get($link)->assertOk()->assertSee('Set your password');

        $form = ['email' => $user->email, 'token' => basename(parse_url($link, PHP_URL_PATH))];
        $this->post('/account/password', [...$form, 'password' => 'short', 'confirm' => 'short'])->assertSessionHasErrors('password');
        $this->post('/account/password', [...$form, 'password' => 'new-password', 'confirm' => 'other-password'])->assertSessionHasErrors('confirm');
        $this->post('/account/invite', [...$form, 'password' => 'new-password', 'confirm' => 'new-password'])->assertRedirect('/login');
        $this->post('/account/password', [...$form, 'password' => 'new-password', 'confirm' => 'new-password'])->assertRedirect('/vendor');
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));

        $this->post('/logout');
        $this->get($link)->assertRedirect('/login')->assertSessionHasErrors('email');
    }

    public function test_invite_links_work_for_a_week(): void
    {
        $user = $this->user('vendor');
        $token = Password::broker('invites')->createToken($user);
        $link = "/account/invite/{$token}?email={$user->email}";

        $this->travel(6)->days();
        $this->get($link)->assertOk();
        $this->travel(2)->days();
        $this->get($link)->assertRedirect('/login');
    }

    public function test_changing_the_password_needs_the_current_one(): void
    {
        $user = $this->user('admin');
        $new = ['password' => 'new-password', 'confirm' => 'new-password'];

        $this->actingAs($user)->putJson('/account/password', ['current' => 'wrong', ...$new])->assertJsonValidationErrors('current');
        $this->putJson('/account/password', ['current' => 'correct-horse', 'password' => 'correct-horse', 'confirm' => 'correct-horse'])->assertJsonValidationErrors('password');
        $this->putJson('/account/password', ['current' => 'correct-horse', ...$new])->assertOk();
        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
        $this->get('/admin')->assertOk();
    }

    public function test_the_commands_create_logins(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Admin email', 'Boss@Example.com')
            ->expectsQuestion('Admin password (at least 8 characters)', 'long-enough')
            ->assertSuccessful();
        $this->assertTrue(User::firstWhere('email', 'boss@example.com')->isAdmin());

        $vendor = new Vendor(['company' => 'Acme', 'contact_name' => 'Jo', 'email' => 'jo@acme.example']);
        $vendor->save();
        $this->artisan('vendor:login jo@acme.example')->expectsQuestion('Password (at least 8 characters)', 'long-enough')->assertSuccessful();
        $this->assertSame('jo@acme.example', $vendor->fresh()->user->email);
        $this->assertFalse($vendor->fresh()->user->isAdmin());
    }
}
