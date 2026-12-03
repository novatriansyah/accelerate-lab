<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArchitecturalLedgerStructureTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_uses_asymmetric_editorial_hero_without_right_preview_card_or_hero_subgrid(): void
    {
        Project::factory()->count(2)->create([
            'is_featured' => true,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();
        $this->assertNotFalse($html);

        // New asymmetric hero & unified proof matrix landmarks
        $response->assertSee('id="hero-architectural-ledger"', false);
        $response->assertSee('id="hero-proof-matrix"', false);
        $response->assertSee('id="selected-work"', false);
        $response->assertSee('id="capabilities-ledger"', false);

        // Focused two-CTA hero + left rail metadata
        $response->assertSee('Schedule Business Consultation');
        $response->assertSee('Explore Selected Work');
        $response->assertSee('href="#selected-work"', false);
        $response->assertSee('Consult with Engineering Team');

        // Unified Trust & Proof commitments cleanly anchored in proof matrix
        $response->assertSee('PT Akselerasi Digital Mandiri');
        $response->assertSee('UU PDP No. 27/2022');
        $response->assertSee('Bilateral NDA Ready');
        $response->assertSee('100% Client Code Ownership');
        $response->assertSee('Dedicated Engineering Support');
        $response->assertSee('Guaranteed Response &lt; 2 Hours', false);

        // Old AI-style right card inside hero & 3-col feature subgrid inside hero must be removed
        $response->assertDontSee('Production Case Study', false);
        $response->assertDontSee('Inspect Architecture Case Study', false);
        $response->assertDontSee('Rapid 2-4 Weeks Delivery', false);

        // Streamlined non-redundant 3-item FAQ (FAQ 4 consolidated into Proof Matrix)
        $response->assertSee('id="faq-answer-1"', false);
        $response->assertSee('id="faq-answer-2"', false);
        $response->assertSee('id="faq-answer-3"', false);
        $response->assertDontSee('id="faq-answer-4"', false);

        $this->assertStringNotContainsString('—', $html);
        $this->assertStringNotContainsString('–', $html);
    }

    public function test_services_page_renders_specification_table_without_orphan_two_column_grid(): void
    {
        foreach (range(1, 5) as $idx) {
            Service::factory()->create([
                'title' => "Engineering Track {$idx}",
                'slug' => "engineering-track-{$idx}",
                'category' => $idx === 3 ? 'strategy' : 'development',
                'sort_order' => $idx,
            ]);
        }

        $response = $this->get('/services');
        $response->assertStatus(200);
        $html = $response->getContent();
        $this->assertNotFalse($html);

        $response->assertSee('id="services-specification-table"', false);
        $response->assertSee('id="engagement-models"', false);
        $response->assertSee('Engineering Track 1');
        $response->assertSee('Engineering Track 5');

        // Service index inside specification table should not use orphan md:grid-cols-2 card grid
        preg_match('/id="services-specification-table"[^>]*>(.*?)<\/div>\s*<\/div>\s*<\/section>/s', $html, $matches);
        $this->assertNotEmpty($matches);

        $this->assertStringNotContainsString('—', $html);
        $this->assertStringNotContainsString('–', $html);
    }

    public function test_contact_page_unifies_wizard_and_inquiry_form_into_single_flow(): void
    {
        Service::factory()->create([
            'title' => 'Cloud Architecture',
            'slug' => 'cloud-architecture',
            'category' => 'development',
        ]);

        // Clean load defaults to guided wizard mode while keeping both panels mounted
        $cleanResponse = $this->get('/contact');
        $cleanResponse->assertStatus(200);
        $cleanHtml = $cleanResponse->getContent();
        $this->assertNotFalse($cleanHtml);

        $cleanResponse->assertSee('id="unified-intake-panel"', false);
        $cleanResponse->assertSee('id="scoping-wizard"', false);
        $cleanResponse->assertSee('Send Project Inquiry');
        $cleanResponse->assertSee("intakeMode: 'wizard'", false);
        $cleanResponse->assertSee('Direct Consultation with Technical Lead');
        $cleanResponse->assertSee('WhatsApp Hotline');
        $cleanResponse->assertSee('id="engagement-models"', false);

        // Query ?service=... auto-activates direct inquiry tab with selected option
        $prefillResponse = $this->get('/contact?service=cloud-architecture');
        $prefillResponse->assertStatus(200);
        $prefillResponse->assertSee("intakeMode: 'inquiry'", false);
        $prefillResponse->assertSee('option value="Cloud Architecture" selected', false);

        $this->assertStringNotContainsString('—', $cleanHtml);
        $this->assertStringNotContainsString('–', $cleanHtml);
    }
}
