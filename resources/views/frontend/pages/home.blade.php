@extends('frontend.components.layout', [
    'title' => $title ?? 'Accelerate Lab - Digital Engineering Studio',
    'description' => $description ?? 'Accelerate Lab (PT Akselerasi Digital Mandiri) builds custom software systems, operational automation, cloud architecture, and digital products with 100% client ownership.'
])

@section('content')

@php
    $heroStatsList = isset($heroStats) ? $heroStats->take(3) : collect();
    $servicesList = isset($services) ? $services : collect();
    $projectsList = isset($recentProjects) ? $recentProjects : collect();
    $featuredProject = $projectsList->first();
    $testimonialsList = isset($testimonials) ? $testimonials : collect();
    $articlesList = isset($latestArticles) ? $latestArticles : collect();
    $featuredImage = $featuredProject ? \App\Support\MediaUrl::resolve($featuredProject->image_path) : null;
@endphp

{{-- Hero Section: Editorial Dual-Column + Real Proof Spotlight --}}
<section class="pt-10 pb-12 md:pt-14 md:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <div class="lg:col-span-7">
                <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                    PT Akselerasi Digital Mandiri &middot; Jakarta
                </p>

                <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.5rem] font-bold tracking-[-0.03em] leading-[1.06] text-[var(--color-ink)] mt-4">
                    Custom Software Systems &amp; Operational Automation for Measurable Growth.
                </h1>

                <p class="text-base sm:text-lg text-[var(--color-ink-muted)] max-w-2xl leading-relaxed mt-5">
                    Engineered by our dedicated team of senior architects and systems engineers. Automating manual workflows, eliminating operational leakages, and ensuring 100% client code and database ownership.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('contact') }}" class="btn-editorial btn-editorial-primary">
                        <span>Schedule Business Consultation</span>
                        <x-app-icon name="arrow-right" class="w-4 h-4" />
                    </a>

                    <a href="{{ $studio['whatsapp_url']('Hello Accelerate Lab! I would like to discuss a software system or automation project.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn-editorial btn-editorial-outline">
                        <x-app-icon name="whatsapp" class="w-4 h-4 text-[var(--color-accent-text)]" />
                        <span>Chat via WhatsApp</span>
                    </a>

                    <button type="button"
                            @click="$dispatch('open-consultation-modal')"
                            class="min-h-[44px] px-3 inline-flex items-center text-sm font-medium text-[var(--color-ink-muted)] hover:text-[var(--color-accent-text)] underline underline-offset-4 decoration-[var(--color-rule-strong)] transition-colors">
                        Consult with Engineering Team
                    </button>
                </div>

                {{-- Three Editorial Engineering Commitments --}}
                <div class="mt-10 pt-8 border-t border-[var(--color-rule)] grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <p class="font-mono text-xs text-[var(--color-accent-text)]">01</p>
                        <h2 class="font-display text-sm font-bold text-[var(--color-ink)] mt-1">
                            Architectural Precision from Day One
                        </h2>
                        <p class="text-xs text-[var(--color-ink-muted)] mt-1.5 leading-relaxed">
                            Scoped directly by senior engineering leadership for security, maintainability, and long-term ROI.
                        </p>
                    </div>
                    <div>
                        <p class="font-mono text-xs text-[var(--color-accent-text)]">02</p>
                        <h2 class="font-display text-sm font-bold text-[var(--color-ink)] mt-1">
                            100% Client Ownership
                        </h2>
                        <p class="text-xs text-[var(--color-ink-muted)] mt-1.5 leading-relaxed">
                            Complete handover of source repositories, databases, and cloud credentials without lock-in.
                        </p>
                    </div>
                    <div>
                        <p class="font-mono text-xs text-[var(--color-accent-text)]">03</p>
                        <h2 class="font-display text-sm font-bold text-[var(--color-ink)] mt-1">
                            Rapid 2-4 Weeks Delivery
                        </h2>
                        <p class="text-xs text-[var(--color-ink-muted)] mt-1.5 leading-relaxed">
                            Disciplined weekly build cycles backed by automated test verification prior to release.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Right Column: Single Proof / Studio Delivery Ledger --}}
            <div class="lg:col-span-5">
                <div class="surface-panel overflow-hidden">
                    <div class="px-6 py-4 border-b border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center justify-between gap-3">
                        <span class="font-mono text-xs uppercase tracking-wider text-[var(--color-ink-muted)]">
                            {{ $featuredProject ? 'Production Case Study' : 'Engineering Standard' }}
                        </span>
                        <span class="font-mono text-xs font-medium text-[var(--color-accent-text)]">
                            {{ $featuredProject?->industry ?? 'Test-First Delivery' }}
                        </span>
                    </div>

                    @if($featuredProject)
                        @if($featuredImage)
                            <div class="aspect-[16/9] border-b border-[var(--color-rule)] bg-[var(--color-paper-2)] overflow-hidden">
                                <img src="{{ $featuredImage }}"
                                     alt="{{ $featuredProject->title }} - {{ $featuredProject->client }}"
                                     class="w-full h-full object-cover">
                            </div>
                        @endif

                        <div class="p-6">
                            <p class="font-mono text-xs text-[var(--color-ink-muted)] uppercase tracking-wider">
                                {{ $featuredProject->client }}
                            </p>
                            <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mt-1.5">
                                {{ $featuredProject->title }}
                            </h2>
                            <p class="text-sm text-[var(--color-ink-muted)] mt-2.5 leading-relaxed">
                                {{ \Illuminate\Support\Str::limit(strip_tags($featuredProject->description), 150) }}
                            </p>

                            @if(is_array($featuredProject->stats) && count($featuredProject->stats) > 0)
                                <dl class="mt-5 pt-5 border-t border-[var(--color-rule)] grid grid-cols-3 gap-4">
                                    @foreach(array_slice($featuredProject->stats, 0, 3) as $stat)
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

                            <div class="mt-6 pt-4 border-t border-[var(--color-rule)]">
                                <a href="{{ route('project', $featuredProject) }}"
                                   class="min-h-[44px] inline-flex items-center gap-2 text-sm font-semibold text-[var(--color-accent-text)] hover:underline underline-offset-4">
                                    <span>Inspect Architecture Case Study</span>
                                    <x-app-icon name="arrow-right" class="w-4 h-4" />
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="divide-y divide-[var(--color-rule)]">
                            <div class="p-6">
                                <p class="font-mono text-xs text-[var(--color-accent-text)] uppercase">Quality Gate</p>
                                <p class="font-display text-lg font-bold text-[var(--color-ink)] mt-1">Test-First Engineering (TDD)</p>
                                <p class="text-sm text-[var(--color-ink-muted)] mt-1">Every feature and workflow fix is verified by automated tests before deployment.</p>
                            </div>
                            <div class="p-6">
                                <p class="font-mono text-xs text-[var(--color-accent-text)] uppercase">Handover Policy</p>
                                <p class="font-display text-lg font-bold text-[var(--color-ink)] mt-1">100% Client Code Ownership</p>
                                <p class="text-sm text-[var(--color-ink-muted)] mt-1">Direct delivery into your organization repository and cloud accounts.</p>
                            </div>
                            <div class="p-6">
                                <p class="font-mono text-xs text-[var(--color-accent-text)] uppercase">Governance</p>
                                <p class="font-display text-lg font-bold text-[var(--color-ink)] mt-1">Bilateral NDA Protection</p>
                                <p class="text-sm text-[var(--color-ink-muted)] mt-1">Contracted formally under {{ $studio['legal_name'] }}.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Dynamic Hero Stats Strip (when populated in CMS/DB) --}}
        <dl class="mt-10 pt-8 border-t border-[var(--color-rule)] grid grid-cols-1 sm:grid-cols-3 gap-6">
            @forelse($heroStatsList as $stat)
                <div class="flex flex-col">
                    <dt class="font-display text-2xl sm:text-3xl font-bold text-[var(--color-ink)] tabular-nums">
                        {{ $stat->value }}@if($stat->unit)<span class="text-sm font-mono font-medium text-[var(--color-accent-text)] ml-1.5">{{ $stat->unit }}</span>@endif
                    </dt>
                    <dd class="text-sm text-[var(--color-ink-muted)] mt-1">
                        {{ $stat->label }}
                    </dd>
                </div>
            @empty
                <div class="flex flex-col">
                    <dt class="font-display text-2xl sm:text-3xl font-bold text-[var(--color-ink)]">TDD</dt>
                    <dd class="text-sm text-[var(--color-ink-muted)] mt-1">Test-First Engineering</dd>
                </div>
                <div class="flex flex-col">
                    <dt class="font-display text-2xl sm:text-3xl font-bold text-[var(--color-ink)] tabular-nums">100<span class="text-sm font-mono font-medium text-[var(--color-accent-text)] ml-1">%</span></dt>
                    <dd class="text-sm text-[var(--color-ink-muted)] mt-1">Client Code Ownership</dd>
                </div>
                <div class="flex flex-col">
                    <dt class="font-display text-2xl sm:text-3xl font-bold text-[var(--color-ink)]">NDA</dt>
                    <dd class="text-sm text-[var(--color-ink-muted)] mt-1">Available for All Projects</dd>
                </div>
            @endforelse
        </dl>
    </div>
