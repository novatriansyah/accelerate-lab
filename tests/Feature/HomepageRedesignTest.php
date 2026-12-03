<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_eliminates_slop_patterns_and_typo_in_editorial_layout(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();

        // Editorial purity checks
        $this->assertStringNotContainsString('01 //', $html);
        $this->assertStringNotContainsString('02 //', $html);
        $this->assertStringNotContainsString('03 //', $html);
        $this->assertStringNotContainsString('05 //', $html);
        $this->assertStringNotContainsString('bg-clip-text text-transparent', $html);
        $this->assertStringNotContainsString('backdrop-blur-xl', $html);
        $this->assertStringNotContainsString('class="text-2"', $html);
        $this->assertStringNotContainsString('text-[10px]', $html);
        $this->assertStringNotContainsString('text-[11px]', $html);
        $this->assertStringNotContainsString('t-counter', $html);
        $this->assertStringNotContainsString('High-Concurrence Workloads', $html);

        // Fixed spelling & accessible controls
        $this->assertStringContainsString('High-Concurrency Workloads', $html);
        $this->assertStringContainsString('role="tablist"', $html);
        $this->assertStringContainsString('role="tab"', $html);
        $this->assertStringContainsString('role="tabpanel"', $html);
        $this->assertStringContainsString('aria-selected', $html);
        $this->assertStringContainsString('btn-editorial btn-editorial-primary', $html);
        $this->assertStringContainsString('wa.me/', $html);
    }

    public function test_homepage_renders_accessible_heading_hierarchy_and_safe_project_media(): void
    {
        Service::factory()->create([
            'title' => 'Systems Integration',
            'slug' => 'systems-integration',
            'category' => 'development',
            'sort_order' => 1,
        ]);

        Project::factory()->create([
            'title' => 'Field Telemetry Ledger',
            'slug' => 'field-telemetry-ledger',
            'client' => 'PT Nusantara Agro',
            'industry' => 'AgriTech',
            'image_path' => 'projects/missing-file.png',
            'is_featured' => true,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();

        // Single H1 and no broken unverified storage URL when missing on disk
        $this->assertSame(1, preg_match_all('/<h1\b/', $html));
        $this->assertStringNotContainsString('/storage/projects/missing-file.png', $html);
        $this->assertStringContainsString('Field Telemetry Ledger', $html);
        $this->assertStringContainsString('Systems Integration', $html);
    }

    public function test_homepage_empty_state_does_not_force_col_span_two_breakout_on_mobile(): void
    {
        Project::query()->delete();

        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringNotContainsString('class="col-span-2', $html);
    }
}
