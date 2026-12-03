<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicesAndPortfolioRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_and_custom_service_pages_eliminate_slop_and_preserve_clean_hierarchy(): void
    {
        $customSlugs = [
            'web-application-development' => 'Web Application Development',
            'cloud-architecture' => 'Cloud Architecture',
            'mobile-app-development' => 'Mobile App Development',
            'ui-ux-design' => 'UI/UX Design',
        ];

        foreach ($customSlugs as $slug => $title) {
            Service::factory()->create([
                'title' => $title,
                'slug' => $slug,
                'category' => $slug === 'ui-ux-design' ? 'strategy' : 'development',
                'has_custom_page' => true,
            ]);
        }

        $generic = Service::factory()->create([
            'title' => 'Systems Advisory',
            'slug' => 'systems-advisory',
            'category' => 'strategy',
            'has_custom_page' => false,
        ]);

        $routes = [
            '/services',
            '/services/web-application-development',
            '/services/cloud-architecture',
            '/services/mobile-app-development',
            '/services/ui-ux-design',
            '/services/' . $generic->slug,
        ];

        $forbiddenPatterns = [
            '✦',
            '01 //',
            '02 //',
            '03 //',
            'text-[10px]',
            'text-[11px]',
            'bg-clip-text text-transparent',
            'backdrop-blur-xl',
            'class="text-2"',
            'btn-wrap',
            'pt-32 lg:pt-40',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $html = $response->getContent();

            $this->assertSame(1, substr_count($html, '<main'), "Duplicate <main> on {$route}");
            $this->assertSame(1, preg_match_all('/<h1\b/', $html), "Expected single <h1> on {$route}");
            $this->assertStringContainsString('btn-editorial', $html, "Missing editorial button on {$route}");
            $this->assertStringContainsString('wa.me/', $html, "Missing WhatsApp link on {$route}");

            foreach ($forbiddenPatterns as $pattern) {
                $this->assertStringNotContainsString($pattern, $html, "Forbidden pattern [{$pattern}] found on {$route}");
            }
        }
    }

    public function test_case_studies_index_and_detail_enforce_english_prose_honest_stats_and_safe_media(): void
    {
        $project = Project::factory()->create([
            'title' => 'Sovereign Supply Ledger',
            'slug' => 'sovereign-supply-ledger',
            'client' => 'PT Agritech Makmur',
            'industry' => 'Supply Chain',
            'image_path' => 'projects/missing-artifact.png',
            'stats' => [],
            'challenge' => '<p>Manual reconciliation delayed warehouse dispatch.</p>',
            'solution' => '<p>Unified operational ledger with audit logs.</p>',
            'is_featured' => true,
        ]);

        // Index
        $indexResponse = $this->get('/case-studies');
        $indexResponse->assertStatus(200);
        $indexHtml = $indexResponse->getContent();

        $this->assertSame(1, substr_count($indexHtml, '<main'));
        $this->assertStringNotContainsString('/storage/projects/missing-artifact.png', $indexHtml);
        $this->assertStringNotContainsString('class="text-2"', $indexHtml);
        $this->assertStringNotContainsString('01 //', $indexHtml);
        $this->assertStringNotContainsString('backdrop-blur-xl', $indexHtml);

        // Detail
        $detailResponse = $this->get('/case-studies/' . $project->slug);
        $detailResponse->assertStatus(200);
        $detailHtml = $detailResponse->getContent();

        $this->assertSame(1, substr_count($detailHtml, '<main'));
        $this->assertStringContainsString('Project Overview &amp; Context', $detailHtml);
        $this->assertStringContainsString('Business &amp; Technical Challenge', $detailHtml);
        $this->assertStringContainsString('Engineering Solution', $detailHtml);
        $this->assertStringNotContainsString('Tentang Proyek &amp; Konteks', $detailHtml);
        $this->assertStringNotContainsString('Tantangan Bisnis &amp; Teknis', $detailHtml);
        $this->assertStringNotContainsString('Solusi Rekayasa', $detailHtml);
        $this->assertStringNotContainsString('/storage/projects/missing-artifact.png', $detailHtml);

        // Zero hardcoded fallback metrics when stats array is empty
        $this->assertStringNotContainsString('4.2x', $detailHtml);
        $this->assertStringNotContainsString('&lt;120ms', $detailHtml);
    }

    public function test_case_studies_empty_state_avoids_mobile_col_span_two_breakout(): void
    {
        Project::query()->delete();

        $response = $this->get('/case-studies');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringNotContainsString('class="col-span-2', $html);
    }
}
