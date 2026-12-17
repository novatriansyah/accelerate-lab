<?php

namespace Tests\Feature;

use App\Filament\Exports\LeadExporter;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\ProjectResource;
use App\Filament\Resources\ServiceResource;
use App\Filament\Resources\TeamMemberResource;
use App\Filament\Resources\TestimonialResource;
use App\Models\Article;
use App\Models\Demo;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function demo_passcode_is_hashed_in_database_and_hidden_from_serialization(): void
    {
        $demo = Demo::factory()->protected('secret2026')->create([
            'slug' => 'hashed-demo',
        ]);

        $raw = $demo->getRawOriginal('access_passcode');
        $this->assertNotSame('secret2026', $raw);
        $this->assertTrue(Hash::check('secret2026', $raw));
        $this->assertTrue($demo->verifyPasscode('secret2026'));
        $this->assertFalse($demo->verifyPasscode('wrong'));
        $this->assertArrayNotHasKey('access_passcode', $demo->toArray());
    }

    #[Test]
    public function demo_verify_endpoint_is_rate_limited(): void
    {
        $demo = Demo::factory()->protected('secret2026')->create([
            'slug' => 'rate-limited-demo',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $response = $this->post('/demos/' . $demo->slug . '/verify', [
                'passcode' => 'wrong-attempt',
            ]);
            $response->assertStatus(302);
        }

        $blocked = $this->post('/demos/' . $demo->slug . '/verify', [
            'passcode' => 'wrong-attempt',
        ]);
        $blocked->assertStatus(429);
    }

    #[Test]
    public function demo_preview_response_includes_sandbox_csp_and_showcase_iframe_has_sandbox(): void
    {
        $demo = Demo::factory()->create([
            'slug' => 'sandboxed-demo',
            'html_content' => '<!DOCTYPE html><html><body><h1>Demo</h1></body></html>',
        ]);

        $showcase = $this->get('/demos/' . $demo->slug);
        $showcase->assertStatus(200);
        $showcase->assertSee('sandbox="allow-scripts allow-forms allow-popups"', false);

        $preview = $this->get('/demos/' . $demo->slug . '/preview');
        $preview->assertStatus(200);
        $csp = (string) $preview->headers->get('Content-Security-Policy');
        $this->assertStringContainsString('sandbox', $csp);
        $this->assertStringNotContainsString('allow-same-origin', $csp);
    }

    #[Test]
    public function article_project_and_service_pages_sanitize_xss_payloads_on_render(): void
    {
        $article = Article::factory()->create([
            'slug' => 'xss-article',
            'content' => '<p>Safe Article</p><script>alert(1)</script><img src="/ok.jpg" onerror="alert(2)">',
        ]);

        $project = Project::factory()->create([
            'slug' => 'xss-project',
            'description' => '<p>Safe Desc</p><script>alert(3)</script>',
            'challenge' => '<p>Safe Challenge</p><iframe src="https://evil.test"></iframe>',
            'solution' => '<p onclick="alert(4)">Safe Solution</p>',
        ]);

        $service = Service::factory()->create([
            'slug' => 'custom-xss-service',
            'has_custom_page' => false,
            'content' => '<p>Safe Service</p><script>alert(5)</script>',
        ]);

        $articleRes = $this->get('/blog/' . $article->slug);
        $articleRes->assertStatus(200);
        $articleRes->assertSee('Safe Article');
        $articleRes->assertDontSee('<script>alert(1)</script>', false);
        $articleRes->assertDontSee('onerror=', false);

        $projectRes = $this->get('/case-studies/' . $project->slug);
        $projectRes->assertStatus(200);
        $projectRes->assertSee('Safe Desc');
        $projectRes->assertDontSee('<script>alert(3)</script>', false);
        $projectRes->assertDontSee('<iframe', false);
        $projectRes->assertDontSee('onclick="alert(4)"', false);

        $serviceRes = $this->get('/services/' . $service->slug);
        $serviceRes->assertStatus(200);
        $serviceRes->assertSee('Safe Service');
        $serviceRes->assertDontSee('<script>alert(5)</script>', false);
    }

    #[Test]
    public function turnstile_validation_fails_closed_when_cloudflare_verification_errors(): void
    {
        config(['services.turnstile.secret_key' => 'test-secret-key']);

        Http::fake(function () {
            throw new ConnectionException('Connection timed out');
        });

        $response = $this->post('/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'message' => 'Testing fail-closed turnstile.',
            'cf-turnstile-response' => 'dummy-token',
        ]);

        $response->assertSessionHasErrors('cf-turnstile-response');
        $this->assertSame(0, Lead::count());
    }

    #[Test]
    public function filament_upload_resources_do_not_accept_svg_and_storage_fallback_hardens_svg(): void
    {
        $resourceFiles = [
            app_path('Filament/Resources/ArticleResource.php'),
            app_path('Filament/Resources/ProjectResource.php'),
            app_path('Filament/Resources/ServiceResource.php'),
            app_path('Filament/Resources/TeamMemberResource.php'),
            app_path('Filament/Resources/TestimonialResource.php'),
        ];

        foreach ($resourceFiles as $file) {
            $contents = file_get_contents($file);
            $this->assertStringNotContainsString('image/svg+xml', $contents, "SVG upload should be disallowed in {$file}");
        }

        $svgDir = storage_path('app/public/security-test');
        if (! is_dir($svgDir)) {
            mkdir($svgDir, 0755, true);
        }
        $svgFile = $svgDir . DIRECTORY_SEPARATOR . 'evil.svg';
        file_put_contents($svgFile, '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');

        try {
            $response = $this->get('/storage/security-test/evil.svg');
            $response->assertStatus(200);
            $disposition = (string) $response->headers->get('Content-Disposition');
            $this->assertStringContainsString('attachment', $disposition);
            $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'));
        } finally {
            @unlink($svgFile);
            @rmdir($svgDir);
        }
    }

    #[Test]
    public function unverified_user_cannot_access_filament_panel_while_verified_user_can(): void
    {
        $panel = Filament::getPanel('admin');

        $unverified = User::factory()->unverified()->create();
        $verified = User::factory()->create();

        $this->assertFalse($unverified->canAccessPanel($panel));
        $this->assertTrue($verified->canAccessPanel($panel));
    }

    #[Test]
    public function lead_exporter_neutralizes_csv_formula_injection_across_text_columns(): void
    {
        $this->assertSame("'=CMD()", LeadExporter::sanitizeSpreadsheetValue('=CMD()'));
        $this->assertSame("'+1+1", LeadExporter::sanitizeSpreadsheetValue('+1+1'));
        $this->assertSame("'-1+1", LeadExporter::sanitizeSpreadsheetValue('-1+1'));
        $this->assertSame("'@SUM(A1)", LeadExporter::sanitizeSpreadsheetValue('@SUM(A1)'));
        $this->assertSame("Normal Lead", LeadExporter::sanitizeSpreadsheetValue('Normal Lead'));
        $this->assertSame('', LeadExporter::sanitizeSpreadsheetValue(null));
    }

    #[Test]
    public function security_headers_middleware_sets_hardened_headers(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-XSS-Protection', '0');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
        $this->assertStringContainsString("base-uri 'self'", $csp);
    }
}
