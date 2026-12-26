<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Faq;
use App\Models\Plan;
use App\Models\User;
use App\Support\Content;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Once;
use Tests\TestCase;

/** The texts and prices that are changed in the admin area. */
class WebsiteContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(tap(User::factory()->create(), fn (User $u) => $u->forceFill(['role' => 'admin'])->save()));
    }

    public function test_the_admin_pages_open(): void
    {
        $faq = Faq::first();
        $article = Article::first();
        foreach (['/admin/faqs', '/admin/faqs?topic=deals', '/admin/faqs?new=1', "/admin/faqs?edit={$faq->id}", '/admin/insights', '/admin/insights?new=1', "/admin/insights?edit={$article->id}", '/admin/settings', '/admin/settings?edit=care'] as $page) {
            $this->get($page)->assertOk();
        }
        $this->actingAs(User::factory()->create())->putJson('/admin/settings/plans/care', [])->assertForbidden();
    }

    public function test_a_new_price_shows_everywhere(): void
    {
        $plan = ['name' => 'Quick Fix', 'amount' => '$59.50', 'unit' => 'per session', 'description' => 'One remote session.', 'features' => "One hour\n\nSummary", 'cta' => 'Book'];
        $this->putJson('/admin/settings/plans/single', [...$plan, 'amount' => 'free', 'features' => ''])->assertJsonValidationErrors(['amount', 'features']);
        $this->putJson('/admin/settings/plans/single', $plan)->assertOk();
        $this->assertSame(['One hour', 'Summary'], Plan::find('single')->features);

        Once::flush();
        $this->get('/')->assertSee('$59.50');
        $this->get('/book')->assertSee('$59.50');
        $this->get('/faq')->assertSee('Quick Fix')->assertSee('$59.50 per session');
        $this->assertStringContainsString('$59.50 per session', json_encode(Content::assistant()));
        $this->assertSame('$99', Content::plans()['care']->price);
    }

    public function test_company_details_show_everywhere(): void
    {
        $details = collect(require database_path('content/settings.php'))->map(fn ($v) => is_array($v) ? implode("\n", $v) : $v)->all();
        $this->putJson('/admin/settings', [...$details, 'maps_url' => 'javascript:alert(1)', 'pay_later_terms' => ''])->assertJsonValidationErrors(['maps_url', 'pay_later_terms']);
        $this->putJson('/admin/settings', [...$details, 'city' => 'Oakland', 'pay_later_terms' => 'Pay within a day'])->assertOk();

        Once::flush();
        $this->get('/')->assertSee('Oakland, CA 94583');
        $this->assertSame(['Pay within a day'], Content::payOptions()['later']['terms']);
    }

    public function test_no_page_shows_an_email_address_of_ours(): void
    {
        foreach (['/', '/faq', '/help-desk', '/book', '/track', '/partners', '/deals', '/insights', '/services/ai-consulting', '/tools/system-check', '/assistant'] as $page) {
            $this->get($page)->assertOk()->assertDontSee('mailto:', false)->assertDontSee('@accunetinc.net')->assertDontSee('{email}');
        }
    }

    public function test_managing_questions(): void
    {
        $faq = ['topic' => 'general', 'question' => 'Do you work on Sundays?', 'answer' => 'Yes, in {city}.', 'home' => 1, 'active' => 1];
        $this->postJson('/admin/faqs', [...$faq, 'topic' => 'x', 'answer' => ''])->assertJsonValidationErrors(['topic', 'answer']);
        $this->postJson('/admin/faqs', $faq)->assertOk();
        $this->get('/')->assertSee('Do you work on Sundays?')->assertSee('Yes, in San Ramon.');

        $saved = Faq::firstWhere('question', $faq['question']);
        $this->putJson("/admin/faqs/{$saved->id}", [...$faq, 'question' => 'Are you open on Sundays?', 'home' => 0])->assertOk();
        Once::flush();
        $this->get('/')->assertDontSee('open on Sundays?');
        $this->get('/faq')->assertSee('Are you open on Sundays?');

        $this->postJson("/admin/faqs/{$saved->id}/toggle")->assertOk();
        Once::flush();
        $this->get('/faq')->assertDontSee('Are you open on Sundays?');
        $this->deleteJson("/admin/faqs/{$saved->id}")->assertOk();
        $this->assertModelMissing($saved);
    }

    public function test_managing_articles(): void
    {
        $article = [
            'title' => 'Backups made easy', 'excerpt' => 'Keep a copy of what matters.', 'category' => 'Security', 'read_mins' => 2, 'published_on' => today()->toDateString(), 'active' => 1,
            'body' => "First words.\r\n\r\n## Why\r\n\r\n- One\r\n- Two <b>\r\n\r\n> Need help?",
        ];
        $this->postJson('/admin/insights', [...$article, 'category' => 'x', 'published_on' => 'soon', 'body' => ''])->assertJsonValidationErrors(['category', 'published_on', 'body']);
        $this->postJson('/admin/insights', $article)->assertOk();

        $saved = Article::firstWhere('slug', 'backups-made-easy');
        $this->assertSame([
            ['type' => 'paragraph', 'text' => 'First words.'],
            ['type' => 'heading', 'text' => 'Why'],
            ['type' => 'list', 'items' => ['One', 'Two <b>']],
            ['type' => 'tip', 'text' => 'Need help?'],
        ], $saved->blocks());
        $this->get('/insights/backups-made-easy')->assertOk()->assertSee('Two <b>');

        $this->putJson("/admin/insights/{$saved->id}", [...$article, 'title' => 'Backups', 'published_on' => today()->addWeek()->toDateString()])->assertOk();
        $this->assertSame('backups-made-easy', $saved->fresh()->slug);
        Once::flush();
        $this->get('/insights/backups-made-easy')->assertNotFound(); // shows from its date
        $this->deleteJson("/admin/insights/{$saved->id}")->assertOk();
    }

    public function test_pages_open_without_any_content(): void
    {
        Article::query()->delete();
        Faq::query()->delete();
        foreach (['/', '/faq', '/insights'] as $page) {
            $this->get($page)->assertOk();
        }
    }
}
