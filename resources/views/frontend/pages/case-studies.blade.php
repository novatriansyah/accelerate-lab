@extends('frontend.components.layout', [
    'title' => $title ?? 'Case Studies - Selected Work | Accelerate Lab',
    'description' => $description ?? 'Explore software case studies and operational platforms engineered by Accelerate Lab.'
])

@section('content')

<section class="pt-10 pb-12 md:pt-14 md:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                Portfolio &amp; Verified Outcomes
            </p>

            <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.25rem] font-bold tracking-[-0.03em] leading-[1.08] text-[var(--color-ink)] mt-3">
                Engineered Solutions, Measurable Impact.
            </h1>

            <p class="text-base sm:text-lg text-[var(--color-ink-muted)] leading-relaxed mt-5">
                Explore technical case studies of mission-critical platforms, operational systems, and digital products deployed cleanly into production.
            </p>
        </div>
    </div>
</section>

<section class="py-12 md:py-16 border-t border-[var(--color-rule)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-10">
            <nav aria-label="Filter case studies by industry" class="flex flex-wrap items-center gap-2">
                <a href="{{ route('case-studies') }}"
                   class="min-h-[44px] px-4 py-2 inline-flex items-center rounded-[var(--radius-control)] text-sm font-semibold transition-colors {{ empty($currentIndustry) ? 'bg-[var(--color-accent)] text-white dark:text-[#080C0B]' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)]' }}">
                    All Industries
                </a>
                @foreach($industries as $ind)
                    <a href="{{ route('case-studies', ['industry' => $ind]) }}"
                       class="min-h-[44px] px-4 py-2 inline-flex items-center rounded-[var(--radius-control)] text-sm font-semibold transition-colors {{ ($currentIndustry ?? '') === $ind ? 'bg-[var(--color-accent)] text-white dark:text-[#080C0B]' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)]' }}">
                        {{ $ind }}
                    </a>
                @endforeach
            </nav>

            <p class="text-xs font-mono text-[var(--color-ink-muted)]">
                {{ $projects->count() }} {{ \Illuminate\Support\Str::plural('Case Study', $projects->count()) }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @forelse($projects as $project)
                @php
                    $projectImg = \App\Support\MediaUrl::resolve($project->image_path);
                @endphp
                <article class="surface-panel overflow-hidden flex flex-col justify-between transition-colors hover:border-[var(--color-rule-strong)]">
                    <div>
                        <div class="px-6 pt-6 flex flex-wrap items-center justify-between gap-2 text-xs font-mono">
                            <span class="text-[var(--color-accent-text)] uppercase tracking-wider">
                                {{ $project->industry ?? 'Digital System' }}
                            </span>
                            <span class="text-[var(--color-ink-muted)]">
                                {{ $project->client }}
                            </span>
                        </div>

                        @if($projectImg)
                            <div class="aspect-[16/10] mt-4 border-y border-[var(--color-rule)] bg-[var(--color-paper-2)] overflow-hidden">
                                <img src="{{ $projectImg }}"
                                     alt="{{ $project->title }} - {{ $project->client }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover">
                            </div>
                        @endif

                        <div class="p-6">
                            <h2 class="font-display text-2xl font-bold text-[var(--color-ink)]">
                                <a href="{{ route('project', $project->slug) }}" class="hover:text-[var(--color-accent-text)] transition-colors">
                                    {{ $project->title }}
                                </a>
                            </h2>

                            <p class="text-sm text-[var(--color-ink-muted)] mt-3 leading-relaxed">
                                {{ \Illuminate\Support\Str::limit(strip_tags($project->description), 170) }}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6">
                        @if(!empty($project->stats) && is_array($project->stats))
                            <dl class="pt-5 border-t border-[var(--color-rule)] grid grid-cols-3 gap-4 mb-5">
                                @foreach(array_slice($project->stats, 0, 3) as $stat)
                                    <div>
                                        <dt class="font-display text-lg font-bold text-[var(--color-ink)] tabular-nums">
                                            {{ $stat['value'] ?? '' }}
                                        </dt>
                                        <dd class="text-xs text-[var(--color-ink-muted)] mt-0.5 leading-snug">
                                            {{ $stat['label'] ?? '' }}
                                        </dd>
                                    </div>
                                @endforeach
                            </dl>
                        @endif

                        <div class="pt-4 border-t border-[var(--color-rule)] flex items-center justify-between gap-4">
                            <a href="{{ route('project', $project->slug) }}" class="btn-editorial btn-editorial-outline">
                                <span>Inspect Case Study</span>
                                <x-app-icon name="arrow-right" class="w-4 h-4" />
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full">
                    <x-empty-state title="No Case Studies Found" description="No published case studies match this filter yet." />
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
