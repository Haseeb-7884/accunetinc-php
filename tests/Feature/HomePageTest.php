<?php

namespace Tests\Feature;

use App\Support\Content;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_every_section(): void
    {
        $page = $this->get('/')->assertOk();

        foreach (['services', 'it-tools', 'process', 'about', 'remote-support', 'support-plans', 'careers', 'insights', 'faq', 'contact'] as $id) {
            $page->assertSee('id="'.$id.'"', false);
        }
        foreach (Content::services() as $service) {
            $page->assertSee($service['title']);
        }
    }

    public function test_test_copies_of_the_site_are_hidden_from_search_engines(): void
    {
        $this->get('/')->assertSee('<meta name="robots" content="noindex">', false);
    }

    public function test_unknown_pages_show_the_friendly_404_page(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee('find that page');
    }

    public function test_prices_and_contact_details_are_filled_in_everywhere(): void
    {
        $text = json_encode([Content::faqGroups(), Content::assistant()], JSON_UNESCAPED_SLASHES);

        $this->assertDoesNotMatchRegularExpression('/\{[a-z_.]+\}/', $text);
        $this->assertStringContainsString('Quick Fix Session ($49 per session)', $text);
    }

    public function test_every_assistant_option_leads_to_an_answer(): void
    {
        $nodes = $this->getJson('/assistant')->assertOk()->json();

        foreach ($nodes as $key => $node) {
            $this->assertNotEmpty($node['text'], $key);
            foreach ($node['options'] as $option) {
                $this->assertArrayHasKey($option['to'], $nodes, "{$key} > {$option['label']}");
            }
        }
    }
}
