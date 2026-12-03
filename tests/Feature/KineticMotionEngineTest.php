<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KineticMotionEngineTest extends TestCase
{
    use RefreshDatabase;

    public function test_dead_magnetic_cursor_is_removed_and_motion_engine_honors_reduced_motion(): void
    {
        $this->assertFileDoesNotExist(resource_path('js/magnetic-cursor.js'));

        $appJs = file_get_contents(resource_path('js/app.js'));
        $this->assertStringNotContainsString('magnetic-cursor', $appJs);
        $this->assertStringContainsString('prefers-reduced-motion: reduce', $appJs);
        $this->assertStringNotContainsString('opacity: 0', $appJs);
        $this->assertStringContainsString('window.toggleTheme', $appJs);
    }
}
