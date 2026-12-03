@php
    $studioData = $studio ?? \App\Support\StudioContext::fromSettings($settings ?? collect());
    $legalName = $studioData['legal_name'];
@endphp

<section aria-label="Legal and engineering guarantees" class="border-y border-[var(--color-rule)] bg-[var(--color-paper-2)]/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-4 flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-[var(--radius-control)] bg-[var(--color-accent-soft)] border border-[var(--color-rule)] flex items-center justify-center text-[var(--color-accent-text)] shrink-0">
                    <x-app-icon name="shield" class="w-5 h-5" />
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm font-semibold text-[var(--color-ink)]">{{ $legalName }}</span>
                        <span class="px-2 py-0.5 rounded text-xs font-medium bg-[var(--color-accent-soft)] text-[var(--color-accent-text)] border border-[var(--color-rule)]">
                            Registered Entity
                        </span>
                    </div>
                    <p class="text-xs text-[var(--color-ink-muted)] mt-0.5">
                        Digital Engineering &amp; Software Studio
                    </p>
                </div>
            </div>

            <dl class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-4 gap-5 pt-4 lg:pt-0 border-t lg:border-t-0 lg:border-l border-[var(--color-rule)] lg:pl-6">
                <div>
                    <dt class="text-xs font-semibold text-[var(--color-ink)]">PDP Law Compliant</dt>
                    <dd class="text-xs text-[var(--color-ink-muted)] mt-0.5">UU PDP No. 27/2022 Standard</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--color-ink)]">Bilateral NDA Ready</dt>
                    <dd class="text-xs text-[var(--color-ink-muted)] mt-0.5">Strict Confidentiality</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--color-ink)]">100% Client Code Ownership</dt>
                    <dd class="text-xs text-[var(--color-ink-muted)] mt-0.5">Zero Vendor Lock-in</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--color-ink)]">Dedicated Engineering Support</dt>
                    <dd class="text-xs text-[var(--color-ink-muted)] mt-0.5">Guaranteed Response &lt; 2 Hours</dd>
                </div>
            </dl>
        </div>
    </div>
</section>
