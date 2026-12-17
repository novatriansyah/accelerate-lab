@extends('frontend.components.layout', [
    'title' => $title ?? ($project->title . ' - Case Study | Accelerate Lab'),
    'description' => $description ?? ($project->description ?? 'Case study by Accelerate Lab.'),
    'ogImage' => !empty($ogImage) ? $ogImage : \App\Support\MediaUrl::resolve($project->image_path, 'images/og-cover.png'),
])

@push('schema')
<script type="application/ld+json">
{
    "{{ '@' }}context": "https://schema.org",
    "{{ '@' }}type": "CreativeWork",
    "name": {!! json_encode($project->title) !!},
    "headline": {!! json_encode($project->title) !!},
    "description": {!! json_encode($project->description ?? \Illuminate\Support\Str::limit(strip_tags($project->challenge ?? ''), 160)) !!},
    "creator": {
        "{{ '@' }}type": "Organization",
        "name": "Accelerate Lab"
    },
    "customer": {!! json_encode($project->client ?? 'Confidential Client') !!}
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
            "name": "Case Studies",
            "item": "{{ url('/case-studies') }}"
        },
        {
            "{{ '@' }}type": "ListItem",
            "position": 3,
            "name": {!! json_encode($project->title) !!},
            "item": "{{ url('/case-studies/' . $project->slug) }}"
        }
    ]
}
</script>
@endpush

@php
    $projectImg = \App\Support\MediaUrl::resolve($project->image_path);
@endphp

@section('content')

<section class="pt-10 pb-12 md:pt-14 md:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-mono text-[var(--color-ink-muted)] mb-6">
            <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center hover:text-[var(--color-accent-text)] transition-colors">Home</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('case-studies') }}" class="min-h-[44px] inline-flex items-center hover:text-[var(--color-accent-text)] transition-colors">Case Studies</a>
            <span aria-hidden="true">/</span>
            <span class="text-[var(--color-accent-text)]" aria-current="page">{{ $project->title }}</span>
        </nav>

        <div class="max-w-4xl">
            <div class="flex flex-wrap items-center gap-3 text-xs font-mono mb-3">
                <span class="text-[var(--color-accent-text)] uppercase tracking-wider">
                    {{ $project->industry ?? 'Digital System' }}
                </span>
                @if($project->client)
                    <span class="text-[var(--color-ink-muted)]" aria-hidden="true">&middot;</span>
                    <span class="text-[var(--color-ink-muted)]">
                        {{ $project->client }}
                    </span>
                @endif
            </div>

            <h1 class="font-display text-4xl sm:text-5xl font-bold tracking-[-0.03em] leading-[1.08] text-[var(--color-ink)]">
                {{ $project->title }}
            </h1>
        </div>

        @if($projectImg)
            <div class="mt-8 surface-panel overflow-hidden aspect-[16/9] max-h-[520px]">
                <img src="{{ $projectImg }}"
                     alt="{{ $project->title }} - {{ $project->client }}"
                     class="w-full h-full object-cover">
            </div>
        @endif
    </div>
</section>

<section class="py-12 md:py-16 border-t border-[var(--color-rule)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 space-y-10">
                <div>
                    <h2 class="font-display text-2xl font-bold text-[var(--color-ink)] mb-4">
                        Project Overview &amp; Context
                    </h2>
                    <div class="prose prose-slate dark:prose-invert max-w-none text-[var(--color-ink-muted)] leading-relaxed">
                        {!! \App\Support\HtmlSanitizer::sanitize($project->description) !!}
                    </div>
                </div>

                @if(!empty($project->challenge))
                    <div class="pt-8 border-t border-[var(--color-rule)]">
                        <h2 class="font-display text-2xl font-bold text-[var(--color-ink)] mb-4">
                            Business &amp; Technical Challenge
                        </h2>
                        <div class="prose prose-slate dark:prose-invert max-w-none text-[var(--color-ink-muted)] leading-relaxed">
                            {!! \App\Support\HtmlSanitizer::sanitize($project->challenge) !!}
                        </div>
                    </div>
                @endif

                @if(!empty($project->solution))
                    <div class="pt-8 border-t border-[var(--color-rule)]">
                        <h2 class="font-display text-2xl font-bold text-[var(--color-ink)] mb-4">
                            Engineering Solution
                        </h2>
                        <div class="prose prose-slate dark:prose-invert max-w-none text-[var(--color-ink-muted)] leading-relaxed">
                            {!! \App\Support\HtmlSanitizer::sanitize($project->solution) !!}
                        </div>
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-4 space-y-6">
                @if(!empty($project->stats) && is_array($project->stats))
                    <div class="surface-panel p-6">
                        <h2 class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-muted)] mb-5">
                            Measured Outcomes
                        </h2>
                        <dl class="space-y-4 divide-y divide-[var(--color-rule)]">
                            @foreach($project->stats as $stat)
                                <div class="pt-4 first:pt-0">
                                    <dt class="font-display text-2xl font-bold text-[var(--color-ink)] tabular-nums">
                                        {{ $stat['value'] ?? '' }}
                                    </dt>
                                    <dd class="text-sm text-[var(--color-ink-muted)] mt-0.5">
                                        {{ $stat['label'] ?? '' }}
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif

                @if(!empty($project->technology_tags) && is_array($project->technology_tags))
                    <div class="surface-panel p-6">
                        <h2 class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-muted)] mb-4">
                            Architecture &amp; Capabilities
                        </h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($project->technology_tags as $tag)
                                <span class="px-3 py-1.5 rounded-[var(--radius-control)] text-xs font-mono bg-[var(--color-paper-2)] text-[var(--color-ink)] border border-[var(--color-rule)]">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="surface-well p-6">
                    <h2 class="font-display text-lg font-bold text-[var(--color-ink)]">
                        Build a Similar System
                    </h2>
                    <p class="text-sm text-[var(--color-ink-muted)] mt-2 leading-relaxed">
                        Discuss your operational requirements directly with our engineering team.
                    </p>
                    <div class="mt-5 flex flex-col gap-3">
                        <a href="{{ route('contact') }}" class="btn-editorial btn-editorial-primary w-full">
                            <span>Schedule Consultation</span>
                        </a>
                        <a href="{{ $studio['whatsapp_url']('Hello Accelerate Lab! I saw the ' . $project->title . ' case study and would like to discuss a project.') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn-editorial btn-editorial-whatsapp w-full">
                            <x-app-icon name="whatsapp" class="w-4 h-4" />
                            <span>Chat on WhatsApp</span>
                        </a>
                    </div>
                </div>
            </aside>
        </div>

        <div class="mt-12 pt-8 border-t border-[var(--color-rule)] flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('case-studies') }}" class="btn-editorial btn-editorial-outline">
                <span>&larr; All Case Studies</span>
            </a>
            <a href="{{ route('contact') }}" class="btn-editorial btn-editorial-primary">
                <span>Start a Similar Project</span>
                <x-app-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </div>
</section>

@endsection
