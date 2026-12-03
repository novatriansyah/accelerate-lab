@extends('frontend.components.layout', [
    'title' => $title ?? 'Accelerate Lab - Digital Engineering Studio',
    'description' => $description ?? 'Accelerate Lab (PT Akselerasi Digital Mandiri) builds custom software systems, operational automation, cloud architecture, and digital products with 100% client ownership.'
])

@section('content')

@php
    $heroStatsList = isset($heroStats) ? $heroStats->take(3) : collect();
    $capabilityStatsList = isset($capabilityStats) ? $capabilityStats->take(3) : collect();
    $servicesList = isset($services) ? $services : collect();
    $projectsList = isset($recentProjects) ? $recentProjects : collect();
    $testimonialsList = isset($testimonials) ? $testimonials : collect();
    $articlesList = isset($latestArticles) ? $latestArticles : collect();
@endphp

{{-- Hero Section: Asymmetric Editorial Header + Unified Legal & Proof Matrix --}}
<section id="hero-architectural-ledger" class="pt-12 pb-0 md:pt-16 border-b border-[var(--color-rule)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 pb-12 md:pb-14 items-stretch">
            {{-- Left Identity & Technical Governance Rail (Below H1 on mobile, Left Rail on desktop) --}}
            <aside class="order-2 lg:order-1 lg:col-span-3 flex flex-col justify-between gap-6 pt-6 lg:pt-0 border-t lg:border-t-0 border-[var(--color-rule)]">
                <div>
                    <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--color-accent-text)]">
                        {{ $studio['legal_name'] }}
                    </p>
                    <p class="text-sm text-[var(--color-ink-muted)] mt-2.5 leading-relaxed max-w-[26ch]">
                        Custom Software Engineering &amp; Operational Systems Studio, {{ $studio['city'] }}.
                    </p>
                </div>

                <div class="pt-5 border-t border-[var(--color-rule)]">
                    <h2 class="font-display text-sm font-bold text-[var(--color-ink)]">
                        Architectural Precision from Day One
                    </h2>
                    <p class="text-xs text-[var(--color-ink-muted)] mt-1.5 leading-relaxed">
                        Scoped directly by senior engineering leadership without external sales handoffs.
                    </p>
                    <button type="button"
                            @click="$dispatch('open-consultation-modal')"
                            class="mt-3 min-h-[44px] inline-flex items-center gap-1.5 text-xs font-semibold text-[var(--color-accent-text)] hover:underline underline-offset-4 cursor-pointer">
                        <span>Consult with Engineering Team</span>
                        <x-app-icon name="arrow-right" class="w-3.5 h-3.5" />
                    </button>
                </div>
            </aside>

            {{-- Right Primary Editorial Column (First in mobile flow for instant H1 visibility) --}}
            <div class="order-1 lg:order-2 lg:col-span-9 lg:border-l lg:border-[var(--color-rule)] lg:pl-12 flex flex-col justify-center">
                <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.5rem] font-bold tracking-[-0.03em] leading-[1.06] text-[var(--color-ink)] max-w-[19ch]">
                    Custom Software Systems &amp; Operational Automation for Measurable Growth.
                </h1>

                <p class="text-base sm:text-lg text-[var(--color-ink-muted)] max-w-[60ch] leading-relaxed mt-5">
                    Engineered in Jakarta by <strong class="font-semibold text-[var(--color-ink)]">{{ $studio['legal_name'] }}</strong>'s dedicated team of senior architects and systems engineers. Automating manual workflows, eliminating operational leakages, and ensuring 100% client code and database ownership.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-5">
                    <a href="{{ route('contact') }}" class="btn-editorial btn-editorial-primary">
                        <span>Schedule Business Consultation</span>
                        <x-app-icon name="arrow-right" class="w-4 h-4" />
                    </a>

                    <a href="#selected-work"
                       class="min-h-[44px] px-1 inline-flex items-center gap-2 text-sm font-semibold text-[var(--color-ink)] border-b border-[var(--color-rule-strong)] hover:text-[var(--color-accent-text)] hover:border-[var(--color-accent-text)] transition-colors">
                        <span>Explore Selected Work</span>
                        <x-app-icon name="chevron_down" class="w-4 h-4" />
                    </a>
                </div>
            </div>
        </div>

        {{-- Unified 4-Column Legal & Engineering Proof Matrix (Eliminates redundant multi-strip bloat) --}}
        <div id="hero-proof-matrix" class="border-t border-[var(--color-rule)] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 lg:divide-x divide-[var(--color-rule)]">
            <div class="py-5 lg:pr-6">
                <p class="font-mono text-xs uppercase text-[var(--color-ink-muted)]">01 / Legal Entity</p>
                <p class="font-display text-base font-bold text-[var(--color-ink)] mt-1">
                    {{ $studio['legal_name'] }}
                </p>
                <p class="text-xs text-[var(--color-ink-muted)] mt-0.5">
                    UU PDP No. 27/2022 Standard &middot; Registered Entity
                </p>
            </div>

            <div class="py-5 lg:px-6">
                <p class="font-mono text-xs uppercase text-[var(--color-ink-muted)]">02 / Asset Ownership</p>
                <p class="font-display text-base font-bold text-[var(--color-ink)] mt-1">
                    100% Client Ownership
                </p>
                <p class="text-xs text-[var(--color-ink-muted)] mt-0.5">
                    100% Client Code Ownership &middot; Bilateral NDA Ready
                </p>
            </div>

            <div class="py-5 lg:px-6">
                <p class="font-mono text-xs uppercase text-[var(--color-ink-muted)]">03 / Response SLA</p>
                <p class="font-display text-base font-bold text-[var(--color-ink)] mt-1">
                    Dedicated Engineering Support
                </p>
                <p class="text-xs text-[var(--color-ink-muted)] mt-0.5">
                    Guaranteed Response &lt; 2 Hours
                </p>
            </div>

            <div class="py-5 lg:pl-6">
                <p class="font-mono text-xs uppercase text-[var(--color-ink-muted)]">04 / Verified Benchmarks</p>
                @if($heroStatsList->isNotEmpty())
                    <dl class="mt-1 space-y-1.5">
                        @foreach($heroStatsList as $stat)
                            <div class="flex items-baseline justify-between gap-2">
                                <dt class="font-display text-sm font-bold text-[var(--color-ink)] tabular-nums">
                                    {{ $stat->value }}@if($stat->unit) <span class="font-mono text-xs font-normal text-[var(--color-accent-text)]">{{ $stat->unit }}</span>@endif
                                </dt>
                                <dd class="text-xs text-[var(--color-ink-muted)] text-right truncate">
                                    {{ __($stat->label) }}
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <p class="font-display text-base font-bold text-[var(--color-ink)] mt-1">
                        Test-First Engineering (TDD)
                    </p>
                    <p class="text-xs text-[var(--color-ink-muted)] mt-0.5">
                        Structured 2 to 4 Weeks Sprint Cycles
                    </p>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Selected Production Systems Showcase (Single Full-Scale Showcase, Zero Duplicate in Hero) --}}
