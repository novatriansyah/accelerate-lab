@extends('frontend.components.layout', [
    'title' => $title ?? 'Insights & Engineering Notes - Accelerate Lab',
    'description' => $description ?? 'Explore engineering dispatches, systems design notes, and operational retrospectives from Accelerate Lab.'
])

@section('content')

<section class="pt-10 pb-12 md:pt-14 md:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                Engineering Dispatches &amp; Field Notes
            </p>

            <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.25rem] font-bold tracking-[-0.03em] leading-[1.08] text-[var(--color-ink)] mt-3">
                Insights &amp; Architectural Notes
            </h1>

            <p class="text-base sm:text-lg text-[var(--color-ink-muted)] leading-relaxed mt-5">
                Practical knowledge, system benchmarks, and engineering retrospectives from active production engagements.
            </p>
        </div>
    </div>
</section>

@if(isset($featured) && $featured)
    @php
        $featuredImg = \App\Support\MediaUrl::resolve($featured->image_path);
    @endphp
    <section class="py-12 border-t border-[var(--color-rule)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <article class="surface-panel p-6 sm:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    @if($featuredImg)
                        <div class="lg:col-span-6 aspect-[16/10] rounded-[var(--radius-control)] border border-[var(--color-rule)] overflow-hidden bg-[var(--color-paper-2)]">
                            <img src="{{ $featuredImg }}" alt="{{ $featured->title }}" class="w-full h-full object-cover">
                        </div>
                    @endif

                    <div class="{{ $featuredImg ? 'lg:col-span-6' : 'lg:col-span-12' }} flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-3 text-xs font-mono mb-4">
                                <span class="text-[var(--color-accent-text)] uppercase font-semibold">
                                    {{ $featured->category?->name ?? 'Uncategorized' }}
                                </span>
                                <span class="text-[var(--color-ink-muted)]" aria-hidden="true">&middot;</span>
                                <span class="text-[var(--color-ink-muted)]">
                                    {{ $featured->published_at ? $featured->published_at->format('M d, Y') : now()->format('M d, Y') }}
                                </span>
                                @if($featured->author)
                                    <span class="text-[var(--color-ink-muted)]" aria-hidden="true">&middot;</span>
                                    <span class="text-[var(--color-ink-muted)]">by {{ $featured->author->name }}</span>
                                @endif
                            </div>

                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-[var(--color-ink)] mb-4">
                                <a href="{{ route('article', $featured->slug) }}" class="hover:text-[var(--color-accent-text)] transition-colors">
                                    {{ $featured->title }}
                                </a>
                            </h2>

                            <p class="text-sm sm:text-base text-[var(--color-ink-muted)] leading-relaxed mb-6">
                                {{ \Illuminate\Support\Str::limit(strip_tags($featured->content), 200) }}
                            </p>
                        </div>

                        <div>
                            <a href="{{ route('article', $featured->slug) }}" class="btn-editorial btn-editorial-primary">
                                <span>Read Complete Article</span>
                                <x-app-icon name="arrow-right" class="w-4 h-4" />
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </section>
@endif

<section class="py-12 md:py-16 border-t border-[var(--color-rule)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">Archive</p>
            <h2 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-[var(--color-ink)] mt-1">
                Latest Publications
            </h2>
        </div>

        @if(isset($latest) && $latest->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($latest as $article)
                    @php
                        $articleImg = \App\Support\MediaUrl::resolve($article->image_path);
                    @endphp
                    <article class="surface-panel overflow-hidden flex flex-col justify-between transition-colors hover:border-[var(--color-rule-strong)]">
                        <div>
                            @if($articleImg)
                                <div class="aspect-[16/10] border-b border-[var(--color-rule)] bg-[var(--color-paper-2)] overflow-hidden">
                                    <img src="{{ $articleImg }}" alt="{{ $article->title }}" loading="lazy" class="w-full h-full object-cover">
                                </div>
                            @endif

                            <div class="p-6">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-mono mb-3">
                                    <span class="text-[var(--color-accent-text)] font-semibold uppercase">
                                        {{ $article->category?->name ?? 'Uncategorized' }}
                                    </span>
                                    <span class="text-[var(--color-ink-muted)]">
                                        {{ $article->published_at ? $article->published_at->format('M d, Y') : now()->format('M d, Y') }}
                                    </span>
                                </div>

                                <h3 class="font-display text-lg font-bold text-[var(--color-ink)] leading-snug mb-3">
                                    <a href="{{ route('article', $article->slug) }}" class="hover:text-[var(--color-accent-text)] transition-colors">
                                        {{ $article->title }}
                                    </a>
                                </h3>

                                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 130) }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 pb-6 pt-4 border-t border-[var(--color-rule)]">
                            <a href="{{ route('article', $article->slug) }}" class="min-h-[44px] inline-flex items-center gap-2 text-sm font-semibold text-[var(--color-accent-text)] hover:underline underline-offset-4">
                                <span>Read Insight</span>
                                <x-app-icon name="arrow-right" class="w-4 h-4" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $latest->links() }}
            </div>
        @elseif(!isset($featured) || !$featured)
            <x-empty-state title="No Articles Published Yet" description="New engineering notes are currently being written. Check back soon." />
        @endif
    </div>
</section>

@endsection