</section>

{{-- Legal & Engineering Guarantees Strip --}}
@include('frontend.components.trust-signals')

{{-- Core Capabilities Section --}}
<section class="py-16 md:py-24 motion-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                    Core Capabilities
                </p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)] mt-2">
                    End-to-End Digital Engineering
                </h2>
            </div>

            <a href="{{ route('services') }}" class="btn-editorial btn-editorial-outline self-start md:self-auto">
                <span>View All Services</span>
                <x-app-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($servicesList as $index => $service)
                <article class="surface-panel p-6 sm:p-7 flex flex-col justify-between transition-colors hover:border-[var(--color-rule-strong)]">
                    <div>
                        <p class="font-mono text-xs font-medium text-[var(--color-accent-text)] tabular-nums">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </p>
                        <h3 class="font-display text-xl font-bold text-[var(--color-ink)] mt-3">
                            {{ $service->title }}
                        </h3>
                        <p class="text-sm text-[var(--color-ink-muted)] mt-2.5 leading-relaxed">
                            {{ $service->short_description }}
                        </p>

                        @if(is_array($service->features) && count($service->features) > 0)
                            <ul class="mt-5 pt-5 border-t border-[var(--color-rule)] space-y-2 text-sm text-[var(--color-ink-muted)]">
                                @foreach(array_slice($service->features, 0, 3) as $feature)
                                    @if(!empty($feature['title']))
                                        <li class="flex items-start gap-2.5">
                                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0 mt-0.5" />
                                            <span>{{ $feature['title'] }}</span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="mt-6 pt-4 border-t border-[var(--color-rule)]">
                        <a href="{{ route('service', $service) }}"
                           class="min-h-[44px] inline-flex items-center gap-2 text-sm font-semibold text-[var(--color-accent-text)] hover:underline underline-offset-4">
                            <span>Explore {{ $service->title }}</span>
                            <x-app-icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full">
                    <x-empty-state title="Capabilities Updating" description="Engineering services are currently being configured." />
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- System Architecture Blueprint Switcher (Single-Mode Light/Dark Adaptive) --}}
<section class="py-16 md:py-24 border-t border-[var(--color-rule)] bg-[var(--color-paper-2)]/50 motion-reveal"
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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-10">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                System Architecture Blueprint
            </p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)] mt-2">
                Engineered for High-Concurrency Workloads
            </h2>
        </div>

        {{-- Accessible Tab Controls --}}
        <div role="tablist"
             aria-label="Architecture Domains"
             class="flex flex-wrap items-center gap-2 mb-8">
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
                    class="min-h-[44px] px-5 py-2.5 rounded-[var(--radius-control)] text-sm font-semibold transition-colors"
                    :class="activeTab === 'web' ? 'bg-[var(--color-accent)] text-white dark:text-[#080C0B]' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)] hover:border-[var(--color-rule-strong)]'">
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
                    class="min-h-[44px] px-5 py-2.5 rounded-[var(--radius-control)] text-sm font-semibold transition-colors"
                    :class="activeTab === 'cloud' ? 'bg-[var(--color-accent)] text-white dark:text-[#080C0B]' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)] hover:border-[var(--color-rule-strong)]'">
                Cloud Infrastructure &amp; DevOps
            </button>

            <button x-ref="tab_mobile"
                    id="tab_btn_mobile"
                    role="tab"
                    type="button"
                    @click="activeTab = 'mobile'"
                    @keydown.arrow-right.prevent="nextTab()"
                    @keydown.arrow-left.prevent="prevTab()"
                    :aria-selected="activeTab === 'mobile' ? 'true' : 'false'"
                    aria-controls="tab-panel-mobile"
                    :tabindex="activeTab === 'mobile' ? '0' : '-1'"
                    class="min-h-[44px] px-5 py-2.5 rounded-[var(--radius-control)] text-sm font-semibold transition-colors"
                    :class="activeTab === 'mobile' ? 'bg-[var(--color-accent)] text-white dark:text-[#080C0B]' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)] hover:border-[var(--color-rule-strong)]'">
                Native &amp; Cross-Platform Mobile
            </button>
        </div>

        <div class="surface-panel p-6 sm:p-8 lg:p-10">
            {{-- Panel 1: Web --}}
            <div id="tab-panel-web"
                 role="tabpanel"
                 aria-labelledby="tab-btn-web"
                 x-show="activeTab === 'web'"
                 class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7">
                    <p class="font-mono text-xs uppercase tracking-wider text-[var(--color-accent-text)]">
                        Digital Platform Solutions
                    </p>
                    <h3 class="font-display text-2xl sm:text-3xl font-bold text-[var(--color-ink)] mt-2 mb-4">
                        High-Performance Web Platforms &amp; Business Automation
                    </h3>
                    <p class="text-[var(--color-ink-muted)] text-sm sm:text-base leading-relaxed mb-6">
                        Engineered web portals and transactional systems built for speed, security, and scale. Our architecture guarantees high conversion rates and dependable operations under heavy traffic.
                    </p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm font-medium text-[var(--color-ink)]">
                        <div class="p-3.5 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Fast Response Time &lt; 50ms</span>
                        </div>
                        <div class="p-3.5 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Enterprise Security Protection</span>
                        </div>
                        <div class="p-3.5 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Intuitive Business Dashboard</span>
                        </div>
                        <div class="p-3.5 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>100% Accessible &amp; Conversion-Ready</span>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-5 surface-well p-6">
                    <div class="flex items-center justify-between pb-4 border-b border-[var(--color-rule)] mb-5">
                        <span class="font-mono text-xs font-semibold text-[var(--color-ink)] uppercase tracking-wider">Web Deliverable Standards</span>
                        <span class="font-mono text-xs text-[var(--color-accent-text)]">Production Ready</span>
                    </div>
                    <ul class="space-y-4 text-sm text-[var(--color-ink-muted)]">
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
                    <p class="font-mono text-xs uppercase tracking-wider text-[var(--color-accent-text)]">
                        Infrastructure Resilience
                    </p>
                    <h3 class="font-display text-2xl sm:text-3xl font-bold text-[var(--color-ink)] mt-2 mb-4">
                        Resilient Cloud Infrastructure &amp; Operational Continuity
                    </h3>
                    <p class="text-[var(--color-ink-muted)] text-sm sm:text-base leading-relaxed mb-6">
                        High-availability cloud computing foundations built to scale cleanly as your business expands, keeping mission-critical services reliable around the clock during peak traffic.
                    </p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm font-medium text-[var(--color-ink)]">
                        <div class="p-3.5 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Data Privacy &amp; Cyber Security</span>
                        </div>
                        <div class="p-3.5 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Automated Daily Backups</span>
                        </div>
                        <div class="p-3.5 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Elastic Multi-Region Scalability</span>
                        </div>
                        <div class="p-3.5 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>99.99% Service Uptime SLA</span>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-5 surface-well p-6">
                    <div class="flex items-center justify-between pb-4 border-b border-[var(--color-rule)] mb-5">
                        <span class="font-mono text-xs font-semibold text-[var(--color-ink)] uppercase tracking-wider">Cloud Infrastructure Standards</span>
                        <span class="font-mono text-xs text-[var(--color-accent-text)]">Full Client Control</span>
                    </div>
                    <ul class="space-y-4 text-sm text-[var(--color-ink-muted)]">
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
                    <p class="font-mono text-xs uppercase tracking-wider text-[var(--color-accent-text)]">
                        Consumer &amp; Enterprise Mobile
                    </p>
                    <h3 class="font-display text-2xl sm:text-3xl font-bold text-[var(--color-ink)] mt-2 mb-4">
                        Responsive Mobile Applications for Customer Retention
                    </h3>
                    <p class="text-[var(--color-ink-muted)] text-sm sm:text-base leading-relaxed mb-6">
                        Native and cross-platform mobile experiences for iOS and Android that drive engagement, streamline customer transactions, and improve long-term user retention.
                    </p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm font-medium text-[var(--color-ink)]">
                        <div class="p-3.5 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Fluid 60fps User Interface</span>
                        </div>
                        <div class="p-3.5 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Direct Push Notifications &amp; Updates</span>
                        </div>
                        <div class="p-3.5 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Biometric Authentication Security</span>
                        </div>
                        <div class="p-3.5 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center gap-2.5">
                            <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0" />
                            <span>Integrated Digital Payment Flows</span>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-5 surface-well p-6">
                    <div class="flex items-center justify-between pb-4 border-b border-[var(--color-rule)] mb-5">
                        <span class="font-mono text-xs font-semibold text-[var(--color-ink)] uppercase tracking-wider">Mobile Application Standards</span>
                        <span class="font-mono text-xs text-[var(--color-accent-text)]">Store Ready</span>
                    </div>
                    <ul class="space-y-4 text-sm text-[var(--color-ink-muted)]">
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