<section id="selected-work" class="py-16 md:py-24 border-b border-[var(--color-rule)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)]">
                    Selected Production Systems
                </h2>
                <p class="text-sm sm:text-base text-[var(--color-ink-muted)] mt-2 max-w-[60ch]">
                    Real software platforms running in production, documented from technical bottleneck to measurable outcome.
                </p>
            </div>

            <a href="{{ route('case-studies') }}" class="btn-editorial btn-editorial-outline self-start md:self-auto">
                <span>View All Projects</span>
                <x-app-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        @if($projectsList->isNotEmpty())
            <div class="surface-panel overflow-hidden grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-[var(--color-rule)]">
                @foreach($projectsList as $project)
                    @php
                        $projectImg = \App\Support\MediaUrl::resolve($project->image_path);
                    @endphp
                    <article class="flex flex-col justify-between transition-colors hover:bg-[var(--color-paper)]">
                        <div>
                            @if($projectImg)
                                <div class="aspect-[16/9] border-b border-[var(--color-rule)] bg-[var(--color-paper-2)] overflow-hidden">
                                    <img src="{{ $projectImg }}"
                                         alt="{{ $project->title }} - {{ $project->client }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover">
                                </div>
                            @endif

                            <div class="p-6 sm:p-8">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-mono">
                                    <span class="text-[var(--color-accent-text)] uppercase tracking-wider">
                                        {{ $project->industry ?? 'Digital System' }}
                                    </span>
                                    <span class="text-[var(--color-ink-muted)]">
                                        {{ $project->client }}
                                    </span>
                                </div>

                                <h3 class="font-display text-xl sm:text-2xl font-bold text-[var(--color-ink)] mt-3">
                                    <a href="{{ route('project', $project) }}" class="hover:text-[var(--color-accent-text)] transition-colors">
                                        {{ $project->title }}
                                    </a>
                                </h3>

                                <p class="text-sm text-[var(--color-ink-muted)] mt-2.5 leading-relaxed max-w-[60ch]">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($project->description), 160) }}
                                </p>

                                @if(is_array($project->stats) && count($project->stats) > 0)
                                    <dl class="mt-6 pt-5 border-t border-[var(--color-rule)] grid grid-cols-3 gap-4">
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
                            </div>
                        </div>

                        <div class="px-6 sm:px-8 py-4 border-t border-[var(--color-rule)]">
                            <a href="{{ route('project', $project) }}"
                               class="min-h-[44px] inline-flex items-center gap-2 text-sm font-semibold text-[var(--color-accent-text)] hover:underline underline-offset-4">
                                <span>Explore Case Study</span>
                                <x-app-icon name="arrow-right" class="w-4 h-4" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <x-empty-state title="No Projects Published" description="No projects currently published." />
        @endif
    </div>
