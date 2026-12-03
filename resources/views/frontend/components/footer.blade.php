@php
    $studioData = $studio ?? \App\Support\StudioContext::fromSettings($settings ?? collect());
    $footerServices = ($globalServices ?? collect())->take(6);
    if ($footerServices->isEmpty() && \Illuminate\Support\Facades\Schema::hasTable('services')) {
        $footerServices = \App\Models\Service::orderBy('sort_order')->take(6)->get(['title', 'slug']);
    }

    $legalName = $studioData['legal_name'];
    $footerEmail = $studioData['email'];
    $footerCity = $studioData['city'];
    $footerLinkedin = $studioData['linkedin_url'];
    $footerWaUrl = ($studioData['whatsapp_url'])('Hello Accelerate Lab! I would like to discuss a software engineering and architecture project.');
@endphp

<footer class="mt-20 border-t border-[var(--color-rule)] bg-[var(--color-paper)] text-[var(--color-ink)]">
    {{-- Closing Conversion Band --}}
    <div class="border-b border-[var(--color-rule)] bg-[var(--color-paper-2)]/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                <div class="lg:col-span-7">
                    <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight text-[var(--color-ink)] leading-[1.15]">
                        Ready to build software your operations can rely on?
                    </h2>
                    <p class="mt-4 text-base text-[var(--color-ink-muted)] max-w-[60ch] leading-relaxed">
                        Partner with our dedicated engineering team today. From operational web platforms to automated business workflows with full repository ownership.
                    </p>
                </div>
                <div class="lg:col-span-5 flex flex-wrap items-center lg:justify-end gap-3">
                    <a href="{{ route('contact') }}" class="btn-editorial btn-editorial-primary">
                        Schedule Consultation
                    </a>
                    <a href="{{ $footerWaUrl }}" target="_blank" rel="noopener noreferrer" class="btn-editorial btn-editorial-whatsapp">
                        <x-app-icon name="whatsapp" class="w-4 h-4" />
                        <span>Chat WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Structured Editorial Footer Grid --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
            {{-- Brand & Legal Entity --}}
            <div class="lg:col-span-5 space-y-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-display text-xl font-bold tracking-tight text-[var(--color-ink)]" aria-label="Accelerate Lab - Home">
                    <span>Accelerate</span>
                    <span class="font-mono font-normal text-[var(--color-accent-text)]" aria-hidden="true">/&gt;</span>
                    <span>Lab</span>
                </a>
                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed max-w-md">
                    A founder-led digital engineering studio designing operational software, cloud infrastructure, and interfaces with test-first rigor.
                </p>
                <dl class="pt-2 space-y-1.5 text-xs text-[var(--color-ink-muted)]">
                    <div class="flex flex-wrap gap-x-2">
                        <dt class="font-semibold text-[var(--color-ink)]">Legal Entity:</dt>
                        <dd>{{ $legalName }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-x-2">
                        <dt class="font-semibold text-[var(--color-ink)]">Location:</dt>
                        <dd>{{ $footerCity }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-x-2">
                        <dt class="font-semibold text-[var(--color-ink)]">Email:</dt>
                        <dd><a href="mailto:{{ $footerEmail }}" class="hover:text-[var(--color-accent-text)] underline underline-offset-4">{{ $footerEmail }}</a></dd>
                    </div>
                </dl>
                <p class="text-xs text-[var(--color-ink-muted)] pt-1">
                    Accelerate Lab is a registered trademark and digital engineering studio operated by {{ $legalName }}.
                </p>
            </div>

            {{-- Capabilities --}}
            <div class="lg:col-span-3 space-y-3">
                <h3 class="text-sm font-semibold text-[var(--color-ink)]">Capabilities</h3>
                <ul class="space-y-2 text-sm text-[var(--color-ink-muted)]">
                    @forelse($footerServices as $service)
                        <li>
                            <a href="{{ route('service', $service->slug) }}" class="inline-flex items-center min-h-[36px] hover:text-[var(--color-accent-text)] transition-colors">
                                {{ $service->title }}
                            </a>
                        </li>
                    @empty
                        <li><a href="{{ route('services') }}" class="hover:text-[var(--color-accent-text)]">Web Application Development</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-[var(--color-accent-text)]">Cloud Architecture</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-[var(--color-accent-text)]">Mobile App Development</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-[var(--color-accent-text)]">UI/UX Design</a></li>
                    @endforelse
                </ul>
            </div>

            {{-- Studio --}}
            <div class="lg:col-span-2 space-y-3">
                <h3 class="text-sm font-semibold text-[var(--color-ink)]">Studio</h3>
                <ul class="space-y-2 text-sm text-[var(--color-ink-muted)]">
                    <li><a href="{{ route('about') }}" class="inline-flex items-center min-h-[36px] hover:text-[var(--color-accent-text)] transition-colors">About Us</a></li>
                    <li><a href="{{ route('case-studies') }}" class="inline-flex items-center min-h-[36px] hover:text-[var(--color-accent-text)] transition-colors">Case Studies</a></li>
                    <li><a href="{{ route('careers') }}" class="inline-flex items-center min-h-[36px] hover:text-[var(--color-accent-text)] transition-colors">Careers</a></li>
                    <li><a href="{{ route('blog') }}" class="inline-flex items-center min-h-[36px] hover:text-[var(--color-accent-text)] transition-colors">Engineering Notes</a></li>
                    <li><a href="{{ route('contact') }}" class="inline-flex items-center min-h-[36px] hover:text-[var(--color-accent-text)] transition-colors">Contact</a></li>
                </ul>
            </div>

            {{-- Legal & Social --}}
            <div class="lg:col-span-2 space-y-3">
                <h3 class="text-sm font-semibold text-[var(--color-ink)]">Legal &amp; Connect</h3>
                <ul class="space-y-2 text-sm text-[var(--color-ink-muted)]">
                    <li><a href="{{ route('privacy-policy') }}" class="inline-flex items-center min-h-[36px] hover:text-[var(--color-accent-text)] transition-colors">Privacy Policy</a></li>
                    <li><a href="{{ route('terms-of-service') }}" class="inline-flex items-center min-h-[36px] hover:text-[var(--color-accent-text)] transition-colors">Terms of Service</a></li>
                    <li class="pt-2 flex items-center gap-2">
                        <a href="{{ $footerLinkedin }}" target="_blank" rel="noopener noreferrer" class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-[var(--radius-control)] border border-[var(--color-rule)] text-[var(--color-ink-muted)] hover:text-[var(--color-accent-text)] hover:border-[var(--color-rule-strong)] transition-colors" aria-label="Accelerate Lab on LinkedIn">
                            <x-app-icon name="linkedin" class="w-4 h-4" />
                        </a>
                        <a href="https://github.com" target="_blank" rel="noopener noreferrer" class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-[var(--radius-control)] border border-[var(--color-rule)] text-[var(--color-ink-muted)] hover:text-[var(--color-accent-text)] hover:border-[var(--color-rule-strong)] transition-colors" aria-label="Accelerate Lab on GitHub">
                            <x-app-icon name="github" class="w-4 h-4" />
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Colophon --}}
        <div class="mt-12 pt-6 border-t border-[var(--color-rule)] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-[var(--color-ink-muted)]">
            <span>&copy; {{ date('Y') }} {{ $legalName }}</span>
            <span>Operated in {{ $footerCity }}</span>
        </div>
    </div>
</footer>
