<?php

namespace Tests\Feature;

use Tests\TestCase;

class DesignSystemTokensAndFontsTest extends TestCase
{
    public function test_self_hosted_woff2_fonts_exist_in_public_fonts(): void
    {
        $this->assertFileExists(public_path('fonts/rethink-sans-latin.woff2'));
        $this->assertFileExists(public_path('fonts/golos-text-latin.woff2'));
        $this->assertFileExists(public_path('fonts/fragment-mono-400-latin.woff2'));
    }

    public function test_tokens_css_declares_self_hosted_fonts_and_oklch_light_dark_tokens(): void
    {
        $tokensPath = resource_path('css/tokens.css');
        $this->assertFileExists($tokensPath);

        $css = file_get_contents($tokensPath);

        $this->assertStringContainsString('font-family: "Rethink Sans"', $css);
        $this->assertStringContainsString('font-family: "Golos Text"', $css);
        $this->assertStringContainsString('font-family: "Fragment Mono"', $css);
        $this->assertStringContainsString('font-display: swap;', $css);
        $this->assertStringContainsString('font-synthesis: none;', $css);
        $this->assertStringContainsString('oklch(', $css);
        $this->assertStringContainsString('--color-paper:', $css);
        $this->assertStringContainsString('--color-ink:', $css);
        $this->assertStringContainsString('--color-accent:', $css);
        $this->assertStringContainsString('--color-accent-ink:', $css);
        $this->assertStringContainsString('--color-accent-text:', $css);
        $this->assertStringContainsString('--color-whatsapp:', $css);
        $this->assertStringContainsString('--color-whatsapp-ink:', $css);
        $this->assertStringContainsString('.dark {', $css);
    }

    public function test_app_css_uses_tailwind_v4_theme_and_themed_browser_surfaces(): void
    {
        $appCss = file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString('@import "./tokens.css";', $appCss);
        $this->assertStringContainsString('@theme', $appCss);
        $this->assertStringContainsString('--font-display:', $appCss);
        $this->assertStringContainsString('--font-sans:', $appCss);
        $this->assertStringContainsString('--font-mono:', $appCss);
        $this->assertStringContainsString('overflow-x: clip;', $appCss);
        $this->assertStringContainsString('::selection', $appCss);
        $this->assertStringContainsString('caret-color:', $appCss);
        $this->assertStringContainsString('scrollbar-color:', $appCss);
        $this->assertStringContainsString('prefers-reduced-motion: reduce', $appCss);
        $this->assertStringNotContainsString('0.01ms !important', $appCss);
    }

    public function test_design_system_css_has_hallmark_stamp_zero_transition_all_and_zero_hex_literals(): void
    {
        $dsPath = resource_path('css/design-system.css');
        $css = file_get_contents($dsPath);
        $firstLine = strtok($css, "\n");

        $this->assertStringContainsString('Hallmark', (string) $firstLine);
        $this->assertStringNotContainsString('transition: all', $css);
        $this->assertStringNotContainsString('.cb-cursor', $css);
        $this->assertStringContainsString(':active', $css);
        $this->assertStringContainsString('min-height: 44px', $css);

        // Zero hex literals outside tokens.css
        $this->assertDoesNotMatchRegularExpression('/#[0-9a-fA-F]{3,8}\b/', $css);
    }

    public function test_tailwind_config_uses_rethink_golos_and_fragment_fonts(): void
    {
        $config = file_get_contents(base_path('tailwind.config.js'));

        $this->assertStringContainsString('Rethink Sans', $config);
        $this->assertStringContainsString('Golos Text', $config);
        $this->assertStringContainsString('Fragment Mono', $config);
    }
}
