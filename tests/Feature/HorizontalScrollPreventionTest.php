<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Strict TDD test enforcing horizontal scroll prevention and
 * zero dead custom cursor overhead on frontend pages.
 */
class HorizontalScrollPreventionTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_prevents_horizontal_overflow_via_body_classes_and_css(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $content = $response->getContent();
        $this->assertMatchesRegularExpression('/<body[^>]*class="[^"]*overflow-x-clip[^"]*"/', $content, 'Body tag must contain overflow-x-clip class to prevent horizontal scrollbars.');

        $appCss = file_get_contents(resource_path('css/app.css'));
        $this->assertStringContainsString('overflow-x: clip;', $appCss, 'app.css must enforce overflow-x: clip on html/body.');
    }

    public function test_layout_and_js_contain_zero_custom_magnetic_cursor_overhead(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $response->assertDontSee('cb-cursor', false);
        $this->assertFileDoesNotExist(resource_path('js/magnetic-cursor.js'));
    }
}