</section>

{{-- Engineering Capabilities Ledger & Architecture Standards Switcher --}}
<section class="py-16 md:py-24 border-b border-[var(--color-rule)] bg-[var(--color-paper-2)]/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)]">
                    End-to-End Digital Engineering
                </h2>
                <p class="text-sm sm:text-base text-[var(--color-ink-muted)] mt-2 max-w-[60ch]">
                    Core engineering capabilities built around predictable scope and full client ownership.
                </p>
            </div>

            <a href="{{ route('services') }}" class="btn-editorial btn-editorial-outline self-start md:self-auto">
                <span>View All Services</span>
                <x-app-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        @if($capabilityStatsList->isNotEmpty())
            <dl class="mb-10 pb-8 border-b border-[var(--color-rule)] grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($capabilityStatsList as $capStat)
                    <div>
                        <dt class="font-display text-2xl sm:text-3xl font-bold text-[var(--color-ink)] tabular-nums">
                            {{ $capStat->value }}@if($capStat->unit)<span class="text-sm font-mono font-medium text-[var(--color-accent-text)] ml-1">{{ $capStat->unit }}</span>@endif
                        </dt>
                        <dd class="text-sm text-[var(--color-ink-muted)] mt-1">{{ __($capStat->label) }}</dd>
                    </div>
                @endforeach
            </dl>
        @endif

        @if($servicesList->isNotEmpty())
            <div id="capabilities-ledger" class="surface-panel overflow-hidden divide-y divide-[var(--color-rule)]">
                @foreach($servicesList as $index => $service)
                    <article class="p-6 sm:px-8 sm:py-7 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-8 items-start transition-colors hover:bg-[var(--color-paper)]">
                        <div class="lg:col-span-4">
                            <h3 class="font-display text-xl font-bold text-[var(--color-ink)]">
                                {{ $service->title }}
                            </h3>
                            <p class="font-mono text-xs text-[var(--color-ink-muted)] uppercase mt-1.5">
                                {{ $service->category ?? 'development' }} &middot; 100% Ownership
                            </p>
                        </div>

                        <div class="lg:col-span-5">
                            <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed max-w-[60ch]">
                                {{ $service->short_description }}
                            </p>
                            @if(is_array($service->features) && count($service->features) > 0)
                                <ul class="mt-4 flex flex-wrap gap-2">
                                    @foreach(array_slice($service->features, 0, 3) as $feature)
                                        @if(!empty($feature['title']))
                                            <li class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] text-xs text-[var(--color-ink)]">
                                                <x-app-icon name="check" class="w-3.5 h-3.5 text-[var(--color-accent-text)] shrink-0" />
                                                <span>{{ $feature['title'] }}</span>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="lg:col-span-3 lg:text-right">
                            <a href="{{ route('service', $service) }}"
                               class="min-h-[44px] inline-flex items-center gap-2 text-sm font-semibold text-[var(--color-accent-text)] hover:underline underline-offset-4">
                                <span>Explore {{ $service->title }}</span>
                                <x-app-icon name="arrow-right" class="w-4 h-4" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div id="capabilities-ledger">
                <x-empty-state title="Capabilities Updating" description="Engineering services are currently being configured." />
            </div>
        @endif

        {{-- Integrated System Architecture Domain Switcher --}}
        <div class="mt-14 surface-panel p-6 sm:p-8 lg:p-10"
             x-data="{
                 activeTab: 'web',
                 tabs: ['web', 'cloud', 'mobile'],
                 nextTab() {
                     const idx = (this.tabs.indexOf(this.activeTab) + 1) % this.tabs.length;
                     this.activeTab = this.tabs[idx];
                     this.$refs['tab_' + this.activeTab]?.focus();
                 },
                 prevTab() {
                     const idx = (this.tabs.indexOf(this.activeTab) - 1 + this.tabs.length) % this.tabs.length;
                     this.activeTab = this.tabs[idx];
                     this.$refs['tab_' + this.activeTab]?.focus();
                 }
             }">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-8 border-b border-[var(--color-rule)] mb-8">
                <div class="max-w-2xl">
                    <h2 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-[var(--color-ink)]">
                        Engineered for High-Concurrency Workloads
                    </h2>
                    <p class="text-sm sm:text-base text-[var(--color-ink-muted)] mt-2">
                        Select a system architecture domain to inspect engineering standards and deliverable commitments.
                    </p>
                </div>

                <div role="tablist"
                     aria-label="Architecture Domains"
                     class="flex flex-wrap items-center gap-2">
                    <button x-ref="tab_web"
                            id="tab-btn-web"
                            role="tab"
                            type="button"
                            @click="activeTab = 'web'"
                            @keydown.arrow-right.prevent="nextTab()"
                            @keydown.arrow-left.prevent="prevTab()"
                            :aria-selected="activeTab === 'web' ? 'true' : 'false'"
                            aria-controls="tab-panel-web"
                            :tabindex="activeTab === 'web' ? '0' : '-1'"
                            class="min-h-[44px] px-4 py-2 rounded-[var(--radius-control)] text-sm font-semibold transition-colors"
                            :class="activeTab === 'web' ? 'bg-[var(--color-accent)] text-[var(--color-accent-ink)]' : 'bg-[var(--color-paper)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)] hover:border-[var(--color-rule-strong)]'">
                        Full-Stack Web Systems
                    </button>

                    <button x-ref="tab_cloud"
                            id="tab-btn-cloud"
                            role="tab"
                            type="button"
                            @click="activeTab = 'cloud'"
                            @keydown.arrow-right.prevent="nextTab()"
                            @keydown.arrow-left.prevent="prevTab()"
                            :aria-selected="activeTab === 'cloud' ? 'true' : 'false'"
                            aria-controls="tab-panel-cloud"
                            :tabindex="activeTab === 'cloud' ? '0' : '-1'"
                            class="min-h-[44px] px-4 py-2 rounded-[var(--radius-control)] text-sm font-semibold transition-colors"
                            :class="activeTab === 'cloud' ? 'bg-[var(--color-accent)] text-[var(--color-accent-ink)]' : 'bg-[var(--color-paper)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)] hover:border-[var(--color-rule-strong)]'">
                        Cloud Infrastructure &amp; DevOps
                    </button>

                    <button x-ref="tab_mobile"
                            id="tab-btn-mobile"
                            role="tab"
                            type="button"
                            @click="activeTab = 'mobile'"
                            @keydown.arrow-right.prevent="nextTab()"
                            @keydown.arrow-left.prevent="prevTab()"
                            :aria-selected="activeTab === 'mobile' ? 'true' : 'false'"
                            aria-controls="tab-panel-mobile"
                            :tabindex="activeTab === 'mobile' ? '0' : '-1'"
                            class="min-h-[44px] px-4 py-2 rounded-[var(--radius-control)] text-sm font-semibold transition-colors"
                            :class="activeTab === 'mobile' ? 'bg-[var(--color-accent)] text-[var(--color-accent-ink)]' : 'bg-[var(--color-paper)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)] hover:border-[var(--color-rule-strong)]'">
                        Native &amp; Cross-Platform Mobile
                    </button>
                </div>
            </div>

            {{-- Panel 1: Web --}}
            <div id="tab-panel-web"
                 role="tabpanel"
                 aria-labelledby="tab-btn-web"
                 x-show="activeTab === 'web'"
                 class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7">
                    <h3 class="font-display text-2xl font-bold text-[var(--color-ink)] mb-3">
                        High-Performance Web Platforms &amp; Business Automation
                    </h3>
                    <p class="text-[var(--color-ink-muted)] text-sm sm:text-base leading-relaxed mb-6 max-w-[65ch]">
                        Engineered web portals and transactional systems built for speed, security, and scale. Our architecture guarantees high conversion rates and dependable operations under heavy traffic.
                    </p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 pt-4 border-t border-[var(--color-rule)] text-sm font-medium text-[var(--color-ink)]">
                        <div class="py-1.5 flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Fast Response Time &lt; 50ms</span>
                        </div>
                        <div class="py-1.5 flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Enterprise Security Protection</span>
                        </div>
                        <div class="py-1.5 flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Intuitive Business Dashboard</span>
                        </div>
                        <div class="py-1.5 flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>100% Accessible &amp; Conversion-Ready</span>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-5 pt-6 lg:pt-0 border-t lg:border-t-0 lg:border-l border-[var(--color-rule)] lg:pl-8">
                    <div class="flex items-center justify-between pb-3 border-b border-[var(--color-rule)] mb-4">
                        <span class="font-mono text-xs font-semibold text-[var(--color-ink)] uppercase tracking-wider">Web Deliverable Standards</span>
                        <span class="font-mono text-xs text-[var(--color-accent-text)]">Production Ready</span>
                    </div>
                    <ul class="space-y-3.5 text-sm text-[var(--color-ink-muted)]">
                        <li class="flex items-start gap-3">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0 mt-1" />
                            <span><strong class="text-[var(--color-ink)]">Clean Architecture &amp; Complete Documentation:</strong> Well-structured codebases designed for seamless handoff to internal engineering teams.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0 mt-1" />
                            <span><strong class="text-[var(--color-ink)]">100% Repository Ownership:</strong> Full intellectual property rights, repositories, and credentials transferred directly to your organization.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0 mt-1" />
                            <span><strong class="text-[var(--color-ink)]">Speed &amp; Conversion Optimization:</strong> Fast load times without heavy third-party scripts that slow down customer transactions.</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Panel 2: Cloud --}}
            <div id="tab-panel-cloud"
                 role="tabpanel"
                 aria-labelledby="tab-btn-cloud"
                 x-show="activeTab === 'cloud'"
                 x-cloak
                 class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7">
                    <h3 class="font-display text-2xl font-bold text-[var(--color-ink)] mb-3">
                        Resilient Cloud Infrastructure &amp; Operational Continuity
                    </h3>
                    <p class="text-[var(--color-ink-muted)] text-sm sm:text-base leading-relaxed mb-6 max-w-[65ch]">
                        High-availability cloud computing foundations built to scale cleanly as your business expands, keeping mission-critical services reliable around the clock during peak traffic.
                    </p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 pt-4 border-t border-[var(--color-rule)] text-sm font-medium text-[var(--color-ink)]">
                        <div class="py-1.5 flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Data Privacy &amp; Cyber Security</span>
                        </div>
                        <div class="py-1.5 flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Automated Daily Backups</span>
                        </div>
                        <div class="py-1.5 flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Elastic Multi-Region Scalability</span>
                        </div>
                        <div class="py-1.5 flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>99.99% Service Uptime SLA</span>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-5 pt-6 lg:pt-0 border-t lg:border-t-0 lg:border-l border-[var(--color-rule)] lg:pl-8">
                    <div class="flex items-center justify-between pb-3 border-b border-[var(--color-rule)] mb-4">
                        <span class="font-mono text-xs font-semibold text-[var(--color-ink)] uppercase tracking-wider">Cloud Infrastructure Standards</span>
                        <span class="font-mono text-xs text-[var(--color-accent-text)]">Full Client Control</span>
                    </div>
                    <ul class="space-y-3.5 text-sm text-[var(--color-ink-muted)]">
                        <li class="flex items-start gap-3">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0 mt-1" />
                            <span><strong class="text-[var(--color-ink)]">Dedicated Client Accounts:</strong> Configured directly in your official company cloud accounts, never shared hosting.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0 mt-1" />
                            <span><strong class="text-[var(--color-ink)]">Automated Daily Backups &amp; Disaster Recovery:</strong> Encrypted recovery pipelines protect business continuity under all conditions.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0 mt-1" />
                            <span><strong class="text-[var(--color-ink)]">Operational Cost Optimization:</strong> Right-sized infrastructure blueprints that reduce recurring cloud waste.</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Panel 3: Mobile --}}
            <div id="tab-panel-mobile"
                 role="tabpanel"
                 aria-labelledby="tab-btn-mobile"
                 x-show="activeTab === 'mobile'"
                 x-cloak
                 class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7">
                    <h3 class="font-display text-2xl font-bold text-[var(--color-ink)] mb-3">
                        Responsive Mobile Applications for Customer Retention
                    </h3>
                    <p class="text-[var(--color-ink-muted)] text-sm sm:text-base leading-relaxed mb-6 max-w-[65ch]">
                        Native and cross-platform mobile experiences for iOS and Android that drive engagement, streamline customer transactions, and improve long-term user retention.
                    </p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2.5 pt-4 border-t border-[var(--color-rule)] text-sm font-medium text-[var(--color-ink)]">
                        <div class="py-1.5 flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Fluid 60fps User Interface</span>
                        </div>
                        <div class="py-1.5 flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Direct Push Notifications &amp; Updates</span>
                        </div>
                        <div class="py-1.5 flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Biometric Authentication Security</span>
                        </div>
                        <div class="py-1.5 flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Integrated Digital Payment Flows</span>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-5 pt-6 lg:pt-0 border-t lg:border-t-0 lg:border-l border-[var(--color-rule)] lg:pl-8">
                    <div class="flex items-center justify-between pb-3 border-b border-[var(--color-rule)] mb-4">
                        <span class="font-mono text-xs font-semibold text-[var(--color-ink)] uppercase tracking-wider">Mobile Application Standards</span>
                        <span class="font-mono text-xs text-[var(--color-accent-text)]">Store Ready</span>
                    </div>
                    <ul class="space-y-3.5 text-sm text-[var(--color-ink-muted)]">
                        <li class="flex items-start gap-3">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0 mt-1" />
                            <span><strong class="text-[var(--color-ink)]">Optimized Performance on Local Networks:</strong> Lightweight data payloads keep operations responsive on varying mobile connections.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0 mt-1" />
                            <span><strong class="text-[var(--color-ink)]">Secure Access &amp; Biometric Protection:</strong> Strong device-level security aligned with modern data privacy standards.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0 mt-1" />
                            <span><strong class="text-[var(--color-ink)]">Dedicated Client App Store Ownership:</strong> Published directly under your corporate entity name on Apple App Store and Google Play Store.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Partner Feedback (when present in CMS) --}}
