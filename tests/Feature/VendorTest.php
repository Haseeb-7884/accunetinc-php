<?php

namespace Tests\Feature;

use App\Models\Click;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorTest extends TestCase
{
    use RefreshDatabase;

    private Vendor $dell;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoSeeder::class);
        $this->dell = Vendor::firstWhere('email', 'dell-demo@example.com');
        $this->dell->forceFill(['user_id' => User::factory()->create()->id])->save();
        $this->actingAs($this->dell->user);
    }

    /** @return array<string, mixed> */
    private function product(): array
    {
        return [
            'title' => 'Webcam', 'destination_url' => 'https://shop.example/webcam', 'currency' => 'USD', 'price' => '49.50',
            'pictures' => [['url' => 'https://res.cloudinary.com/demo/image/upload/v1/a.jpg', 'id' => 'a']],
        ];
    }

    public function test_every_page_opens_for_approved_vendors(): void
    {
        $product = $this->dell->products()->first();
        foreach (['/vendor', '/vendor/products', '/vendor/products?new=1', "/vendor/products?edit={$product->id}", '/vendor/sales', '/vendor/profile'] as $page) {
            $this->get($page)->assertOk()->assertDontSee('under review');
        }

        $this->dell->forceFill(['status' => 'pending'])->save();
        $this->actingAs($this->dell->user->fresh());
        $this->get('/vendor')->assertOk()->assertSee('Your application is under review');
        $this->get('/vendor/sales')->assertSee('Your application is under review')->assertDontSee($this->dell->api_key);
        $this->postJson('/vendor/products', $this->product())->assertForbidden();
        $this->postJson('/uploads')->assertForbidden();

        $this->actingAs(User::factory()->create())->get('/vendor')->assertSee('No vendor profile on this account');
    }

    public function test_products_wait_for_review_after_every_change(): void
    {
        $this->postJson('/vendor/products', [...$this->product(), 'status' => 'active', 'featured' => 1, 'commission_rate' => 0])->assertOk();
        $product = Product::firstWhere('title', 'Webcam');
        $this->assertSame('pending', $product->status);
        $this->assertFalse($product->featured);
        $this->assertNull($product->commission_rate);

        $product->forceFill(['status' => 'active'])->save();
        $this->putJson("/vendor/products/{$product->id}", [...$this->product(), 'title' => 'Webcam 2'])->assertOk();
        $this->assertSame('pending', $product->fresh()->status);
        $this->putJson("/vendor/products/{$product->id}", [...$this->product(), 'save' => 'draft'])->assertOk();
        $this->assertSame('draft', $product->fresh()->status);
        $this->postJson("/vendor/products/{$product->id}/archive")->assertOk();
        $this->assertSame('archived', $product->fresh()->status);
        $this->deleteJson("/vendor/products/{$product->id}")->assertOk();
        $this->assertModelMissing($product);
    }

    public function test_other_vendors_products_are_out_of_reach(): void
    {
        $other = tap(new Vendor(['company' => 'Other', 'contact_name' => 'O', 'email' => 'o@example.com']))->save();
        $theirs = $other->products()->create(['title' => 'Theirs', 'destination_url' => 'https://other.example']);

        $this->putJson("/vendor/products/{$theirs->id}", $this->product())->assertNotFound();
        $this->postJson("/vendor/products/{$theirs->id}/archive")->assertNotFound();
        $this->deleteJson("/vendor/products/{$theirs->id}")->assertNotFound();
        $this->get("/vendor/products?edit={$theirs->id}")->assertOk()->assertDontSee('Theirs');
        $this->postJson('/vendor/sales', ['order_ref' => 'A', 'amount' => 10, 'product_id' => $theirs->id])->assertJsonValidationErrors('product_id');
        $click = Click::create(['product_id' => $theirs->id, 'vendor_id' => $other->id]);
        $this->postJson('/vendor/sales', ['order_ref' => 'A', 'amount' => 10, 'click_id' => $click->id])->assertJsonValidationErrors('click_id');
    }

    public function test_reporting_a_sale(): void
    {
        $laptop = Product::firstWhere('code', 'demodell01'); // its own rate: 15%
        $this->postJson('/vendor/sales', ['order_ref' => '', 'amount' => 0, 'click_id' => 'x'])->assertJsonValidationErrors(['order_ref', 'amount', 'click_id']);
        $this->postJson('/vendor/sales', ['order_ref' => 'A-1', 'amount' => 200, 'product_id' => $laptop->id])->assertOk();
        $this->postJson('/vendor/sales', ['order_ref' => 'A-1', 'amount' => 200])->assertJsonValidationErrors(['order_ref' => 'already reported']);
        $this->postJson('/vendor/sales', ['order_ref' => 'A-2', 'amount' => 200])->assertOk();

        $this->assertDatabaseHas('sales', ['order_ref' => 'A-1', 'commission_rate' => 15, 'commission' => 30, 'status' => 'pending', 'source' => 'vendor']);
        $this->assertDatabaseHas('sales', ['order_ref' => 'A-2', 'commission_rate' => 12, 'commission' => 24]);
    }

    public function test_shops_report_sales_automatically(): void
    {
        auth()->logout();
        $click = $this->dell->clicks()->first();
        $call = ['key' => $this->dell->api_key, 'order_id' => 'WEB-1', 'amount' => '100', 'click_id' => $click->id];

        $this->get('/api/postback?'.http_build_query([...$call, 'key' => 'wrong']))->assertUnauthorized();
        $this->get('/api/postback?'.http_build_query([...$call, 'amount' => '-5']))->assertBadRequest();
        $this->get('/api/postback?'.http_build_query([...$call, 'click_id' => '11111111-1111-4111-8111-111111111111']))->assertBadRequest();
        $this->get('/api/postback?'.http_build_query($call))->assertOk()->assertJson(['ok' => true]);
        $this->post('/api/postback', $call)->assertOk()->assertJson(['duplicate' => true]);
        $this->assertDatabaseHas('sales', ['order_ref' => 'WEB-1', 'product_id' => $click->product_id, 'source' => 'postback']);

        $this->dell->forceFill(['status' => 'suspended'])->save();
        $this->post('/api/postback', [...$call, 'order_id' => 'WEB-2'])->assertUnauthorized();
    }

    public function test_the_profile_keeps_what_only_we_may_change(): void
    {
        $this->putJson('/vendor/profile', ['company' => 'Dell', 'contact_name' => 'Kim', 'website' => 'dell.com'])->assertJsonValidationErrors('website');
        $this->putJson('/vendor/profile', ['company' => 'Dell', 'contact_name' => 'Kim', 'email' => 'x@example.com', 'commission_rate' => 0, 'status' => 'pending'])->assertOk();
        $this->dell->refresh();
        $this->assertSame(['Dell', 'dell-demo@example.com', 'approved'], [$this->dell->company, $this->dell->email, $this->dell->status]);
        $this->assertEquals(12, $this->dell->commission_rate);
    }

    public function test_upload_permission_is_signed(): void
    {
        $this->postJson('/uploads')->assertUnprocessable();
        config(['services.cloudinary' => ['cloud' => 'demo', 'key' => 'the-key', 'secret' => 'the-secret', 'folder' => 'shop']]);
        $fields = $this->postJson('/uploads')->assertOk()->assertDontSee('the-secret')->json('fields');
        $this->assertSame("shop/{$this->dell->id}", $fields['folder']);
        $this->assertSame(sha1("folder={$fields['folder']}&timestamp={$fields['timestamp']}the-secret"), $fields['signature']);
    }
}
