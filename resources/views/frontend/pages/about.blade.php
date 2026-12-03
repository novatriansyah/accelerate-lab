@extends('frontend.components.layout', [
    'title' => $title ?? 'About Accelerate Lab - Our Story, Mission & Team',
    'description' => $description ?? 'Learn about Accelerate Lab (PT Akselerasi Digital Mandiri), a boutique digital engineering studio. Discover our mission, core values, and engineering philosophy.'
])

@section('content')

{{-- About Hero & Principles Metric Strip --}}
<section class="pt-10 pb-12 md:pt-14 md:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                Who We Are &amp; Why We Build
            </p>

            <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.25rem] font-bold tracking-[-0.03em] leading-[1.08] text-[var(--color-ink)] mt-3">
                Engineering Without Compromise.
            </h1>

            <p class="text-base sm:text-lg text-[var(--color-ink-muted)] leading-relaxed mt-5">
                Accelerate Lab is a boutique digital engineering studio under {{ $studio['legal_name'] }}. We build dependable software, high-performance web systems, and custom operational platforms for ambitious organizations.
            </p>
        </div>

        <dl class="mt-10 pt-8 border-t border-[var(--color-rule)] grid grid-cols-2 lg:grid-cols-4 gap-6">
            @if(isset($stats) && $stats->isNotEmpty())
                @foreach($stats as $stat)
                    <div>
                        <dt class="font-display text-3xl font-bold text-[var(--color-ink)] tabular-nums">
                            {{ $stat->value }}@if($stat->unit)<span class="text-sm font-mono font-medium text-[var(--color-accent-text)] ml-1">{{ $stat->unit }}</span>@endif
                        </dt>
                        <dd class="text-sm text-[var(--color-ink-muted)] mt-1">{{ $stat->label }}</dd>
                    </div>
                @endforeach
            @else
                <div>
                    <dt class="font-display text-3xl font-bold text-[var(--color-ink)]">TDD</dt>
                    <dd class="text-sm text-[var(--color-ink-muted)] mt-1">Test-First Engineering</dd>
                </div>
                <div>
                    <dt class="font-display text-3xl font-bold text-[var(--color-ink)] tabular-nums">100<span class="text-sm font-mono font-medium text-[var(--color-accent-text)] ml-0.5">%</span></dt>
                    <dd class="text-sm text-[var(--color-ink-muted)] mt-1">Client Code Ownership</dd>
                </div>
                <div>
                    <dt class="font-display text-3xl font-bold text-[var(--color-ink)]">NDA</dt>
                    <dd class="text-sm text-[var(--color-ink-muted)] mt-1">Available for All Projects</dd>
                </div>
                <div>
                    <dt class="font-display text-3xl font-bold text-[var(--color-ink)]">Zero</dt>
                    <dd class="text-sm text-[var(--color-ink-muted)] mt-1">Zero Tech Debt Policy</dd>
                </div>
            @endif
        </dl>
    </div>
</section>

{{-- Trust & Compliance Signals Strip --}}
@include('frontend.components.trust-signals')

{{-- Our Core Manifesto --}}
<section class="py-16 md:py-20 border-t border-[var(--color-rule)] motion-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="surface-panel p-6 sm:p-10 lg:p-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-5">
                    <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                        Our Core Manifesto
                    </p>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)] mt-2 mb-5">
                        Practical Engineering for Real Business Results.
                    </h2>
                    <p class="text-sm sm:text-base text-[var(--color-ink-muted)] leading-relaxed mb-6">
                        Many digital initiatives fail because of fragile, rushed solutions that break under operational load. At Accelerate Lab, we practice disciplined engineering, clean architecture, and automated verification from day one so your software investment compounds safely.
                    </p>
                    <div class="flex flex-wrap gap-2 text-xs font-mono">
                        <span class="px-3 py-1.5 rounded-[var(--radius-control)] bg-[var(--color-paper-2)] border border-[var(--color-rule)] text-[var(--color-ink)]">Zero Tech Debt Policy</span>
                        <span class="px-3 py-1.5 rounded-[var(--radius-control)] bg-[var(--color-paper-2)] border border-[var(--color-rule)] text-[var(--color-ink)]">Strict TDD Enforced</span>
                        <span class="px-3 py-1.5 rounded-[var(--radius-control)] bg-[var(--color-accent-soft)] border border-[var(--color-rule)] text-[var(--color-accent-text)]" data-entity="Official Legal Entity">
                            Official Legal Entity: {{ $studio['legal_name'] }}
                        </span>
                    </div>
                </div>

                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="surface-well p-5 border border-[var(--color-rule)]">
                        <p class="font-mono text-xs font-bold text-[var(--color-accent-text)]">01</p>
                        <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mt-2 mb-1.5">Speed &amp; Efficiency</h3>
                        <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">Integrated architectures that eliminate sluggish workflows and keep transactions fast.</p>
                    </div>
                    <div class="surface-well p-5 border border-[var(--color-rule)]">
                        <p class="font-mono text-xs font-bold text-[var(--color-accent-text)]">02</p>
                        <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mt-2 mb-1.5">Resilience &amp; Security</h3>
                        <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">Proactive automated testing and secure data practices to maintain round-the-clock reliability.</p>
                    </div>
                    <div class="surface-well p-5 border border-[var(--color-rule)]">
                        <p class="font-mono text-xs font-bold text-[var(--color-accent-text)]">03</p>
                        <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mt-2 mb-1.5">High-Conversion Design</h3>
                        <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">Intuitive interfaces and clear interactions that simplify everyday work and lift adoption.</p>
                    </div>
                    <div class="surface-well p-5 border border-[var(--color-rule)]">
                        <p class="font-mono text-xs font-bold text-[var(--color-accent-text)]">04</p>
                        <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mt-2 mb-1.5">Clarity &amp; Real ROI</h3>
                        <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">Transparent milestones, clear accountability, and steady focus on measurable business outcomes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Vision, Mission & Culture --}}
