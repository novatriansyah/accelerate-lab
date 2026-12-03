<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\MediaUrl;
use App\Support\StudioContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaAndStudioContextTest extends TestCase
{
    use RefreshDatabase;

    public function test_missing_storage_file_returns_404_not_403(): void
    {
        $response = $this->get('/storage/projects/non-existent-preview.png');
        $response->assertStatus(404);
    }

    public function test_storage_path_traversal_is_blocked_with_403(): void
    {
        $response = $this->get('/storage/projects/..%2F..%2Fcomposer.json');
        $response->assertStatus(403);
    }

    public function test_media_url_resolves_live_storage_when_present_and_fallback_when_missing(): void
    {
        Storage::fake('public');

        $this->assertNull(MediaUrl::resolve(null));
        $this->assertNull(MediaUrl::resolve('projects/missing.png'));
        $this->assertSame(
            asset('images/pages/webapp-saas-analytics.jpg'),
            MediaUrl::resolve('projects/missing.png', 'images/pages/webapp-saas-analytics.jpg')
        );

        Storage::disk('public')->put('projects/live-shot.png', 'png-bytes');

        $this->assertTrue(MediaUrl::exists('projects/live-shot.png'));
        $this->assertSame(
            asset('storage/projects/live-shot.png'),
            MediaUrl::resolve('projects/live-shot.png', 'images/pages/webapp-saas-analytics.jpg')
        );
    }

    public function test_studio_context_returns_unified_seeder_defaults_and_respects_overrides(): void
    {
        $defaults = StudioContext::fromSettings(collect());

        $this->assertSame('PT Akselerasi Digital Mandiri', $defaults['legal_name']);
        $this->assertSame('nova@acceleratelab.id', $defaults['email']);
        $this->assertSame('+62 877 2131 2985', $defaults['phone_display']);
        $this->assertSame('6287721312985', $defaults['whatsapp_digits']);
        $this->assertSame('Greater Area Jakarta Raya, Indonesia', $defaults['city']);
        $this->assertStringStartsWith('https://wa.me/6287721312985?text=', $defaults['whatsapp_url']('Hello Accelerate Lab'));

        SiteSetting::updateOrCreate(['key' => 'contact_whatsapp'], ['value' => '+62 811-2233-4455', 'group' => 'contact', 'is_display' => true]);
        SiteSetting::updateOrCreate(['key' => 'contact_email'], ['value' => 'hello@acceleratelab.id', 'group' => 'contact', 'is_display' => true]);
        SiteSetting::updateOrCreate(['key' => 'registered_city'], ['value' => 'South Jakarta, Indonesia', 'group' => 'general', 'is_display' => true]);

        $settings = SiteSetting::where('is_display', true)->pluck('value', 'key');
        $overridden = StudioContext::fromSettings($settings);

        $this->assertSame('hello@acceleratelab.id', $overridden['email']);
        $this->assertSame('+62 811-2233-4455', $overridden['phone_display']);
        $this->assertSame('6281122334455', $overridden['whatsapp_digits']);
        $this->assertSame('South Jakarta, Indonesia', $overridden['city']);
    }

    public function test_project_and_article_og_image_falls_back_to_og_cover_when_storage_file_missing(): void
    {
        Storage::fake('public');

        $project = Project::create([
            'title' => 'Missing Media Project',
            'slug' => 'missing-media-project',
            'client' => 'PT Uji Media',
            'description' => 'Project testing safe media fallback.',
            'image_path' => 'projects/missing-cover.png',
        ]);

        $projectResponse = $this->get('/case-studies/' . $project->slug);
        $projectResponse->assertStatus(200);
        $projectResponse->assertSee('content="' . asset('images/og-cover.png') . '"', false);

        Storage::disk('public')->put('projects/live-cover.png', 'png-bytes');
        $project->update(['image_path' => 'projects/live-cover.png']);

        $liveProjectResponse = $this->get('/case-studies/' . $project->slug);
        $liveProjectResponse->assertStatus(200);
        $liveProjectResponse->assertSee('projects/live-cover.png', false);

        $author = User::factory()->create();
        $category = Category::create(['name' => 'Systems', 'slug' => 'systems']);
        $article = Article::create([
            'title' => 'Missing Article Cover',
            'slug' => 'missing-article-cover',
            'content' => '<p>Body</p>',
            'image_path' => 'articles/missing-art.png',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'published_at' => now()->subDay(),
        ]);

        $articleResponse = $this->get('/blog/' . $article->slug);
        $articleResponse->assertStatus(200);
        $articleResponse->assertSee('content="' . asset('images/og-cover.png') . '"', false);
    }
}
