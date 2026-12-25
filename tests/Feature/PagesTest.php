<?php

namespace Tests\Feature;

use App\Support\Content;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_checker_has_its_own_page(): void
    {
        foreach (config('checkers') as $name => $checker) {
            $this->get("/tools/{$name}-check")->assertOk()
                ->assertSee($checker['page']['text'])
                ->assertSee('action="/check/'.$name.'"', false);
        }
        $this->get('/tools/printer-check')->assertNotFound();
        $this->get('/tools/system-check')->assertOk()->assertSee('Response time to our server');
    }

    public function test_every_article_has_a_page(): void
    {
        $list = $this->get('/insights')->assertOk();
        foreach (Content::articles() as $article) {
            $list->assertSee($article['title']);
            $this->get("/insights/{$article['slug']}")->assertOk()->assertSee($article['excerpt'])->assertSee('"@type":"Article"', false);
        }
        $this->get('/insights/no-such-article')->assertNotFound();
    }

    public function test_the_faq_page_shows_every_question(): void
    {
        $page = $this->get('/faq')->assertOk();
        foreach (Content::faqGroups() as $group) {
            foreach ($group['items'] as $faq) {
                $page->assertSee($faq['q'])->assertSee($faq['a']);
            }
        }
    }

    public function test_old_addresses_still_work(): void
    {
        $this->get('/services/microsoft-365')->assertRedirect('/services/google-workspace-microsoft-365')->assertStatus(301);
        $this->get('/insights/is-your-internet-ready-for-voip')->assertRedirect('/insights/google-workspace-or-microsoft-365');
        $this->get('/tools')->assertRedirect('/tools/system-check');
    }
}
