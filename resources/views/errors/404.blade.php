@extends('frontend.components.layout', [
    'title' => '404 - Page Not Found | Accelerate Lab',
    'description' => 'The requested page could not be found on Accelerate Lab.'
])

@section('content')

<section class="py-20 md:py-28">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="surface-panel p-8 sm:p-12 text-center">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)] mb-4">
                Status 404
            </p>

            <h1 class="font-display text-4xl sm:text-5xl font-bold tracking-[-0.03em] text-[var(--color-ink)] mb-4">
                Page Not Found
            </h1>

            <p class="text-sm sm:text-base text-[var(--color-ink-muted)] max-w-md mx-auto leading-relaxed mb-8">
                The page or case study link you requested may have moved or does not exist. You can return to the studio home or reach our engineering team directly.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('home') }}" class="btn-editorial btn-editorial-primary">
                    <span>Return Home</span>
                    <x-app-icon name="arrow-right" class="w-4 h-4" />
                </a>
                <a href="{{ route('contact') }}" class="btn-editorial btn-editorial-outline">
                    <span>Contact Studio</span>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
