<?php

namespace Tests\Feature;

use App\Models\Submission;
use App\Support\Content;
use App\Support\Guides;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicePageTest extends TestCase
{
    use RefreshDatabase;

    private const PAGE = '/services/website-development';

    private array $request = [
        'project' => 'An online store',
        'features' => ['Bookings', 'SEO'],
        'current_url' => 'https://example.com',
        'name' => 'Jane Smith',
        'email' => 'jane@example.com',
        'company' => 'Acme',
        'details' => 'Before June please.',
        'diagnosis' => 'Website check: 60/100',
    ];

    public function test_every_service_has_a_page_with_its_own_questions(): void
    {
        foreach (Content::services() as $service) {
            $page = $this->get("/services/{$service['slug']}")->assertOk()->assertSee('Get started with '.$service['title']);
            foreach (Guides::for($service)['fields'] as $field) {
                $page->assertSee($field['label']);
            }
        }
        $this->get('/services/no-such-service')->assertNotFound();
    }

    public function test_a_service_without_its_own_guide_uses_a_fitting_one(): void
    {
        $this->assertSame(config('guides.website'), Guides::for(['slug' => 'new', 'title' => 'Website care']));
        $this->assertSame(config('guides.general'), Guides::for(['slug' => 'new', 'title' => 'Printer repair']));
    }

    public function test_every_issue_check_answer_leads_somewhere(): void
    {
        foreach (config('guides') as $key => $guide) {
            $this->assertArrayHasKey($guide['diag_start'], $guide['steps'], $key);
            foreach ($guide['steps'] as $step) {
                foreach ($step['options'] as $option) {
                    isset($option['result'])
                        ? $this->assertArrayHasKey($option['result'], $guide['results'], "{$key} > {$option['label']}")
                        : $this->assertArrayHasKey($option['next'], $guide['steps'], "{$key} > {$option['label']}");
                }
            }
        }
    }

    public function test_an_onboarding_request_is_saved_with_its_answers(): void
    {
        $ref = $this->postJson(self::PAGE, $this->request)->assertOk()->json('ref');

        $this->assertMatchesRegularExpression('/^ONB-\d{6}-[A-Z0-9]{5}$/', $ref);
        $saved = Submission::sole();
        $this->assertSame('Onboarding: Website Development', $saved->subject);
        $this->assertSame('Acme', $saved->company);
        $this->assertStringContainsString("What do you need?: An online store\n", $saved->message);
        $this->assertStringContainsString("Features you'd like: Bookings, SEO", $saved->message);
        $this->assertStringContainsString("\nDetails:\nBefore June please.", $saved->message);
        $this->assertStringContainsString("\nIssue check (from the service assistant):\nWebsite check: 60/100", $saved->message);
        $this->assertSame('website-development', $saved->meta['onboarding']['service']);
    }

    public function test_it_works_without_javascript(): void
    {
        $this->post(self::PAGE, $this->request)->assertRedirect(self::PAGE.'#start');
        $this->get(self::PAGE)->assertSee(Submission::sole()->ref);

        $this->post(self::PAGE, [...$this->request, 'email' => ''])->assertRedirect(self::PAGE.'#start');
        $this->get(self::PAGE)->assertSee('Please enter a valid email address.')->assertSee('Before June please.');
    }

    public function test_missing_and_unknown_answers_are_refused(): void
    {
        $this->postJson(self::PAGE, ['pages' => 'A million', 'features' => ['Free money']])->assertUnprocessable()->assertJsonValidationErrors([
            'project' => 'Please choose an option.',
            'pages' => 'Please choose an option.',
            'features.0',
            'name' => 'Please enter your name.',
            'email' => 'Please enter a valid email address.',
        ]);
        $this->postJson('/services/no-such-service', $this->request)->assertNotFound();
        $this->assertDatabaseEmpty('submissions');
    }

    public function test_spam_bots_are_ignored(): void
    {
        $this->postJson(self::PAGE, [...$this->request, 'website_hp' => 'x'])->assertOk();
        $this->assertDatabaseEmpty('submissions');
    }
}
