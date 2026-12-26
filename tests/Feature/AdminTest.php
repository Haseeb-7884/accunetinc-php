<?php

namespace Tests\Feature;

use App\Enums\RequestStatus;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Service;
use App\Models\Submission;
use App\Models\User;
use App\Models\Vendor;
use App\Notifications\VendorInvited;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private Vendor $dell;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoSeeder::class);
        $this->dell = Vendor::firstWhere('email', 'dell-demo@example.com');
        $this->actingAs(tap(User::factory()->create(), fn (User $u) => $u->forceFill(['role' => 'admin'])->save()));
    }

    private function giveLogin(): User
    {
        $login = User::factory()->create(['email' => $this->dell->email]);
        $this->dell->forceFill(['user_id' => $login->id])->save();

        return $login;
    }

    private function booking(): Submission
    {
        return Submission::receive('BKG', ['type' => 'booking', 'name' => 'Ann', 'email' => 'ann@example.com', 'subject' => 'Single session', 'amount' => 69]);
    }

    public function test_every_page_opens_for_admins_only(): void
    {
        Http::fake();
        $booking = $this->booking();
        $service = Service::first();
        $pages = ['/admin', '/admin/inbox', "/admin/inbox?open={$booking->id}", '/admin/inbox?type[]=x&q[]=y&status=nope&open=nope', '/admin/vendors', '/admin/vendors?new=1',
            '/admin/products', '/admin/products?new=1', '/admin/services', '/admin/services?new=1', "/admin/services?edit={$service->id}", '/admin/commissions', '/admin/sales', '/admin/system'];
        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }

        $this->actingAs(User::factory()->create());
        foreach ($pages as $page) {
            $this->get($page)->assertRedirect('/vendor');
        }
        $this->patchJson("/admin/inbox/{$booking->id}", ['status' => 'closed'])->assertForbidden();
        $this->postJson("/admin/vendors/{$this->dell->id}/status", ['status' => 'suspended'])->assertForbidden();

        auth()->logout();
        $this->get('/admin')->assertRedirect('/login?next=%2Fadmin');
        $this->patchJson("/admin/inbox/{$booking->id}", ['status' => 'closed'])->assertUnauthorized();
    }

    public function test_inbox_updates_reach_the_customers_history(): void
    {
        $booking = $this->booking();
        $url = "/admin/inbox/{$booking->id}";

        $this->patchJson($url, ['status' => 'in_progress', 'note' => 'See you at 2 PM.'])->assertOk();
        $this->patchJson($url, ['payment_status' => 'paid'])->assertOk();
        $this->patchJson($url, ['admin_notes' => 'VIP'])->assertOk();
        $this->patchJson($url, ['status' => 'nonsense'])->assertUnprocessable();

        $booking->refresh();
        $this->assertSame(RequestStatus::InProgress, $booking->status);
        $this->assertSame('paid', $booking->payment_status);
        $this->assertSame('VIP', $booking->admin_notes);
        $this->assertSame([null, 'See you at 2 PM.', 'Payment received. Thank you!'], array_map(fn ($e) => $e['note'] ?? null, $booking->meta['timeline']));

        $this->get('/admin/inbox?q=ann@example')->assertSee($booking->ref);
        $this->get('/admin/inbox?q=somebody-else')->assertDontSee($booking->ref);
        $this->deleteJson($url)->assertOk();
        $this->assertModelMissing($booking);
    }

    public function test_approving_a_vendor_sends_an_invite(): void
    {
        Notification::fake();
        $vendor = Vendor::firstWhere('status', 'pending');
        $this->postJson("/admin/vendors/{$vendor->id}/approve", ['commission_rate' => 95])->assertJsonValidationErrors('commission_rate');
        $this->postJson("/admin/vendors/{$vendor->id}/approve", ['commission_rate' => 12.5])->assertOk();

        $vendor->refresh();
        $this->assertSame('approved', $vendor->status);
        $this->assertEquals(12.5, $vendor->commission_rate);
        $this->assertFalse($vendor->user->isAdmin());
        Notification::assertSentTo($vendor->user, function (VendorInvited $mail) use ($vendor) {
            auth()->logout();
            $this->get($mail->toMail($vendor->user)->actionUrl)->assertOk()->assertSee('Set your password');

            return true;
        });
    }

    public function test_adding_a_vendor(): void
    {
        Notification::fake();
        $vendor = ['company' => 'Acme', 'contact_name' => 'Jo', 'email' => 'Jo@Acme.example', 'commission_rate' => 8];
        $this->postJson('/admin/vendors', [])->assertJsonValidationErrors(['company', 'contact_name', 'email', 'commission_rate']);
        $this->postJson('/admin/vendors', $vendor)->assertOk();
        $this->assertDatabaseHas('vendors', ['email' => 'jo@acme.example', 'status' => 'pending']);
        $this->postJson('/admin/vendors', $vendor)->assertJsonValidationErrors(['email' => 'already used']);
        $this->postJson('/admin/vendors', [...$vendor, 'email' => 'new@acme.example', 'approve' => 1])->assertOk();
        $this->assertDatabaseHas('vendors', ['email' => 'new@acme.example', 'status' => 'approved']);
    }

    public function test_suspending_a_vendor_hides_its_products(): void
    {
        $this->get('/deals')->assertSee('14-inch Business Laptop');
        $this->postJson("/admin/vendors/{$this->dell->id}/status", ['status' => 'suspended'])->assertOk();
        $this->get('/deals')->assertDontSee('14-inch Business Laptop');

        $headset = Product::firstWhere('code', 'demodell06');
        $this->patchJson("/admin/products/{$headset->id}", ['status' => 'active'])->assertJsonValidationErrors(['form' => 'Approve this vendor first']);
    }

    public function test_adding_and_reviewing_products(): void
    {
        $headset = Product::firstWhere('code', 'demodell06');
        $this->patchJson("/admin/products/{$headset->id}", ['status' => 'active'])->assertOk();
        $this->patchJson("/admin/products/{$headset->id}", ['featured' => 1])->assertOk();
        $this->get('/deals')->assertSee('Noise-cancelling Headset');

        $product = [
            'title' => 'Remote session', 'destination_url' => '/book', 'currency' => 'USD', 'price' => '69', 'status' => 'active', 'commission_rate' => 5,
            'pictures' => [['url' => 'https://res.cloudinary.com/demo/image/upload/v1/a.jpg', 'id' => 'a'], ['url' => '', 'id' => ''], ['url' => '', 'id' => '']],
            'options' => [['name' => 'Color', 'type' => 'color', 'values' => ['#112233']], ['name' => 'Empty', 'type' => 'text']],
        ];
        $this->postJson('/admin/products', [...$product, 'pictures' => []])->assertJsonValidationErrors(['pictures.0' => 'Upload a main image.']);
        $this->postJson('/admin/products', [...$product, 'pictures' => [['url' => 'https://evil.example/a.jpg']]])->assertJsonValidationErrors('pictures.0.url');
        $this->postJson('/admin/products', [...$product, 'options' => [['name' => 'Color', 'type' => 'color', 'values' => ['red;background:url(x)']]]])->assertUnprocessable();
        $this->postJson('/admin/products', [...$product, 'destination_url' => 'javascript:alert(1)'])->assertJsonValidationErrors('destination_url');
        $this->postJson('/admin/products', $product)->assertOk();

        $saved = Product::firstWhere('title', 'Remote session');
        $this->assertSame(url('/book'), $saved->destination_url);
        $this->assertNull($saved->commission_rate); // only vendors pay commission
        $this->assertCount(1, $saved->options);
        $this->get('/deals')->assertSee('Remote session');
    }

    public function test_editing_and_deleting_products(): void
    {
        $laptop = Product::firstWhere('title', '14-inch Business Laptop (Demo)');
        $sale = $laptop->vendor->sales()->create(['product_id' => $laptop->id, 'order_ref' => 'KEEP', 'amount' => 10, 'commission_rate' => 10, 'commission' => 1]);
        $this->get("/admin/products?edit={$laptop->id}")->assertOk()->assertSee('Save changes')->assertSee($laptop->destination_url);

        $changes = [
            'title' => 'Better laptop', 'destination_url' => 'https://shop.example/laptop', 'currency' => 'USD', 'price' => '900', 'commission_rate' => 7,
            'pictures' => [['url' => 'https://res.cloudinary.com/demo/image/upload/v1/a.jpg', 'id' => 'a']],
        ];
        $this->putJson("/admin/products/{$laptop->id}", [...$changes, 'title' => ''])->assertJsonValidationErrors('title');
        $this->putJson("/admin/products/{$laptop->id}", [...$changes, 'status' => 'draft', 'vendor_id' => null])->assertOk();
        $laptop->refresh();
        $this->assertSame(['Better laptop', 'active', $this->dell->id], [$laptop->title, $laptop->status, $laptop->vendor_id]);
        $this->assertEquals(7, $laptop->commission_rate);

        $this->deleteJson("/admin/products/{$laptop->id}")->assertOk();
        $this->assertModelMissing($laptop);
        $this->assertNull($sale->fresh()->product_id);
    }

    public function test_editing_a_vendor_also_changes_the_login(): void
    {
        $this->giveLogin();
        $details = ['company' => 'Dell Inc', 'contact_name' => 'Sam', 'email' => 'Sam@Dell.example', 'commission_rate' => 9];
        $this->get("/admin/vendors?edit={$this->dell->id}")->assertOk()->assertSee('Save changes');
        $this->putJson("/admin/vendors/{$this->dell->id}", [...$details, 'email' => auth()->user()->email])->assertJsonValidationErrors(['email' => 'already used']);
        $this->putJson("/admin/vendors/{$this->dell->id}", [...$details, 'email' => $this->dell->email])->assertOk();
        $this->putJson("/admin/vendors/{$this->dell->id}", $details)->assertOk();
        $this->dell->refresh();
        $this->assertSame(['Dell Inc', 'approved', 'sam@dell.example'], [$this->dell->company, $this->dell->status, $this->dell->email]);
        $this->assertSame('sam@dell.example', $this->dell->user->email);
    }

    public function test_deleting_a_vendor(): void
    {
        $login = $this->giveLogin();
        $this->deleteJson("/admin/vendors/{$this->dell->id}")->assertJsonValidationErrors(['form' => 'Suspend the vendor instead']);
        $this->assertModelExists($this->dell);

        $this->dell->sales()->delete();
        $this->deleteJson("/admin/vendors/{$this->dell->id}")->assertOk();
        $this->assertModelMissing($this->dell);
        $this->assertModelMissing($login);
        $this->assertDatabaseMissing('products', ['vendor_id' => $this->dell->id]);

        // An admin's own account stays when the vendor linked to it is deleted.
        $mine = tap((new Vendor(['company' => 'Mine', 'contact_name' => 'Me', 'email' => 'me@example.com']))->forceFill(['user_id' => auth()->id()]))->save();
        $this->deleteJson("/admin/vendors/{$mine->id}")->assertOk();
        $this->assertModelExists(auth()->user());
    }

    public function test_services_appear_on_the_website(): void
    {
        $service = ['title' => 'Backup Service', 'summary' => 'Daily copies of your important files.', 'points' => "Daily\n\nEncrypted", 'icon' => 'shield', 'sort' => 5, 'active' => 1];
        $this->postJson('/admin/services', [...$service, 'title' => 'x', 'cta_url' => 'book'])->assertJsonValidationErrors(['title', 'cta_url']);
        $this->postJson('/admin/services', $service)->assertOk();
        $saved = Service::firstWhere('slug', 'backup-service');
        $this->assertSame(['Daily', 'Encrypted'], $saved->points);
        $this->get('/')->assertSee('Backup Service');
        $this->get('/services/backup-service')->assertOk();

        $this->putJson("/admin/services/{$saved->id}", [...$service, 'title' => 'Backups'])->assertOk();
        $this->assertSame('backup-service', $saved->fresh()->slug);
    }

    public function test_hidden_services_leave_the_website(): void
    {
        $service = Service::firstWhere('slug', 'cloud-computing');
        $this->postJson("/admin/services/{$service->id}/toggle")->assertOk();
        $this->get('/services/cloud-computing')->assertNotFound();
    }

    public function test_commission_rates_and_payments(): void
    {
        $product = $this->dell->products()->first();
        $this->patchJson("/admin/commissions/vendors/{$this->dell->id}", ['commission_rate' => ''])->assertUnprocessable();
        $this->patchJson("/admin/commissions/vendors/{$this->dell->id}", ['commission_rate' => 20])->assertOk();
        $this->patchJson("/admin/commissions/products/{$product->id}", ['commission_rate' => 7])->assertOk();
        $this->assertEquals(7, $product->fresh()->commission_rate);
        $this->patchJson("/admin/commissions/products/{$product->id}", ['commission_rate' => ''])->assertOk();
        $this->assertNull($product->fresh()->commission_rate);

        $this->postJson("/admin/commissions/vendors/{$this->dell->id}/settle", ['from' => 'pending'])->assertJson(['title' => '3 sales marked approved']);
        $this->postJson("/admin/commissions/vendors/{$this->dell->id}/settle", ['from' => 'approved'])->assertJson(['title' => '5 sales marked paid']);
        $sale = Sale::firstWhere('status', 'rejected');
        $this->patchJson("/admin/sales/{$sale->id}", ['status' => 'pending'])->assertOk();
        $this->assertSame('pending', $sale->fresh()->status);
    }

    public function test_missing_email_settings_are_a_problem_on_the_live_site_only(): void
    {
        Http::fake(['*' => Http::response([])]);
        config(['mail.default' => 'log', 'services.cloudinary' => ['cloud' => 'demo', 'key' => 'key', 'secret' => 'secret', 'folder' => 'shop']]);

        $this->app['env'] = 'local';
        $this->get('/admin/system')->assertSee('All systems working normally.');
        $this->app['env'] = 'production';
        $this->get('/admin/system')->assertSee('Something needs attention.');
    }

    public function test_deleting_pictures_takes_them_out_of_products(): void
    {
        config(['services.cloudinary' => ['cloud' => 'demo', 'key' => 'key', 'secret' => 'secret', 'folder' => 'shop']]);
        Http::fake(['api.cloudinary.com/v1_1/demo/usage' => Http::response(['plan' => 'Free', 'credits' => ['usage' => 1, 'limit' => 25, 'used_percent' => 4]]), '*' => Http::response(['resources' => [
            ['public_id' => 'elsewhere/logo', 'secure_url' => 'https://res.cloudinary.com/demo/image/upload/logo.jpg', 'bytes' => 1000, 'format' => 'jpg', 'created_at' => '2026-12-02T10:00:00Z'],
            ['public_id' => 'shop/a', 'secure_url' => 'https://res.cloudinary.com/demo/image/upload/a.jpg', 'bytes' => 1000, 'format' => 'jpg', 'created_at' => '2026-12-01T10:00:00Z'],
        ]])]);
        $product = $this->dell->products()->first();
        $product->update(['image_url' => 'https://res.cloudinary.com/x.jpg', 'image_public_id' => 'shop/a', 'gallery' => [['url' => 'https://res.cloudinary.com/y.jpg', 'id' => 'shop/b'], ['url' => 'https://res.cloudinary.com/z.jpg', 'id' => 'shop/c']]]);

        $this->get('/admin/system')->assertOk()->assertSee('Free')->assertSee('In use')->assertSee('All (2)')->assertSee('Other folders (1)')->assertDontSee('secret"', false);
        $this->deleteJson('/admin/system/images', ['ids' => ['shop/a', 'elsewhere/logo']])->assertJsonValidationErrors(['form' => 'Only pictures of this website']);
        $this->deleteJson('/admin/system/images', ['ids' => ['shop/a', 'shop/b']])->assertOk()->assertJson(['text' => '2 images deleted, removed from 1 product.']);
        Http::assertSent(fn ($request) => $request->method() === 'DELETE' && str_contains(urldecode($request->url()), 'public_ids[]=shop/a&public_ids[]=shop/b'));
        $product->refresh();
        $this->assertNull($product->image_url);
        $this->assertSame(['shop/c'], array_column($product->gallery, 'id'));
    }
}
