<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalChromeAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_renders_single_main_landmark_and_dvh_viewport_without_ambient_glow_orbs(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertSame(1, substr_count($html, '<main'));
        $this->assertStringContainsString('min-h-[100dvh]', $html);
        $this->assertStringNotContainsString('blur-[120px]', $html);
        $this->assertStringNotContainsString('cb-cursor', $html);
    }

    public function test_header_has_accessible_touch_targets_and_focus_trapped_mobile_drawer(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('id="floating-island-navbar"', $html);
        $this->assertStringContainsString('aria-expanded', $html);
        $this->assertStringContainsString('x-trap="isOpen"', $html);
        $this->assertStringContainsString('min-h-[44px] min-w-[44px]', $html);
        preg_match('/<header\b.*?<\/header>/s', $html, $headerMatches);
        $headerHtml = $headerMatches[0] ?? '';
        $this->assertNotEmpty($headerHtml);
        $this->assertStringNotContainsString('class="text-2"', $headerHtml);
        $this->assertStringContainsString('hidden dark:block', $headerHtml);
    }

    public function test_footer_uses_consistent_theme_surfaces_without_ping_dots_or_fake_telemetry(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringNotContainsString('animate-ping', $html);
        $this->assertStringNotContainsString('All Engine Systems Operational', $html);
        $this->assertStringNotContainsString('!bg-[#25D366]', $html);
        $this->assertStringNotContainsString('elite digital engineering studio', $html);
        $this->assertStringContainsString('PT Akselerasi Digital Mandiri', $html);
    }

    public function test_trust_signals_strip_has_zero_micro_text_or_decorative_dots(): void
    {
        $rendered = (string) $this->withViewErrors([])->blade('@include("frontend.components.trust-signals")');

        $this->assertStringNotContainsString('text-[10px]', $rendered);
        $this->assertStringNotContainsString('w-2 h-2 rounded-full', $rendered);
        $this->assertStringContainsString('PT Akselerasi Digital Mandiri', $rendered);
        $this->assertStringContainsString('PDP Law Compliant', $rendered);
    }

    public function test_whatsapp_button_and_consultation_modal_use_studio_context_and_aria_dialog(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();

        // Unified seeder default digits (no mismatched 6285156543820 or 6281234567890)
        $this->assertStringContainsString('6287721312985', $html);
        $this->assertStringNotContainsString('6285156543820', $html);
        $this->assertStringNotContainsString('6281234567890', $html);

        // English default WA message (no mixed Indonesian prefill on English site)
        $this->assertStringNotContainsString('Halo+Accelerate+Lab', $html);

        // Accessible modal dialog & honest scoping wizard anchor
        $this->assertStringContainsString('role="dialog"', $html);
        $this->assertStringContainsString('aria-modal="true"', $html);
        $this->assertStringContainsString('x-trap="open"', $html);
        $this->assertStringContainsString('/contact#scoping-wizard', $html);
    }

    public function test_app_icon_uses_consistent_stroke_geometry_for_ui_icons(): void
    {
        $rendered = (string) $this->blade('<x-app-icon name="check" class="w-4 h-4" />');

        $this->assertStringContainsString('stroke="currentColor"', $rendered);
        $this->assertStringContainsString('stroke-width="1.75"', $rendered);
    }
}
