<?php

use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\DemoController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ProjectController;
use App\Http\Controllers\Frontend\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/demos/{slug}', [DemoController::class, 'showcase'])->name('demos.showcase');
Route::get('/demos/{slug}/preview', [DemoController::class, 'preview'])->name('demos.preview');
Route::post('/demos/{slug}/verify', [DemoController::class, 'verifyPasscode'])->middleware('throttle:5,1')->name('demos.verify');

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/services/{service:slug}', [PageController::class, 'service'])->name('service');
Route::get('/case-studies', [ProjectController::class, 'index'])->name('case-studies');
Route::get('/case-studies/{project:slug}', [ProjectController::class, 'show'])->name('project');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{article:slug}', [BlogController::class, 'show'])->name('article');
Route::get('/careers', [PageController::class, 'careers'])->name('careers');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
        cookie()->queue('accelerate_locale', $locale, 60 * 24 * 365);
    }
    return redirect()->back();
})->name('lang.switch');

Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

Route::get('/the-lab', fn () => redirect('/blog', 301));
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-of-service', [PageController::class, 'termsOfService'])->name('terms-of-service');

Route::get('/robots.txt', [\App\Http\Controllers\Frontend\RobotsController::class, 'index']);

// Fallback route to serve storage files without symlinks (secured against path traversal)
Route::get('/storage/{path}', function (string $path) {
    if (str_contains($path, '..')) {
        abort(403);
    }

    $basePath = storage_path('app/public');
    $realBasePath = realpath($basePath);

    if ($realBasePath === false) {
        abort(404);
    }

    $normalizedPath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($path, '/\\'));
    $filePath = $realBasePath . DIRECTORY_SEPARATOR . $normalizedPath;
    $realPath = realpath($filePath);

    if ($realPath === false) {
        abort(404);
    }

    if (!str_starts_with($realPath, $realBasePath . DIRECTORY_SEPARATOR)) {
        abort(403);
    }

    if (!is_file($realPath)) {
        abort(404);
    }

    $headers = [
        'X-Content-Type-Options' => 'nosniff',
    ];

    if (strtolower(pathinfo($realPath, PATHINFO_EXTENSION)) === 'svg') {
        $filename = basename($realPath);
        $headers['Content-Disposition'] = 'attachment; filename="' . $filename . '"';
        $headers['Content-Security-Policy'] = 'sandbox';
    }

    return response()->file($realPath, $headers);
})->where('path', '.*');


