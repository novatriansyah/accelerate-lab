<section id="engagement-models" class="py-16 md:py-20 border-t border-[var(--color-rule)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
            <div class="max-w-2xl">
                <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)]">
                    Engagement Models &amp; Milestone Structure
                </h2>
                <p class="mt-3 text-base text-[var(--color-ink-muted)] leading-relaxed max-w-[65ch]">
                    Every collaboration is scoped upfront by senior engineering leadership under {{ $studio['legal_name'] }} with defined deliverables, weekly staging sign-off, and full source ownership.
                </p>
            </div>
            <a href="{{ route('contact') }}#scoping-wizard" class="btn-editorial btn-editorial-primary shrink-0">
                <span>Request Formal Scope Estimate</span>
                <x-app-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        <div class="surface-panel overflow-hidden grid grid-cols-1 lg:grid-cols-3 divide-y lg:divide-y-0 lg:divide-x divide-[var(--color-rule)]">
            <article class="p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <h3 class="font-display text-xl font-bold text-[var(--color-ink)]">
                        Fixed-Scope MVP Sprint
                    </h3>
                    <p class="mt-2.5 text-sm text-[var(--color-ink-muted)] leading-relaxed max-w-[65ch]">
                        Structured 2 to 4 week build cycles tailored for clearly defined operational portals, client dashboards, or focused service integrations.
                    </p>
                </div>
                <dl class="mt-6 pt-5 border-t border-[var(--color-rule)] space-y-2.5 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-[var(--color-ink-muted)]">Billing Cadence</dt>
                        <dd class="font-medium text-[var(--color-ink)] text-right">Fixed Milestone Sign-off</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-[var(--color-ink-muted)]">Ideal For</dt>
                        <dd class="font-medium text-[var(--color-ink)] text-right">Defined Product Releases</dd>
                    </div>
                </dl>
            </article>

            <article class="p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <h3 class="font-display text-xl font-bold text-[var(--color-ink)]">
                        Dedicated Engineering Retainer
                    </h3>
                    <p class="mt-2.5 text-sm text-[var(--color-ink-muted)] leading-relaxed max-w-[65ch]">
                        Reserved monthly engineering capacity for continuous product iteration, architectural upgrades, and priority production governance.
                    </p>
                </div>
                <dl class="mt-6 pt-5 border-t border-[var(--color-rule)] space-y-2.5 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-[var(--color-ink-muted)]">Billing Cadence</dt>
                        <dd class="font-medium text-[var(--color-ink)] text-right">Monthly Capacity Agreement</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-[var(--color-ink-muted)]">Ideal For</dt>
                        <dd class="font-medium text-[var(--color-ink)] text-right">Ongoing Growth &amp; SLAs</dd>
                    </div>
                </dl>
            </article>

            <article class="p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <h3 class="font-display text-xl font-bold text-[var(--color-ink)]">
                        Architecture &amp; System Audit
                    </h3>
                    <p class="mt-2.5 text-sm text-[var(--color-ink-muted)] leading-relaxed max-w-[65ch]">
                        Focused diagnostic engagement to review performance bottlenecks, security boundaries, and modernization readiness prior to a full build.
                    </p>
                </div>
                <dl class="mt-6 pt-5 border-t border-[var(--color-rule)] space-y-2.5 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-[var(--color-ink-muted)]">Deliverable</dt>
                        <dd class="font-medium text-[var(--color-ink)] text-right">Written Roadmap &amp; Risk Matrix</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-[var(--color-ink-muted)]">Ideal For</dt>
                        <dd class="font-medium text-[var(--color-ink)] text-right">Pre-Rebuild Clarity</dd>
                    </div>
                </dl>
            </article>
        </div>

        <div class="mt-6 surface-panel p-6 sm:p-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-5">
                    <h3 class="font-display text-lg font-bold text-[var(--color-ink)]">
                        Milestone Governance &amp; Intellectual Property
                    </h3>
                    <p class="mt-1.5 text-sm text-[var(--color-ink-muted)] max-w-[65ch]">
                        Contracted under {{ $studio['legal_name'] }} with 100% IP transfer upon completion and clear progress checkpoints at each phase.
                    </p>
                </div>
                <ol class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[var(--color-rule)] border-t lg:border-t-0 lg:border-l border-[var(--color-rule)] pt-4 lg:pt-0 lg:pl-6 text-xs font-mono text-[var(--color-ink)]">
                    <li class="px-4 py-3">
                        1. Discovery &amp; Architecture Sign-off
                    </li>
                    <li class="px-4 py-3">
                        2. Weekly Build Checkpoints
                    </li>
                    <li class="px-4 py-3">
                        3. UAT &amp; Production Handover
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>
