<?php

namespace Tests\Unit;

use App\Support\HtmlSanitizer;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class HtmlSanitizerTest extends TestCase
{
    #[Test]
    public function it_preserves_safe_rich_text_markup(): void
    {
        $input = '<h2>Architecture</h2><p>Built with <strong>Laravel</strong> and <em>PHP</em>.</p><ul><li>Fast</li><li>Reliable</li></ul><a href="https://acceleratelab.id">Visit</a><img src="/storage/articles/cover.webp" alt="Cover">';

        $sanitized = HtmlSanitizer::sanitize($input);

        $this->assertStringContainsString('<h2>Architecture</h2>', $sanitized);
        $this->assertStringContainsString('<strong>Laravel</strong>', $sanitized);
        $this->assertStringContainsString('<em>PHP</em>', $sanitized);
        $this->assertStringContainsString('<ul><li>Fast</li><li>Reliable</li></ul>', $sanitized);
        $this->assertStringContainsString('href="https://acceleratelab.id"', $sanitized);
        $this->assertStringContainsString('src="/storage/articles/cover.webp"', $sanitized);
    }

    #[Test]
    public function it_strips_script_tags_event_handlers_and_dangerous_elements(): void
    {
        $input = '<p onclick="alert(1)">Hello</p><script>alert("xss")</script><style>body{display:none}</style><iframe src="https://evil.test"></iframe><svg onload="alert(2)"><circle r="10"/></svg><img src="/img/a.png" onerror="alert(3)">';

        $sanitized = HtmlSanitizer::sanitize($input);

        $this->assertStringContainsString('<p>Hello</p>', $sanitized);
        $this->assertStringNotContainsString('<script', $sanitized);
        $this->assertStringNotContainsString('alert(', $sanitized);
        $this->assertStringNotContainsString('<style', $sanitized);
        $this->assertStringNotContainsString('<iframe', $sanitized);
        $this->assertStringNotContainsString('<svg', $sanitized);
        $this->assertStringNotContainsString('onclick', $sanitized);
        $this->assertStringNotContainsString('onload', $sanitized);
        $this->assertStringNotContainsString('onerror', $sanitized);
    }

    #[Test]
    public function it_blocks_javascript_and_data_uri_schemes_in_links_and_images(): void
    {
        $input = '<a href="javascript:alert(1)">Click</a><a href="  JaVaScRiPt:alert(2)">Click2</a><img src="data:text/html,<script>alert(3)</script>">';

        $sanitized = HtmlSanitizer::sanitize($input);

        $this->assertStringNotContainsString('javascript:', strtolower($sanitized));
        $this->assertStringNotContainsString('data:text/html', strtolower($sanitized));
        $this->assertStringContainsString('Click', $sanitized);
    }

    #[Test]
    public function it_enforces_rel_noopener_noreferrer_on_blank_target_links(): void
    {
        $input = '<a href="https://example.com" target="_blank">External</a>';

        $sanitized = HtmlSanitizer::sanitize($input);

        $this->assertStringContainsString('target="_blank"', $sanitized);
        $this->assertStringContainsString('noopener', $sanitized);
        $this->assertStringContainsString('noreferrer', $sanitized);
    }

    #[Test]
    public function it_returns_empty_string_for_null_or_blank_input(): void
    {
        $this->assertSame('', HtmlSanitizer::sanitize(null));
        $this->assertSame('', HtmlSanitizer::sanitize('   '));
    }
}
