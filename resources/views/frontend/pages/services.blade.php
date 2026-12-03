@extends('frontend.components.layout', [
    'title' => $title ?? 'Our Services - Custom Software, Cloud & Design | Accelerate Lab',
    'description' => $description ?? 'From product strategy and UI/UX design to custom web and mobile development, cloud architecture, and system integrations. Explore how Accelerate Lab engineers digital solutions.'
])

@section('content')

<section class="pt-12 pb-12 md:pt-16 md:pb-14 border-b border-[var(--color-rule)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <aside class="lg:col-span-3">
                <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--color-accent-text)]">
                    Capabilities Directory
                </p>
                <p class="text-sm text-[var(--color-ink-muted)] mt-2.5 leading-relaxed">
                    {{ $services->count() }} Production Tracks under {{ $studio['legal_name'] }}
                </p>
            </aside>

            <div class="lg:col-span-9 lg:border-l lg:border-[var(--color-rule)] lg:pl-12">
                <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.25rem] font-bold tracking-[-0.03em] leading-[1.08] text-[var(--color-ink)] max-w-[22ch]">
                    Architected for Scale, Built for Extreme Performance.
                </h1>

                <p class="text-base sm:text-lg text-[var(--color-ink-muted)] leading-relaxed mt-5 max-w-[60ch]">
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
    </div>
</section>

<section class="py-12 md:py-16"
         x-data="{ activeFilter: 'all' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter capabilities by track">
                <button @click="activeFilter = 'all'"
                        type="button"
                        class="min-h-[44px] px-5 py-2 rounded-[var(--radius-control)] text-sm font-semibold transition-colors"
                        :aria-pressed="activeFilter === 'all' ? 'true' : 'false'"
                        :class="activeFilter === 'all' ? 'bg-[var(--color-accent)] text-[var(--color-accent-ink)]' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)]'">
                    All Capabilities
                </button>
                <button @click="activeFilter = 'development'"
                        type="button"
                        class="min-h-[44px] px-5 py-2 rounded-[var(--radius-control)] text-sm font-semibold transition-colors"
                        :aria-pressed="activeFilter === 'development' ? 'true' : 'false'"
                        :class="activeFilter === 'development' ? 'bg-[var(--color-accent)] text-[var(--color-accent-ink)]' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)]'">
                    Custom Development
                </button>
                <button @click="activeFilter = 'strategy'"
                        type="button"
                        class="min-h-[44px] px-5 py-2 rounded-[var(--radius-control)] text-sm font-semibold transition-colors"
                        :aria-pressed="activeFilter === 'strategy' ? 'true' : 'false'"
                        :class="activeFilter === 'strategy' ? 'bg-[var(--color-accent)] text-[var(--color-accent-ink)]' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)]'">
                    Product Strategy &amp; Design
                </button>
            </div>
            <p class="text-xs font-mono text-[var(--color-ink-muted)]">
                {{ $services->count() }} Production Tracks
            </p>
        </div>

        <div id="services-specification-table" class="surface-panel overflow-hidden divide-y divide-[var(--color-rule)]">
            @forelse($services as $index => $service)
                <article x-show="activeFilter === 'all' || activeFilter === '{{ $service->category }}'"
                         class="p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start transition-colors hover:bg-[var(--color-paper)]">
                    <div class="lg:col-span-4">
                        <h2 class="font-display text-2xl font-bold text-[var(--color-ink)]">
                            {{ $service->title }}
                        </h2>
                        <p class="font-mono text-xs text-[var(--color-ink-muted)] uppercase mt-1.5">
                            {{ $service->category ?? 'development' }} &middot; 100% Ownership
                        </p>
                    </div>

                    <div class="lg:col-span-5">
                        <p class="text-sm sm:text-base text-[var(--color-ink-muted)] leading-relaxed max-w-[60ch]">
                            {{ $service->short_description }}
                        </p>

                        @if(!empty($service->benefits) && is_array($service->benefits))
                            <ul class="mt-4 pt-4 border-t border-[var(--color-rule)] space-y-2">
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
                            <div class="flex flex-wrap gap-2 mt-4">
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

                    <div class="lg:col-span-3 flex flex-col lg:items-end justify-between gap-3">
                        <a href="{{ route('service', $service->slug) }}" class="btn-editorial btn-editorial-primary w-full lg:w-auto">
                            <span>View Blueprint</span>
                            <x-app-icon name="arrow-right" class="w-4 h-4" />
                        </a>
                        <span class="text-xs font-mono text-[var(--color-ink-muted)]">
                            Bilateral NDA Ready
                        </span>
                    </div>
                </article>
            @empty
                <div class="p-6">
                    <x-empty-state title="No Services Listed" description="Service specifications are being updated." />
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-16 md:py-20 border-t border-[var(--color-rule)] bg-[var(--color-paper-2)]/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-10">
            <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)]">
                How We Engineer &amp; Deliver Systems
            </h2>
        </div>

        <div class="surface-panel overflow-hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 divide-y md:divide-y-0 lg:divide-x divide-[var(--color-rule)]">
            <article class="p-6 sm:p-7">
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mb-2">Technical Discovery</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Auditing current workflows, defining availability targets, scoping constraints, and drafting the system blueprint.
                </p>
            </article>
            <article class="p-6 sm:p-7">
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mb-2">System Architecture</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Database normalization, API contracts, high-availability infrastructure topology, and clear security boundaries.
                </p>
            </article>
            <article class="p-6 sm:p-7">
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mb-2">Test-Driven Sprints</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Strict TDD implementation with automated verification gates running on every branch commit before review.
                </p>
            </article>
            <article class="p-6 sm:p-7">
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mb-2">Zero-Downtime Rollout</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Safe production rollout checklists, structured handoff training, and observable health telemetry.
                </p>
            </article>
        </div>
    </div>
</section>

@include('frontend.components.engagement-models')

@endsection
