@extends('frontend.components.layout', [
    'title' => $title ?? 'Our Services - Custom Software, Cloud & Design | Accelerate Lab',
    'description' => $description ?? 'From product strategy and UI/UX design to custom web and mobile development, cloud architecture, and system integrations. Explore how Accelerate Lab engineers digital solutions.'
])

@section('content')

<section class="pt-10 pb-12 md:pt-14 md:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                Capabilities &amp; Specializations
            </p>

            <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.25rem] font-bold tracking-[-0.03em] leading-[1.08] text-[var(--color-ink)] mt-3">
                Architected for Scale, Built for Extreme Performance.
            </h1>

            <p class="text-base sm:text-lg text-[var(--color-ink-muted)] leading-relaxed mt-5">
                From integrated web platforms and resilient cloud infrastructures to responsive mobile solutions. Engineered for measurable business growth and 100% client ownership.
            </p>

            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a href="{{ route('contact') }}" class="btn-editorial btn-editorial-primary">
                    <span>Discuss Your Architecture</span>
                    <x-app-icon name="arrow-right" class="w-4 h-4" />
                </a>

                <a href="{{ $studio['whatsapp_url']('Halo Accelerate Lab, saya tertarik untuk mendiskusikan kebutuhan pengembangan teknologi untuk bisnis kami.') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn-editorial btn-editorial-whatsapp">
                    <x-app-icon name="whatsapp" class="w-4 h-4" />
                    <span>Consult via WhatsApp</span>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-12 md:py-16 border-t border-[var(--color-rule)]"
         x-data="{ activeFilter: 'all' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-10">
            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter capabilities by track">
                <button @click="activeFilter = 'all'"
                        type="button"
                        class="min-h-[44px] px-5 py-2 rounded-[var(--radius-control)] text-sm font-semibold transition-colors"
                        :aria-pressed="activeFilter === 'all' ? 'true' : 'false'"
                        :class="activeFilter === 'all' ? 'bg-[var(--color-accent)] text-white dark:text-[#080C0B]' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)]'">
                    All Capabilities
                </button>
                <button @click="activeFilter = 'development'"
                        type="button"
                        class="min-h-[44px] px-5 py-2 rounded-[var(--radius-control)] text-sm font-semibold transition-colors"
                        :aria-pressed="activeFilter === 'development' ? 'true' : 'false'"
                        :class="activeFilter === 'development' ? 'bg-[var(--color-accent)] text-white dark:text-[#080C0B]' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)]'">
                    Custom Development
                </button>
                <button @click="activeFilter = 'strategy'"
                        type="button"
                        class="min-h-[44px] px-5 py-2 rounded-[var(--radius-control)] text-sm font-semibold transition-colors"
                        :aria-pressed="activeFilter === 'strategy' ? 'true' : 'false'"
                        :class="activeFilter === 'strategy' ? 'bg-[var(--color-accent)] text-white dark:text-[#080C0B]' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)]'">
                    Product Strategy &amp; Design
                </button>
            </div>
            <p class="text-xs font-mono text-[var(--color-ink-muted)]">
                {{ $services->count() }} Production Tracks
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($services as $index => $service)
                <article x-show="activeFilter === 'all' || activeFilter === '{{ $service->category }}'"
                         class="surface-panel p-6 sm:p-8 flex flex-col justify-between transition-colors hover:border-[var(--color-rule-strong)]">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <span class="font-mono text-xs font-semibold text-[var(--color-accent-text)] uppercase">
                                {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }} &middot; {{ strtoupper($service->category ?? 'DEVELOPMENT') }}
                            </span>
                            <span class="font-mono text-xs text-[var(--color-ink-muted)]">
                                100% Ownership
                            </span>
                        </div>

                        <h2 class="font-display text-2xl sm:text-3xl font-bold text-[var(--color-ink)] mb-3">
                            {{ $service->title }}
                        </h2>

                        <p class="text-sm sm:text-base text-[var(--color-ink-muted)] leading-relaxed mb-6">
                            {{ $service->short_description }}
                        </p>

                        @if(!empty($service->benefits) && is_array($service->benefits))
                            <ul class="space-y-2.5 mb-6 pt-5 border-t border-[var(--color-rule)]">
                                @foreach(array_slice($service->benefits, 0, 3) as $benefit)
                                    @php
                                        $benefitText = is_array($benefit) ? ($benefit['benefit'] ?? '') : $benefit;
                                    @endphp
                                    @if(!empty($benefitText))
                                        <li class="flex items-start gap-2.5 text-sm text-[var(--color-ink)]">
                                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0 mt-0.5" />
                                            <span>{{ $benefitText }}</span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif

                        @if(!empty($service->technologies) && is_array($service->technologies))
                            <div class="flex flex-wrap gap-2 mb-6">
                                @foreach(array_slice($service->technologies, 0, 4) as $tech)
                                    @php
                                        $techName = is_array($tech) ? ($tech['name'] ?? '') : $tech;
                                    @endphp
                                    @if(!empty($techName))
                                        <span class="px-2.5 py-1 rounded-[var(--radius-control)] text-xs font-mono bg-[var(--color-paper-2)] text-[var(--color-ink-muted)] border border-[var(--color-rule)]">
                                            {{ $techName }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="pt-5 border-t border-[var(--color-rule)] flex flex-wrap items-center justify-between gap-4">
                        <span class="text-xs font-mono text-[var(--color-ink-muted)]">
                            Bilateral NDA Ready
                        </span>
                        <a href="{{ route('service', $service->slug) }}" class="btn-editorial btn-editorial-primary">
                            <span>View Blueprint</span>
                            <x-app-icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full">
                    <x-empty-state title="No Services Listed" description="Service specifications are being updated." />
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-16 md:py-20 border-t border-[var(--color-rule)] bg-[var(--color-paper-2)]/50 motion-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                Engineering Methodology
            </p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)] mt-2">
                How We Engineer &amp; Deliver Systems
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <article class="surface-panel p-6">
                <span class="font-mono text-xl font-bold text-[var(--color-accent-text)]">01</span>
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mt-3 mb-2">Technical Discovery</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Auditing current workflows, defining availability targets, scoping constraints, and drafting the system blueprint.
                </p>
            </article>
            <article class="surface-panel p-6">
                <span class="font-mono text-xl font-bold text-[var(--color-accent-text)]">02</span>
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mt-3 mb-2">System Architecture</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Database normalization, API contracts, high-availability infrastructure topology, and clear security boundaries.
                </p>
            </article>
            <article class="surface-panel p-6">
                <span class="font-mono text-xl font-bold text-[var(--color-accent-text)]">03</span>
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mt-3 mb-2">Test-Driven Sprints</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Strict TDD implementation with automated verification gates running on every branch commit before review.
                </p>
            </article>
            <article class="surface-panel p-6">
                <span class="font-mono text-xl font-bold text-[var(--color-accent-text)]">04</span>
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mt-3 mb-2">Zero-Downtime Rollout</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Safe production rollout checklists, structured handoff training, and observable health telemetry.
                </p>
            </article>
        </div>
    </div>
</section>

@endsection