{{-- Selected Portfolio / Case Studies Section --}}
<section class="py-16 md:py-24 border-t border-[var(--color-rule)] motion-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                    Selected Portfolio
                </p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)] mt-2">
                    Proven Track Record &amp; Case Studies
                </h2>
            </div>

            <a href="{{ route('case-studies') }}" class="btn-editorial btn-editorial-outline self-start md:self-auto">
                <span>View All Projects</span>
                <x-app-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @forelse($projectsList as $project)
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
                            <h3 class="font-display text-xl sm:text-2xl font-bold text-[var(--color-ink)]">
                                <a href="{{ route('project', $project) }}" class="hover:text-[var(--color-accent-text)] transition-colors">
                                    {{ $project->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-[var(--color-ink-muted)] mt-2.5 leading-relaxed">
                                {{ \Illuminate\Support\Str::limit(strip_tags($project->description), 160) }}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6">
                        @if(is_array($project->stats) && count($project->stats) > 0)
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

                        <div class="pt-4 border-t border-[var(--color-rule)]">
                            <a href="{{ route('project', $project) }}"
                               class="min-h-[44px] inline-flex items-center gap-2 text-sm font-semibold text-[var(--color-accent-text)] hover:underline underline-offset-4">
                                <span>Explore Case Study</span>
                                <x-app-icon name="arrow-right" class="w-4 h-4" />
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full">
                    <x-empty-state title="No Projects Published" description="No projects currently published." />
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Client Testimonials (when present in CMS) --}}
@if($testimonialsList->isNotEmpty())
<section class="py-16 md:py-24 border-t border-[var(--color-rule)] bg-[var(--color-paper-2)]/40 motion-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                Client Perspective
            </p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)] mt-2">
                Partner Feedback from Production Deployments
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonialsList as $testimonial)
                <blockquote class="surface-panel p-6 sm:p-7 flex flex-col justify-between">
                    <p class="text-sm sm:text-base text-[var(--color-ink)] leading-relaxed">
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
<section class="py-16 md:py-24 border-t border-[var(--color-rule)] motion-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                    Engineering Notes
                </p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)] mt-2">
                    Architectural Insights &amp; Analysis
                </h2>
            </div>

            <a href="{{ route('blog') }}" class="btn-editorial btn-editorial-outline self-start md:self-auto">
                <span>Read All Notes</span>
                <x-app-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($articlesList as $article)
                <article class="surface-panel p-6 flex flex-col justify-between">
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