<section class="py-16 md:py-20 border-t border-[var(--color-rule)] bg-[var(--color-paper-2)]/50 motion-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                Purpose &amp; Direction
            </p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)] mt-2">
                Vision, Mission &amp; Culture
            </h2>
            <p class="text-sm sm:text-base text-[var(--color-ink-muted)] mt-3">
                Grounded goals and working principles that guide everything we engineer.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <article class="surface-panel p-6 sm:p-8">
                <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--color-accent-text)] mb-2">Our Vision</p>
                <h3 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">Where We Are Headed</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    To be the most dependable digital engineering partner for growing businesses. We build software that works smoothly, looks great, and creates real value.
                </p>
            </article>

            <article class="surface-panel p-6 sm:p-8">
                <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--color-accent-text)] mb-2">Our Mission</p>
                <h3 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">What We Deliver Every Day</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    To deliver clean, fast, and secure digital products with honest timelines, clear communication, and complete ownership for our clients.
                </p>
            </article>

            <article class="surface-panel p-6 sm:p-8">
                <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--color-accent-text)] mb-2">Studio Culture</p>
                <h3 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">How We Work Together</h3>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                    Build it right the first time, be helpful rather than intimidating, and always keep commitments.
                </p>
            </article>
        </div>
    </div>
</section>

{{-- Company Profile Download Band --}}
@include('frontend.components.company-profile-download')

{{-- Core Values --}}
<section class="py-16 md:py-20 border-t border-[var(--color-rule)] motion-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                The Pillars
            </p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)] mt-2">
                Core Values
            </h2>
            <p class="text-sm sm:text-base text-[var(--color-ink-muted)] mt-3">
                The guiding principles that dictate how we architect systems and treat client partnerships.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @if(isset($coreValues) && $coreValues->isNotEmpty())
                @foreach($coreValues as $value)
                    <article class="surface-panel p-6">
                        <span class="w-10 h-10 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] inline-flex items-center justify-center text-[var(--color-accent-text)] mb-4">
                            <x-app-icon name="check_circle" class="w-5 h-5" />
                        </span>
                        <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mb-2">{{ $value->title }}</h3>
                        <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">{{ $value->description }}</p>
                    </article>
                @endforeach
            @else
                <article class="surface-panel p-6">
                    <span class="w-10 h-10 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] inline-flex items-center justify-center text-[var(--color-accent-text)] mb-4">
                        <x-app-icon name="code" class="w-5 h-5" />
                    </span>
                    <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mb-2">Quality Over Hype</h3>
                    <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                        Clean code, fast loading speeds, and solid architecture, without unnecessary technical jargon or overcomplicated solutions.
                    </p>
                </article>
                <article class="surface-panel p-6">
                    <span class="w-10 h-10 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] inline-flex items-center justify-center text-[var(--color-accent-text)] mb-4">
                        <x-app-icon name="mail" class="w-5 h-5" />
                    </span>
                    <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mb-2">Honest &amp; Clear Communication</h3>
                    <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                        No corporate buzzwords or hidden fees. Realistic estimates and plain terms.
                    </p>
                </article>
                <article class="surface-panel p-6">
                    <span class="w-10 h-10 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] inline-flex items-center justify-center text-[var(--color-accent-text)] mb-4">
                        <x-app-icon name="shield" class="w-5 h-5" />
                    </span>
                    <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mb-2">100% Client Ownership</h3>
                    <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                        Everything we build belongs to the client with zero vendor lock-in.
                    </p>
                </article>
                <article class="surface-panel p-6">
                    <span class="w-10 h-10 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] inline-flex items-center justify-center text-[var(--color-accent-text)] mb-4">
                        <x-app-icon name="check_circle" class="w-5 h-5" />
                    </span>
                    <h3 class="font-display text-lg font-bold text-[var(--color-ink)] mb-2">Reliability &amp; Care</h3>
                    <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                        Thorough testing, meeting deadlines, and dependable long-term support.
                    </p>
                </article>
            @endif
        </div>
    </div>
