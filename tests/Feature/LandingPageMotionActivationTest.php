<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageMotionActivationTest extends TestCase
{
    use RefreshDatabase;

    public function test_js_motion_engine_is_visible_by_default_and_respects_reduced_motion(): void
    {
        $appJs = file_get_contents(resource_path('js/app.js'));

        $this->assertStringContainsString('prefers-reduced-motion: reduce', $appJs);
        $this->assertStringContainsString('IntersectionObserver', $appJs);
        $this->assertStringNotContainsString('gsap.fromTo', $appJs);
        $this->assertStringNotContainsString('.t-counter', $appJs);
    }
}
