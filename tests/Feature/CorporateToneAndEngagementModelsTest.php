<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CorporateToneAndEngagementModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_and_js_default_to_light_first_without_os_dark_auto_override(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee("localStorage.getItem('theme')", false);
        $response->assertSee('id="theme-toggle-btn"', false);
        $response->assertDontSee('prefers-color-scheme: dark', false);

        $appJs = file_get_contents(resource_path('js/app.js'));
        $this->assertNotFalse($appJs);
        $this->assertStringNotContainsString('prefers-color-scheme: dark', $appJs);
    }

    public function test_tokens_use_light_first_monochrome_ink_and_muted_pine_teal(): void
    {
        $tokensCss = file_get_contents(resource_path('css/tokens.css'));
        $this->assertNotFalse($tokensCss);

        $this->assertStringContainsString('--color-paper: oklch(98.5% 0.005 225);', $tokensCss);
        $this->assertStringContainsString('--color-surface: oklch(99.5% 0.005 225);', $tokensCss);
        $this->assertStringContainsString('--color-accent: oklch(20% 0.015 225);', $tokensCss);
        $this->assertStringContainsString('--color-accent-ink: oklch(98.5% 0.005 225);', $tokensCss);
        $this->assertStringContainsString('--color-accent-text: oklch(39% 0.075 178);', $tokensCss);

        // No saturated neon teal/green chroma (>= 0.12) on brand accent or WhatsApp tokens
        $brandLines = preg_grep('/--color-(accent|whatsapp)/', explode("\n", $tokensCss));
        $this->assertNotEmpty($brandLines);
        foreach ($brandLines as $line) {
            $this->assertDoesNotMatchRegularExpression('/oklch\([^)]*\s0\.(1[2-9]|[2-9]\d)\d*\s/', $line);
        }
    }

    public function test_services_page_renders_honest_engagement_models_and_milestones(): void
    {
        $response = $this->get('/services');

        $response->assertStatus(200);
        $response->assertSee('id="engagement-models"', false);
        $response->assertSee('Engagement Models &amp; Milestone Structure', false);
        $response->assertSee('Fixed-Scope MVP Sprint');
        $response->assertSee('Dedicated Engineering Retainer');
        $response->assertSee('Architecture &amp; System Audit', false);
        $response->assertSee('Discovery &amp; Architecture Sign-off', false);
        $response->assertSee('Weekly Build Checkpoints');
        $response->assertSee('UAT &amp; Production Handover', false);
        $response->assertSee('PT Akselerasi Digital Mandiri');
        $response->assertSee('100% IP');

        $content = $response->getContent();
        $this->assertNotFalse($content);
        $this->assertStringNotContainsString('—', $content);
        $this->assertStringNotContainsString('–', $content);

        // Ensure zero fabricated pricing figures appear inside the engagement models section
        preg_match('/<section[^>]*id="engagement-models"[^>]*>(.*?)<\/section>/s', $content, $matches);
        $this->assertNotEmpty($matches[1] ?? '');
        $this->assertDoesNotMatchRegularExpression('/(\$|Rp\s*\d|IDR\s*\d|USD\s*\d)/i', $matches[1]);
    }

    public function test_contact_page_renders_engagement_models_and_milestones(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
        $response->assertSee('id="engagement-models"', false);
        $response->assertSee('Fixed-Scope MVP Sprint');
        $response->assertSee('Dedicated Engineering Retainer');
        $response->assertSee('Architecture &amp; System Audit', false);
        $response->assertSee('PT Akselerasi Digital Mandiri');

        $content = $response->getContent();
        $this->assertNotFalse($content);
        $this->assertStringNotContainsString('—', $content);
        $this->assertStringNotContainsString('–', $content);
    }
}