@if($testimonialsList->isNotEmpty())
<section class="py-16 md:py-20 border-b border-[var(--color-rule)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-10">
            <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)]">
                Partner Feedback from Production Deployments
            </h2>
        </div>

        <div class="surface-panel overflow-hidden grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-[var(--color-rule)]">
            @foreach($testimonialsList as $testimonial)
                <blockquote class="p-6 sm:p-8 flex flex-col justify-between">
                    <p class="text-sm sm:text-base text-[var(--color-ink)] leading-relaxed max-w-[60ch]">
                        &ldquo;{{ $testimonial->quote }}&rdquo;
                    </p>
                    <footer class="mt-6 pt-4 border-t border-[var(--color-rule)]">
                        <p class="font-display text-sm font-bold text-[var(--color-ink)]">
                            {{ $testimonial->client_name }}
                        </p>
                        <p class="text-xs text-[var(--color-ink-muted)] mt-0.5">
                            {{ trim(($testimonial->client_role ?? '') . ($testimonial->client_company ? ', ' . $testimonial->client_company : ''), ', ') }}
                        </p>
                    </footer>
                </blockquote>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Technical Insights / Latest Articles (when present) --}}
@if($articlesList->isNotEmpty())
<section class="py-16 md:py-20 border-b border-[var(--color-rule)] bg-[var(--color-paper-2)]/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)]">
                    Architectural Insights &amp; Analysis
                </h2>
            </div>

            <a href="{{ route('blog') }}" class="btn-editorial btn-editorial-outline self-start md:self-auto">
                <span>Read All Notes</span>
                <x-app-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        <div class="surface-panel overflow-hidden grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-[var(--color-rule)]">
            @foreach($articlesList as $article)
                <article class="p-6 sm:p-7 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 font-mono text-xs text-[var(--color-ink-muted)]">
                            <span class="text-[var(--color-accent-text)] uppercase">{{ $article->category?->name ?? 'Engineering' }}</span>
                            @if($article->published_at)
                                <time datetime="{{ $article->published_at->toDateString() }}">
                                    {{ $article->published_at->format('M d, Y') }}
                                </time>
                            @endif
                        </div>
                        <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mt-3 leading-snug">
                            <a href="{{ route('article', $article) }}" class="hover:text-[var(--color-accent-text)] transition-colors">
                                {{ $article->title }}
                            </a>
                        </h3>
                        @if($article->excerpt)
                            <p class="text-sm text-[var(--color-ink-muted)] mt-2.5 leading-relaxed">
                                {{ \Illuminate\Support\Str::limit(strip_tags($article->excerpt), 120) }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-5 pt-4 border-t border-[var(--color-rule)]">
                        <a href="{{ route('article', $article) }}"
                           class="min-h-[44px] inline-flex items-center gap-2 text-sm font-semibold text-[var(--color-accent-text)] hover:underline underline-offset-4">
                            <span>Read Article</span>
                            <x-app-icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Company Profile Download Band --}}