</section>

{{-- Milestones Timeline --}}
@if(isset($milestones) && $milestones->isNotEmpty())
<section class="py-16 md:py-20 border-t border-[var(--color-rule)] motion-reveal">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                The Journey
            </p>
            <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)] mt-2">
                Milestones
            </h2>
            <p class="text-sm sm:text-base text-[var(--color-ink-muted)] mt-3">
                Key achievements on our path to dependable software engineering.
            </p>
        </div>

        <div class="surface-panel divide-y divide-[var(--color-rule)]">
            @foreach($milestones as $milestone)
                <div class="p-6 sm:p-7 grid grid-cols-1 sm:grid-cols-12 gap-4 items-start">
                    <div class="sm:col-span-3 font-mono text-sm font-bold text-[var(--color-accent-text)]">
                        {{ $milestone->year }}
                    </div>
                    <div class="sm:col-span-9">
                        <h3 class="font-display text-lg font-bold text-[var(--color-ink)]">{{ $milestone->title }}</h3>
                        <p class="text-sm text-[var(--color-ink-muted)] mt-1.5 leading-relaxed">{{ $milestone->description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Leadership & Engineering Team --}}
@if(isset($teamMembers) && $teamMembers->isNotEmpty())
<section class="py-16 md:py-20 border-t border-[var(--color-rule)] bg-[var(--color-paper-2)]/50 motion-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                    The Minds Behind Accelerate Lab
                </p>
                <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)] mt-2">
                    Leadership &amp; Engineering
                </h2>
                <p class="text-sm sm:text-base text-[var(--color-ink-muted)] mt-3 max-w-2xl">
                    Architects, engineers, and product specialists accountable for quality from specification to handover.
                </p>
            </div>

            <a href="{{ route('contact') }}" class="btn-editorial btn-editorial-primary self-start md:self-auto">
                <span>Meet Our Engineering Team</span>
                <x-app-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($teamMembers as $member)
                @php
                    $memberImg = \App\Support\MediaUrl::resolve($member->image_path);
                @endphp
                <article class="surface-panel overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="p-6 border-b border-[var(--color-rule)] flex items-center justify-between gap-4 bg-[var(--color-paper-2)]">
                            <div class="flex items-center gap-4">
                                @if($memberImg)
                                    <img src="{{ $memberImg }}" alt="{{ $member->name }}" class="w-14 h-14 rounded-full object-cover border border-[var(--color-rule)]">
                                @else
                                    <span class="w-14 h-14 rounded-[var(--radius-control)] bg-[var(--color-accent-soft)] border border-[var(--color-rule)] flex items-center justify-center font-mono text-lg font-bold text-[var(--color-accent-text)]">
                                        {{ substr($member->name, 0, 1) }}
                                    </span>
                                @endif
                                <div>
                                    <h3 class="font-display text-lg font-bold text-[var(--color-ink)]">{{ $member->name }}</h3>
                                    <p class="font-mono text-xs text-[var(--color-accent-text)] mt-0.5">{{ $member->role }}</p>
                                </div>
                            </div>

                            @if(!empty($member->linkedin_url))
                                <a href="{{ $member->linkedin_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="LinkedIn profile for {{ $member->name }}"
                                   class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-surface)] text-[var(--color-ink-muted)] hover:text-[var(--color-accent-text)] hover:border-[var(--color-accent-text)] transition-colors shrink-0">
                                    <x-app-icon name="linkedin" class="w-4 h-4" />
                                </a>
                            @endif
                        </div>

                        <div class="p-6">
                            <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                                {{ $member->bio }}
                            </p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
