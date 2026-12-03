<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\HomepageStat;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalMotionEngineAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_and_research_pages_render_cleanly_without_em_dashes_or_custom_cursor(): void
    {
        HomepageStat::create([
            'value' => '99.9',
            'unit' => '%',
            'label' => 'Uptime Guarantee',
            'section' => 'hero',
            'sort_order' => 1,
        ]);

        foreach (['/about', '/careers'] as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $response->assertDontSee('—', false);
            $response->assertDontSee('–', false);
            $response->assertDontSee('cb-cursor', false);
        }

        $labResponse = $this->get('/the-lab');
        $labResponse->assertStatus(301);
        $labResponse->assertRedirect('/blog');
    }

    public function test_services_overview_and_blueprint_pages_render_cleanly(): void
    {
        $services = [
            'web-application-development' => 'Web Application Development',
            'cloud-architecture' => 'Cloud Architecture & DevOps',
            'mobile-app-development' => 'Mobile App Development',
            'ui-ux-design' => 'UI/UX Product Design',
        ];

        foreach ($services as $slug => $title) {
            Service::create([
                'title' => $title,
                'slug' => $slug,
                'short_description' => 'Test description for ' . $title,
                'content' => '<p>Detailed content</p>',
                'has_custom_page' => true,
                'category' => 'development',
                'sort_order' => 1,
            ]);
        }

        $routes = array_merge(['/services'], array_map(fn ($slug) => '/services/' . $slug, array_keys($services)));

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $response->assertDontSee('—', false);
            $response->assertDontSee('–', false);
            $response->assertDontSee('cb-cursor', false);
        }
    }

    public function test_portfolio_and_blog_pages_render_cleanly(): void
    {
        $project = Project::create([
            'title' => 'Enterprise Cloud Migration Platform',
            'slug' => 'enterprise-cloud-migration',
            'client' => 'Global Logistics Inc',
            'industry' => 'Logistics & Supply Chain',
            'description' => 'Real-time telemetry and microservices architecture at enterprise scale.',
            'challenge' => '<p>Legacy monolith systems faced synchronization bottlenecks.</p>',
            'solution' => '<p>Engineered zero-downtime distributed cloud architecture.</p>',
            'technology_tags' => ['Kubernetes', 'Go', 'PostgreSQL'],
            'stats' => [
                ['value' => '99.99%', 'label' => 'Service Availability'],
                ['value' => '4.2x', 'label' => 'Throughput Scale'],
            ],
            'is_featured' => true,
        ]);

        $category = Category::create([
            'name' => 'Architecture',
            'slug' => 'architecture',
        ]);

        $author = User::factory()->create([
            'name' => 'Nova Triansyah Azis',
        ]);

        $article = Article::create([
            'title' => 'Engineering High Concurrency Distributed Architectures',
            'slug' => 'engineering-high-concurrency-architectures',
            'content' => '<p>Practical benchmarks from our production engagements.</p>',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'is_featured' => true,
            'published_at' => now(),
        ]);

        foreach (['/case-studies', '/case-studies/' . $project->slug, '/blog', '/blog/' . $article->slug] as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $response->assertDontSee('—', false);
            $response->assertDontSee('–', false);
            $response->assertDontSee('cb-cursor', false);
        }
    }
}