@include('frontend.components.company-profile-download')

{{-- Streamlined 3-Item Operational FAQ (2-Column Editorial Layout) --}}
<section class="py-16 md:py-24 border-t border-[var(--color-rule)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-4">
                <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)]">
                    Frequently Asked Questions
                </h2>
                <p class="text-[var(--color-ink-muted)] text-sm sm:text-base leading-relaxed mt-3 max-w-[40ch]">
                    Clear operational answers before scheduling a technical discovery session.
                </p>
                <div class="mt-6 pt-5 border-t border-[var(--color-rule)]">
                    <a href="{{ route('contact') }}#scoping-wizard"
                       class="min-h-[44px] inline-flex items-center gap-2 text-sm font-semibold text-[var(--color-accent-text)] hover:underline underline-offset-4">
                        <span>Open Scoping Wizard</span>
                        <x-app-icon name="arrow-right" class="w-4 h-4" />
                    </a>
                </div>
            </div>

            <div class="lg:col-span-8">
                <div x-data="{ openFaq: 1 }" class="border-t border-[var(--color-rule)] divide-y divide-[var(--color-rule)]">
                    {{-- FAQ 1 --}}
                    <div class="py-5">
                        <button type="button"
                                @click="openFaq = openFaq === 1 ? null : 1"
                                :aria-expanded="openFaq === 1 ? 'true' : 'false'"
                                aria-controls="faq-answer-1"
                                class="w-full min-h-[44px] flex items-center justify-between text-left gap-4 cursor-pointer">
                            <span class="font-display text-base sm:text-lg font-bold text-[var(--color-ink)]">
                                Who actually designs and builds our software system?
                            </span>
                            <span class="w-9 h-9 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-surface)] flex items-center justify-center text-[var(--color-ink)] shrink-0">
                                <x-app-icon x-show="openFaq !== 1" name="plus" class="w-4 h-4" />
                                <x-app-icon x-show="openFaq === 1" x-cloak name="minus" class="w-4 h-4 text-[var(--color-accent-text)]" />
                            </span>
                        </button>
                        <div id="faq-answer-1"
                             x-show="openFaq === 1"
                             class="mt-3 pt-3 border-t border-[var(--color-rule)]">
                            <p class="max-w-[66ch] text-sm text-[var(--color-ink-muted)] leading-relaxed">
                                Your project is engineered by our premier technical team, never outsourced to unvetted freelancers or junior-only teams. Every project is scoped, designed, and reviewed directly by our core engineering leadership and senior architects.
                            </p>
                        </div>
                    </div>

                    {{-- FAQ 2 --}}
                    <div class="py-5">
                        <button type="button"
                                @click="openFaq = openFaq === 2 ? null : 2"
                                :aria-expanded="openFaq === 2 ? 'true' : 'false'"
                                aria-controls="faq-answer-2"
                                class="w-full min-h-[44px] flex items-center justify-between text-left gap-4 cursor-pointer">
                            <span class="font-display text-base sm:text-lg font-bold text-[var(--color-ink)]">
                                How do fixed-scope sprints compare to a monthly retainer?
                            </span>
                            <span class="w-9 h-9 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-surface)] flex items-center justify-center text-[var(--color-ink)] shrink-0">
                                <x-app-icon x-show="openFaq !== 2" name="plus" class="w-4 h-4" />
                                <x-app-icon x-show="openFaq === 2" x-cloak name="minus" class="w-4 h-4 text-[var(--color-accent-text)]" />
                            </span>
                        </button>
                        <div id="faq-answer-2"
                             x-show="openFaq === 2"
                             x-cloak
                             class="mt-3 pt-3 border-t border-[var(--color-rule)]">
                            <p class="max-w-[66ch] text-sm text-[var(--color-ink-muted)] leading-relaxed">
                                Fixed-Scope MVP Sprints deliver clearly defined portals or workflows across 2 to 4 week milestones, while Dedicated Engineering Retainers reserve monthly capacity for continuous roadmap iteration and priority production SLA governance.
                            </p>
                        </div>
                    </div>

                    {{-- FAQ 3 --}}
                    <div class="py-5 border-b border-[var(--color-rule)]">
                        <button type="button"
                                @click="openFaq = openFaq === 3 ? null : 3"
                                :aria-expanded="openFaq === 3 ? 'true' : 'false'"
                                aria-controls="faq-answer-3"
                                class="w-full min-h-[44px] flex items-center justify-between text-left gap-4 cursor-pointer">
                            <span class="font-display text-base sm:text-lg font-bold text-[var(--color-ink)]">
                                Do we get 100% ownership of the source code and cloud infrastructure?
                            </span>
                            <span class="w-9 h-9 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-surface)] flex items-center justify-center text-[var(--color-ink)] shrink-0">
                                <x-app-icon x-show="openFaq !== 3" name="plus" class="w-4 h-4" />
                                <x-app-icon x-show="openFaq === 3" x-cloak name="minus" class="w-4 h-4 text-[var(--color-accent-text)]" />
                            </span>
                        </button>
                        <div id="faq-answer-3"
                             x-show="openFaq === 3"
                             x-cloak
                             class="mt-3 pt-3 border-t border-[var(--color-rule)]">
                            <p class="max-w-[66ch] text-sm text-[var(--color-ink-muted)] leading-relaxed">
                                Yes. All work deploys directly to private repositories and cloud accounts registered to your company under {{ $studio['legal_name'] }}, with complete administrative credentials and architectural documentation handed over upon sign-off.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
