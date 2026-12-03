<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ButtonThemeAwarenessTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_action_banner_uses_token_aware_editorial_buttons_without_forced_light_mode_dark_slab(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $content = $response->getContent();

        $this->assertStringContainsString('btn-editorial-primary', $content);
        $this->assertStringContainsString('btn-editorial-whatsapp', $content);
        $this->assertStringNotContainsString('!text-white', $content);
        $this->assertStringNotContainsString('!border-white', $content);
    }

    public function test_design_system_css_defines_editorial_and_whatsapp_button_tokens(): void
    {
        $cssPath = resource_path('css/design-system.css');
        $this->assertFileExists($cssPath);

        $cssContent = file_get_contents($cssPath);

        $this->assertStringContainsString('.btn-editorial-primary', $cssContent);
        $this->assertStringContainsString('.btn-editorial-outline', $cssContent);
        $this->assertStringContainsString('.btn-editorial-whatsapp', $cssContent);
        $this->assertStringContainsString('var(--color-accent-ink)', $cssContent);
        $this->assertStringContainsString('var(--color-whatsapp-ink)', $cssContent);
    }

    public function test_project_estimator_buttons_use_accessible_editorial_variants(): void
    {
        $rendered = (string) $this->withViewErrors([])->blade('<x-project-estimator />');

        $this->assertStringNotContainsString('class="rr-btn">', $rendered);
        $this->assertStringNotContainsString('text-one', $rendered);
        $this->assertStringNotContainsString('text-two', $rendered);
        $this->assertStringContainsString('btn-editorial-primary', $rendered);
    }
}
