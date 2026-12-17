@extends('frontend.components.layout', [
    'title' => ($article->title ?? 'Article') . ' - Accelerate Lab',
    'description' => \Illuminate\Support\Str::limit(strip_tags($article->content ?? ''), 160),
    'ogType' => 'article',
    'ogImage' => !empty($ogImage) ? $ogImage : \App\Support\MediaUrl::resolve($article->image_path, 'images/og-cover.png'),
])

@php
    $articleImg = \App\Support\MediaUrl::resolve($article->image_path);
@endphp

@push('schema')
<script type="application/ld+json">
{
    "{{ '@' }}context": "https://schema.org",
    "{{ '@' }}type": "BlogPosting",
    "headline": {!! json_encode($article->title) !!},
    "description": {!! json_encode(\Illuminate\Support\Str::limit(strip_tags($article->content ?? ''), 160)) !!},
    "image": {!! json_encode(\App\Support\MediaUrl::resolve($article->image_path, 'images/logo.webp')) !!},
    "datePublished": "{{ $article->published_at?->toIso8601String() }}",
    "dateModified": "{{ $article->updated_at?->toIso8601String() }}",
    "author": {
        "{{ '@' }}type": "Person",
        "name": {!! json_encode($article->author?->name ?? 'Nova Triansyah Azis') !!}
    },
    "publisher": {
        "{{ '@' }}type": "Organization",
        "name": "Accelerate Lab",
        "logo": {
            "{{ '@' }}type": "ImageObject",
            "url": "{{ asset('images/logo.webp') }}"
        }
    },
    "mainEntityOfPage": {
        "{{ '@' }}type": "WebPage",
        "{{ '@' }}id": "{{ url('/blog/' . $article->slug) }}"
    }
}
</script>
<script type="application/ld+json">
{
    "{{ '@' }}context": "https://schema.org",
    "{{ '@' }}type": "BreadcrumbList",
    "itemListElement": [
        {
            "{{ '@' }}type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "{{ url('/') }}"
        },
        {
            "{{ '@' }}type": "ListItem",
            "position": 2,
            "name": "Blog",
            "item": "{{ url('/blog') }}"
        },
        {
            "{{ '@' }}type": "ListItem",
            "position": 3,
            "name": {!! json_encode($article->title) !!},
            "item": "{{ url('/blog/' . $article->slug) }}"
        }
    ]
}
</script>
@endpush

@section('content')

<article class="pt-10 pb-16 md:pt-14 md:pb-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-mono text-[var(--color-ink-muted)] mb-6">
            <a href="{{ route('blog') }}" class="min-h-[44px] inline-flex items-center gap-1.5 hover:text-[var(--color-accent-text)] transition-colors">
                <x-app-icon name="arrow-left" class="w-3.5 h-3.5" />
                <span>Back to All Articles</span>
            </a>
            <span aria-hidden="true">/</span>
            <span class="px-2.5 py-1 rounded-[var(--radius-control)] bg-[var(--color-accent-soft)] text-[var(--color-accent-text)] font-semibold">
                {{ $article->category->name ?? 'Uncategorized' }}
            </span>
        </nav>

        <header>
            <h1 class="font-display text-3xl sm:text-5xl font-bold tracking-[-0.03em] leading-[1.12] text-[var(--color-ink)] mb-6">
                {{ $article->title }}
            </h1>

            <div class="flex flex-wrap items-center justify-between gap-4 pb-6 mb-8 border-b border-[var(--color-rule)]">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-full bg-[var(--color-accent-soft)] border border-[var(--color-rule)] flex items-center justify-center font-mono text-sm font-bold text-[var(--color-accent-text)]">
                        {{ substr($article->author?->name ?? 'A', 0, 1) }}
                    </span>
                    <div>
                        <p class="font-display text-sm font-bold text-[var(--color-ink)]">
                            {{ $article->author?->name ?? 'Accelerate Lab Engineering' }}
                        </p>
                        <p class="font-mono text-xs text-[var(--color-ink-muted)]">
                            {{ $article->published_at ? $article->published_at->format('F d, Y') : now()->format('F d, Y') }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 font-mono text-xs text-[var(--color-ink-muted)]">
                    <x-app-icon name="schedule" class="w-4 h-4 text-[var(--color-accent-text)]" />
                    <span>{{ max(1, (int) round(str_word_count(strip_tags($article->content ?? '')) / 200)) }} min read</span>
                </div>
            </div>
        </header>

        @if($articleImg)
            <div class="surface-panel overflow-hidden mb-10 aspect-[16/9]">
                <img src="{{ $articleImg }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="prose prose-lg dark:prose-invert max-w-none text-[var(--color-ink)] leading-relaxed space-y-6">
            {!! \App\Support\HtmlSanitizer::sanitize($article->content) !!}
        </div>

        <div class="mt-14 pt-8 border-t border-[var(--color-rule)] flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('blog') }}" class="btn-editorial btn-editorial-outline">
                <x-app-icon name="arrow-left" class="w-4 h-4" />
                <span>Return to Blog</span>
            </a>

            <a href="{{ route('contact') }}" class="btn-editorial btn-editorial-primary">
                <span>Discuss Project Architecture</span>
                <x-app-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </div>
</article>

@endsection
