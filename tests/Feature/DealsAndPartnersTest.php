<?php

namespace Tests\Feature;

use App\Models\Click;
use App\Models\Product;
use App\Models\Vendor;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DealsAndPartnersTest extends TestCase
{
    use RefreshDatabase;

    private const APPLICATION = [
        'company' => 'Example Ltd', 'contact_name' => 'Jane Smith', 'email' => 'Jane@Example.com',
        'website' => 'https://example.com', 'category' => 'Networking', 'agree' => '1',
    ];

    public function test_only_live_products_of_approved_vendors_are_shown(): void
    {
        $this->get('/deals')->assertOk()->assertSee('New deals are on the way');

        $this->seed(DemoSeeder::class);
        Click::query()->delete();
        $this->seed(DemoSeeder::class);
        Click::query()->delete();
        $this->assertDatabaseCount('products', 6);
        $this->get('/deals')->assertOk()->assertSee('14-inch Business Laptop (Demo)')->assertSee('$1,049.00')->assertDontSee('Headset');

        Vendor::firstWhere('email', 'dell-demo@example.com')->forceFill(['status' => 'suspended'])->save();
        $this->get('/deals')->assertSee('New deals are on the way');
        $this->get('/go/demodell01')->assertRedirect('/deals');
        $this->assertDatabaseEmpty('clicks');
    }

    public function test_a_product_link_records_the_click(): void
    {
        $this->seed(DemoSeeder::class);
        Click::query()->delete();
        $product = Product::firstWhere('code', 'demodell01');
        $product->update(['destination_url' => 'https://shop.example.com/p?id=7&ref=other&a.b=1#buy']);

        $response = $this->get('/go/demodell01', ['referer' => 'https://accunetinc.net/deals']);

        $click = Click::sole();
        $response->assertRedirect("https://shop.example.com/p?id=7&a.b=1&ref=accunet&click_id={$click->id}#buy")->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertSame([$product->id, $product->vendor_id, 'https://accunetinc.net/deals'], [$click->product_id, $click->vendor_id, $click->referrer]);
    }

    public function test_links_that_are_unknown_or_unsafe_go_to_the_deals_page(): void
    {
        $this->seed(DemoSeeder::class);
        Click::query()->delete();
        Product::firstWhere('code', 'demodell01')->update(['destination_url' => 'javascript:alert(1)']);

        foreach (['demodell01', 'demodell06', 'nothing'] as $code) {
            $this->get("/go/{$code}")->assertRedirect('/deals');
        }
        $this->assertDatabaseEmpty('clicks');
    }

    public function test_a_vendor_can_apply_once(): void
    {
        $this->get('/partners')->assertOk()->assertSee('Apply to become a vendor partner');
        $ref = $this->postJson('/partners', [...self::APPLICATION, 'status' => 'approved', 'commission_rate' => 0])->assertOk()->json('ref');

        $vendor = Vendor::sole()->refresh();
        $this->assertSame([$vendor->reference(), 'pending', '10.00', 'jane@example.com'], [$ref, $vendor->status, $vendor->commission_rate, $vendor->email]);
        $this->assertSame(36, strlen($vendor->api_key));

        $this->postJson('/partners', self::APPLICATION)->assertUnprocessable()->assertJsonPath('errors.email.0', 'We already have an application for this email address.');
    }

    public function test_an_application_needs_its_required_fields(): void
    {
        $this->postJson('/partners', ['website' => 'example.com'])->assertUnprocessable()
            ->assertJsonPath('errors.company.0', 'Please enter your company name.')
            ->assertJsonPath('errors.contact_name.0', 'Please enter your name.')
            ->assertJsonPath('errors.website.0', 'Please enter your website, starting with https://')
            ->assertJsonPath('errors.agree.0', 'Please accept the partner terms.');
        $this->postJson('/partners', ['email' => ['x']])->assertUnprocessable();
        $this->post('/partners', [])->assertRedirect('/partners#apply');
        $this->postJson('/partners', [...self::APPLICATION, 'website_hp' => 'x'])->assertOk();
        $this->assertDatabaseEmpty('vendors');
    }
}
