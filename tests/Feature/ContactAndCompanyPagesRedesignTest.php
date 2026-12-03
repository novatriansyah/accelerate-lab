<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactAndCompanyPagesRedesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_supporting_pages_enforce_editorial_purity_and_single_main(): void
    {
        $category = Category::create(['name' => 'Engineering', 'slug' => 'engineering']);
        $author = User::factory()->create(['name' => 'Nova Triansyah Azis']);
        $article = Article::create([
            'title' => 'Designing Deterministic Systems',
            'slug' => 'designing-deterministic-systems',
            'content' => '<p>Engineering clarity in production.</p>',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'is_featured' => true,
            'published_at' => now()->subDay(),
        ]);

        TeamMember::create([
            'name' => 'Nova Triansyah Azis',
            'role' => 'Principal Systems Architect',
            'bio' => 'Leading architecture and production delivery.',
            'image_path' => 'team/missing-avatar.jpg',
            'linkedin_url' => 'https://linkedin.com/in/novatriansyah',
        ]);

        $routes = [
            '/contact',
            '/about',
            '/blog',
            '/blog/' . $article->slug,
            '/careers',
            '/privacy-policy',
            '/terms-of-service',
        ];

        $forbidden = [
            'pt-32 lg:pt-40',
            'animate-ping',
            'animate-pulse',
            'blur-3xl',
            'bg-clip-text text-transparent',
            'class="text-2"',
            'btn-wrap',
            'text-[10px]',
            'text-[11px]',
            'bg-[#25D366]',
            'bg-[#0E1526]',
            '⚡',
            '🗓️',
            '☕',
            '/storage/team/missing-avatar.jpg',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $html = $response->getContent();

            $this->assertSame(1, substr_count($html, '<main'), "Expected single <main> on {$route}");
            $this->assertSame(1, preg_match_all('/<h1\b/', $html), "Expected single <h1> on {$route}");

            foreach ($forbidden as $pattern) {
                $this->assertStringNotContainsString($pattern, $html, "Forbidden pattern [{$pattern}] found on {$route}");
            }
        }

        // 404 page purity check
        $notFound = $this->get('/does-not-exist-404-audit');
        $notFound->assertStatus(404);
        $notFoundHtml = $notFound->getContent();
        $this->assertSame(1, substr_count($notFoundHtml, '<main'));
        $this->assertStringNotContainsString('CLUSTER_NODE', $notFoundHtml);
        $this->assertStringNotContainsString('ERR_404_ROUTE_NOT_FOUND', $notFoundHtml);
        $this->assertStringNotContainsString('bg-rose-500/80', $notFoundHtml);
        $this->assertStringContainsString('btn-editorial', $notFoundHtml);
    }

    public function test_contact_page_mounts_scoping_wizard_and_supports_prefill_and_accessible_errors(): void
    {
        Service::create([
            'title' => 'Cloud Architecture',
            'slug' => 'cloud-architecture',
            'category' => 'development',
            'sort_order' => 1,
        ]);

        // Prefill via query string & scoping wizard mount
        $response = $this->get('/contact?service=cloud-architecture');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('id="scoping-wizard"', $html);
        $this->assertStringContainsString('data-loading-submit', $html);
        $this->assertStringContainsString('option value="Cloud Architecture" selected', $html);

        // Old timeline preservation and ARIA invalid field binding after failed validation
        $invalid = $this->from('/contact')->followingRedirects()->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'timeline' => '3 - 6 Months',
            'message' => '',
        ]);

        $invalid->assertStatus(200);
        $errorHtml = $invalid->getContent();

        $this->assertStringContainsString('aria-invalid="true"', $errorHtml);
        $this->assertStringContainsString('id="error-name"', $errorHtml);
        $this->assertStringContainsString('id="error-email"', $errorHtml);
        $this->assertStringContainsString('option value="3 - 6 Months" selected', $errorHtml);
    }

    public function test_about_page_team_linkedin_links_have_accessible_labels(): void
    {
        TeamMember::create([
            'name' => 'Nova Triansyah Azis',
            'role' => 'Founder & Chief Architect',
            'bio' => 'Architecting reliable systems.',
            'linkedin_url' => 'https://linkedin.com/in/novatriansyah',
        ]);

        $response = $this->get('/about');
        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('aria-label="LinkedIn profile for Nova Triansyah Azis"', $html);
    }

    public function test_design_system_css_has_zero_legacy_rr_btn_text_white_override(): void
    {
        $css = file_get_contents(resource_path('css/design-system.css'));
        $this->assertStringNotContainsString('.rr-btn-primary.text-white', $css);
    }
}