{{-- FAQ Section --}}
<section class="py-16 md:py-24 border-t border-[var(--color-rule)] motion-reveal">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                Transparency &amp; FAQ
            </p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)] mt-2">
                Frequently Asked Questions
            </h2>
            <p class="text-[var(--color-ink-muted)] text-sm sm:text-base leading-relaxed mt-3 max-w-2xl">
                Straightforward answers about our workflow, code ownership, and engineering quality.
            </p>
        </div>

        <div x-data="{ openFaq: 1 }" class="surface-panel divide-y divide-[var(--color-rule)]">
            {{-- FAQ 1 --}}
            <div class="p-6">
                <button type="button"
                        @click="openFaq = openFaq === 1 ? null : 1"
                        :aria-expanded="openFaq === 1 ? 'true' : 'false'"
                        aria-controls="faq-answer-1"
                        class="w-full min-h-[44px] flex items-center justify-between text-left gap-4 cursor-pointer">
                    <span class="font-display text-base sm:text-lg font-bold text-[var(--color-ink)]">
                        Who actually designs and builds our software system?
                    </span>
                    <span class="w-9 h-9 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center justify-center text-[var(--color-ink)] shrink-0">
                        <x-app-icon x-show="openFaq !== 1" name="plus" class="w-4 h-4" />
                        <x-app-icon x-show="openFaq === 1" x-cloak name="minus" class="w-4 h-4 text-[var(--color-accent-text)]" />
                    </span>
                </button>
                <div id="faq-answer-1"
                     x-show="openFaq === 1"
                     class="mt-4 pt-4 border-t border-[var(--color-rule)] text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Your project is engineered by our premier technical team, never outsourced to unvetted freelancers or junior-only teams. Every project is scoped, designed, and reviewed directly by our core engineering leadership and senior architects.
                </div>
            </div>

            {{-- FAQ 2 --}}
            <div class="p-6">
                <button type="button"
                        @click="openFaq = openFaq === 2 ? null : 2"
                        :aria-expanded="openFaq === 2 ? 'true' : 'false'"
                        aria-controls="faq-answer-2"
                        class="w-full min-h-[44px] flex items-center justify-between text-left gap-4 cursor-pointer">
                    <span class="font-display text-base sm:text-lg font-bold text-[var(--color-ink)]">
                        Do we get 100% ownership of the source code and cloud infrastructure?
                    </span>
                    <span class="w-9 h-9 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center justify-center text-[var(--color-ink)] shrink-0">
                        <x-app-icon x-show="openFaq !== 2" name="plus" class="w-4 h-4" />
                        <x-app-icon x-show="openFaq === 2" x-cloak name="minus" class="w-4 h-4 text-[var(--color-accent-text)]" />
                    </span>
                </button>
                <div id="faq-answer-2"
                     x-show="openFaq === 2"
                     x-cloak
                     class="mt-4 pt-4 border-t border-[var(--color-rule)] text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Yes. We deploy directly to cloud accounts and private repositories owned by your company. Full source code, technical documentation, and administrative access are handed over with zero vendor lock-in.
                </div>
            </div>

            {{-- FAQ 3 --}}
            <div class="p-6">
                <button type="button"
                        @click="openFaq = openFaq === 3 ? null : 3"
                        :aria-expanded="openFaq === 3 ? 'true' : 'false'"
                        aria-controls="faq-answer-3"
                        class="w-full min-h-[44px] flex items-center justify-between text-left gap-4 cursor-pointer">
                    <span class="font-display text-base sm:text-lg font-bold text-[var(--color-ink)]">
                        What is the typical delivery timeline for a project?
                    </span>
                    <span class="w-9 h-9 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center justify-center text-[var(--color-ink)] shrink-0">
                        <x-app-icon x-show="openFaq !== 3" name="plus" class="w-4 h-4" />
                        <x-app-icon x-show="openFaq === 3" x-cloak name="minus" class="w-4 h-4 text-[var(--color-accent-text)]" />
                    </span>
                </button>
                <div id="faq-answer-3"
                     x-show="openFaq === 3"
                     x-cloak
                     class="mt-4 pt-4 border-t border-[var(--color-rule)] text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Most functional business platforms, operational portals, and system improvements are delivered within 2 to 4 weeks through structured weekly iterations with transparent review checkpoints.
                </div>
            </div>

            {{-- FAQ 4 --}}
            <div class="p-6">
                <button type="button"
                        @click="openFaq = openFaq === 4 ? null : 4"
                        :aria-expanded="openFaq === 4 ? 'true' : 'false'"
                        aria-controls="faq-answer-4"
                        class="w-full min-h-[44px] flex items-center justify-between text-left gap-4 cursor-pointer">
                    <span class="font-display text-base sm:text-lg font-bold text-[var(--color-ink)]">
                        Is our engagement protected by an official corporate legal entity?
                    </span>
                    <span class="w-9 h-9 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center justify-center text-[var(--color-ink)] shrink-0">
                        <x-app-icon x-show="openFaq !== 4" name="plus" class="w-4 h-4" />
                        <x-app-icon x-show="openFaq === 4" x-cloak name="minus" class="w-4 h-4 text-[var(--color-accent-text)]" />
                    </span>
                </button>
                <div id="faq-answer-4"
                     x-show="openFaq === 4"
                     x-cloak
                     class="mt-4 pt-4 border-t border-[var(--color-rule)] text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Yes. All engagements are legally contracted under {{ $studio['legal_name'] }} with bilateral Non-Disclosure Agreements (NDA) and formal service agreements protecting your confidentiality and business interests.
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
