@extends('frontend.components.layout', [
    'title' => $title ?? 'Careers at Accelerate Lab - Join Our Engineering Team',
    'description' => $description ?? 'Join Accelerate Lab and build dependable digital products. Browse open roles in engineering, design, and architecture.'
])

@push('schema')
@if(isset($jobs) && $jobs->isNotEmpty())
    @foreach($jobs as $job)
    <script type="application/ld+json">
    {
        "{{ '@' }}context": "https://schema.org",
        "{{ '@' }}type": "JobPosting",
        "title": {!! json_encode($job->title) !!},
        "description": {!! json_encode($job->description ?? 'Engineering role at Accelerate Lab.') !!},
        "datePosted": "{{ $job->created_at?->toIso8601String() ?? now()->toIso8601String() }}",
        "validThrough": "{{ now()->addMonths(3)->toIso8601String() }}",
        "employmentType": "FULL_TIME",
        "hiringOrganization": {
            "{{ '@' }}type": "Organization",
            "name": "Accelerate Lab",
            "sameAs": "{{ config('app.url') }}"
        },
        "jobLocation": {
            "{{ '@' }}type": "Place",
            "address": {
                "{{ '@' }}type": "PostalAddress",
                "addressLocality": "Jakarta",
                "addressCountry": "ID"
            }
        }
    }
    </script>
    @endforeach
@endif
@endpush

@section('content')

<section class="pt-10 pb-12 md:pt-14 md:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                Join Our Engineering Cohort
            </p>

            <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.25rem] font-bold tracking-[-0.03em] leading-[1.08] text-[var(--color-ink)] mt-3">
                Build Systems That Handle Real Scale.
            </h1>

            <p class="text-base sm:text-lg text-[var(--color-ink-muted)] leading-relaxed mt-5">
                We work with engineers, architects, and designers who care deeply about code hygiene, observable reliability, and clear software craftsmanship. No theatrical meetings or busywork.
            </p>
        </div>
    </div>
</section>

<section class="py-12 md:py-16 border-t border-[var(--color-rule)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-10">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">The Operating System</p>
            <h2 class="font-display text-3xl font-bold tracking-tight text-[var(--color-ink)] mt-2">
                Why Work With Us
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <article class="surface-panel p-6">
                <span class="w-10 h-10 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] inline-flex items-center justify-center text-[var(--color-accent-text)] mb-4">
                    <x-app-icon name="schedule" class="w-5 h-5" />
                </span>
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mb-2">Deep Focus Hours</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Asynchronous defaults and protected multi-hour engineering blocks instead of recurring status calls.
                </p>
            </article>

            <article class="surface-panel p-6">
                <span class="w-10 h-10 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] inline-flex items-center justify-center text-[var(--color-accent-text)] mb-4">
                    <x-app-icon name="location" class="w-5 h-5" />
                </span>
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mb-2">Remote-First Culture</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Work asynchronously across Indonesia and Asia-Pacific with clear accountability for shipped outcomes.
                </p>
            </article>

            <article class="surface-panel p-6">
                <span class="w-10 h-10 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] inline-flex items-center justify-center text-[var(--color-accent-text)] mb-4">
                    <x-app-icon name="shield" class="w-5 h-5" />
                </span>
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mb-2">Strict Test Hygiene</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Every change requires automated test verification, keeping codebases durable and pleasant to evolve.
                </p>
            </article>

            <article class="surface-panel p-6">
                <span class="w-10 h-10 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] inline-flex items-center justify-center text-[var(--color-accent-text)] mb-4">
                    <x-app-icon name="code" class="w-5 h-5" />
                </span>
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mb-2">Learning &amp; Tools Budget</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Support for reference books, software tooling licenses, and core workstation upgrades.
                </p>
            </article>
        </div>
    </div>
</section>

<section class="py-12 md:py-16 border-t border-[var(--color-rule)] bg-[var(--color-paper-2)]/50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">Available Roles</p>
            <h2 class="font-display text-3xl font-bold tracking-tight text-[var(--color-ink)] mt-2">Open Positions</h2>
            <p class="text-sm sm:text-base text-[var(--color-ink-muted)] mt-2">
                Explore active openings or share your portfolio directly.
            </p>
        </div>

        @if(isset($jobs) && $jobs->isNotEmpty())
            <div class="space-y-4">
                @foreach($jobs as $job)
                    <article class="surface-panel p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs font-mono mb-2.5">
                                <span class="px-2.5 py-1 rounded-[var(--radius-control)] bg-[var(--color-accent-soft)] text-[var(--color-accent-text)] font-semibold">
                                    {{ $job->department ?? 'Engineering' }}
                                </span>
                                <span class="px-2.5 py-1 rounded-[var(--radius-control)] bg-[var(--color-paper-2)] border border-[var(--color-rule)] text-[var(--color-ink-muted)]">
                                    {{ $job->type ?? 'Full-time' }}
                                </span>
                                <span class="px-2.5 py-1 rounded-[var(--radius-control)] bg-[var(--color-paper-2)] border border-[var(--color-rule)] text-[var(--color-ink-muted)] inline-flex items-center gap-1">
                                    <x-app-icon name="location" class="w-3.5 h-3.5 text-[var(--color-accent-text)]" />
                                    <span>{{ $job->location ?? 'Remote, Indonesia' }}</span>
                                </span>
                            </div>

                            <h3 class="font-display text-xl font-bold text-[var(--color-ink)]">
                                {{ $job->title }}
                            </h3>

                            @if(!empty($job->description))
                                <p class="text-sm text-[var(--color-ink-muted)] mt-2 max-w-2xl leading-relaxed">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($job->description), 160) }}
                                </p>
                            @endif
                        </div>

                        <div class="shrink-0">
                            <a href="mailto:{{ $studio['careers_email'] }}?subject=Application%20for%20{{ rawurlencode($job->title) }}" class="btn-editorial btn-editorial-primary">
                                <span>Apply For Role</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="surface-panel p-8 sm:p-12 text-center">
                <div class="w-12 h-12 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] inline-flex items-center justify-center text-[var(--color-accent-text)] mb-4">
                    <x-app-icon name="inbox" class="w-6 h-6" />
                </div>
                <h3 class="font-display text-2xl font-bold text-[var(--color-ink)] mb-2">
                    No Active Openings Right Now
                </h3>
                <p class="text-sm sm:text-base text-[var(--color-ink-muted)] max-w-md mx-auto mb-6">
                    We do not have a dedicated seat open today, yet we are always open to reviewing thoughtful portfolios from senior builders.
                </p>
                <a href="mailto:{{ $studio['careers_email'] }}?subject=Unsolicited%20Engineering%20Inquiry" class="btn-editorial btn-editorial-outline">
                    <span>Send Unsolicited CV</span>
                </a>
            </div>
        @endif
    </div>
</section>

@endsection
