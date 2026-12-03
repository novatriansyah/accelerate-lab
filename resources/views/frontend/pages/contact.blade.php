@extends('frontend.components.layout', [
    'title' => $title ?? 'Contact Us - Accelerate Lab',
    'description' => $description ?? 'Get in touch with Accelerate Lab. Start a project, request a consultation, or ask about our custom software engineering and cloud architecture services.'
])

@php
    $requestedService = trim((string) request('service', ''));
    $selectedServiceTitle = old('service_interest', '');
    if ($selectedServiceTitle === '' && $requestedService !== '' && isset($services)) {
        $matchedService = $services->first(fn ($srv) => $srv->slug === $requestedService || strcasecmp($srv->title, $requestedService) === 0);
        if ($matchedService) {
            $selectedServiceTitle = $matchedService->title;
        }
    }
    $selectedTimeline = old('timeline', '');
    $contactWaUrl = $studio['whatsapp_url']('Hello Accelerate Lab! I would like to discuss a new project.');
    $defaultIntakeMode = ($errors->any() || $requestedService !== '') ? 'inquiry' : 'wizard';
@endphp

@section('content')

<section class="pt-12 pb-12 md:pt-16 md:pb-14 border-b border-[var(--color-rule)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <aside class="lg:col-span-3">
                <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--color-accent-text)]">
                    Technical Consultation
                </p>
                <p class="text-sm text-[var(--color-ink-muted)] mt-2.5 leading-relaxed">
                    Direct scoping with senior engineering leadership under {{ $studio['legal_name'] }}.
                </p>
            </aside>

            <div class="lg:col-span-9 lg:border-l lg:border-[var(--color-rule)] lg:pl-12">
                <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.25rem] font-bold tracking-[-0.03em] leading-[1.08] text-[var(--color-ink)] max-w-[20ch]">
                    Start a Conversation About Your Project
                </h1>

                <p class="text-base sm:text-lg text-[var(--color-ink-muted)] leading-relaxed mt-5 max-w-[60ch]">
                    Planning a custom software platform, workflow automation, or cloud architecture upgrade? Talk directly with our senior engineering team to scope architecture, timeline, and realistic investment.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            {{-- Left Column: WhatsApp Fast Track & Entity Details --}}
            <div class="lg:col-span-4 space-y-6">
                <div class="surface-panel p-6 sm:p-7">
                    <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--color-accent-text)]">
                        Fast Response via WhatsApp
                    </p>
                    <p class="font-display text-lg font-bold text-[var(--color-ink)] mt-1">
                        Direct Consultation with Technical Lead
                    </p>
                    <p class="text-sm text-[var(--color-ink-muted)] mt-2 leading-relaxed">
                        Message our engineering desk directly for rapid scoping questions or scheduling a 15-minute discovery session.
                    </p>
                    <div class="mt-5">
                        <a href="{{ $contactWaUrl }}" target="_blank" rel="noopener noreferrer" class="btn-editorial btn-editorial-whatsapp w-full">
                            <x-app-icon name="whatsapp" class="w-4 h-4" />
                            <span>Chat Directly via WhatsApp</span>
                        </a>
                    </div>
                </div>

                <div class="surface-panel p-6 sm:p-7 space-y-6">
                    <div>
                        <h2 class="font-display text-xl font-bold text-[var(--color-ink)]">
                            {{ $studio['legal_name'] }}
                        </h2>
                        <p class="text-xs font-mono text-[var(--color-ink-muted)] mt-1">
                            Operating Legal Entity &middot; Accelerate Lab
                        </p>
                    </div>

                    <dl class="pt-5 border-t border-[var(--color-rule)] space-y-4">
                        <div class="flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center justify-center text-[var(--color-accent-text)] shrink-0">
                                <x-app-icon name="mail" class="w-4 h-4" />
                            </span>
                            <div>
                                <dt class="font-mono text-xs uppercase text-[var(--color-ink-muted)]">Electronic Mail</dt>
                                <dd class="mt-0.5">
                                    <a href="mailto:{{ $studio['email'] }}" class="min-h-[44px] inline-flex items-center text-sm sm:text-base font-semibold text-[var(--color-ink)] hover:text-[var(--color-accent-text)] transition-colors">
                                        {{ $studio['email'] }}
                                    </a>
                                </dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center justify-center text-[var(--color-accent-text)] shrink-0">
                                <x-app-icon name="phone" class="w-4 h-4" />
                            </span>
                            <div>
                                <dt class="font-mono text-xs uppercase text-[var(--color-ink-muted)]">WhatsApp Hotline</dt>
                                <dd class="mt-0.5">
                                    <a href="https://wa.me/{{ $studio['whatsapp_digits'] }}" target="_blank" rel="noopener noreferrer" class="min-h-[44px] inline-flex items-center text-sm sm:text-base font-semibold text-[var(--color-ink)] hover:text-[var(--color-accent-text)] transition-colors">
                                        {{ $studio['phone_display'] }}
                                    </a>
                                </dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-[var(--radius-control)] border border-[var(--color-rule)] bg-[var(--color-paper-2)] flex items-center justify-center text-[var(--color-accent-text)] shrink-0">
                                <x-app-icon name="location" class="w-4 h-4" />
                            </span>
                            <div>
                                <dt class="font-mono text-xs uppercase text-[var(--color-ink-muted)]">Studio Location</dt>
                                <dd class="mt-0.5 text-sm sm:text-base font-semibold text-[var(--color-ink)]">
                                    {{ $studio['city'] }}
                                </dd>
                            </div>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Right Column: Unified Project Intake (Guided Scoping Wizard + Direct Brief Tab Switcher) --}}
            <div class="lg:col-span-8">
                <div id="unified-intake-panel"
                     x-data="{ intakeMode: '{{ $defaultIntakeMode }}' }">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <span class="font-mono text-xs uppercase text-[var(--color-ink-muted)]">
                            Consultation Intake
                        </span>
                        <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Consultation intake mode">
                            <button type="button"
                                    role="tab"
                                    @click="intakeMode = 'wizard'"
                                    :aria-selected="intakeMode === 'wizard' ? 'true' : 'false'"
                                    class="min-h-[44px] px-4 py-2 rounded-[var(--radius-control)] text-xs font-semibold transition-colors cursor-pointer"
                                    :class="intakeMode === 'wizard' ? 'bg-[var(--color-accent)] text-[var(--color-accent-ink)]' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)]'">
                                Guided Scoping Wizard
                            </button>
                            <button type="button"
                                    role="tab"
                                    @click="intakeMode = 'inquiry'"
                                    :aria-selected="intakeMode === 'inquiry' ? 'true' : 'false'"
                                    class="min-h-[44px] px-4 py-2 rounded-[var(--radius-control)] text-xs font-semibold transition-colors cursor-pointer"
                                    :class="intakeMode === 'inquiry' ? 'bg-[var(--color-accent)] text-[var(--color-accent-ink)]' : 'bg-[var(--color-surface)] text-[var(--color-ink-muted)] border border-[var(--color-rule)] hover:text-[var(--color-ink)]'">
                                Direct Written Brief
                            </button>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="mb-4 p-4 rounded-[var(--radius-control)] border border-[var(--color-accent)] bg-[var(--color-accent-soft)] text-[var(--color-ink)] text-sm" role="status">
                            <strong class="block font-semibold">Inquiry Received</strong>
                            <span class="block mt-1 text-[var(--color-ink-muted)]">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 p-4 rounded-[var(--radius-control)] border border-[var(--color-danger)] bg-red-500/10 text-sm" role="alert">
                            <p class="font-semibold text-[var(--color-danger)]">Please review the highlighted fields below.</p>
                        </div>
                    @endif

                    {{-- Mode 1: Guided Interactive Scoping Wizard (mounts single surface-panel inside component) --}}
                    <div id="scoping-wizard" x-show="intakeMode === 'wizard'">
                        <x-project-estimator />
                    </div>

                    {{-- Mode 2: Direct Written Inquiry Form --}}
                    <div x-show="intakeMode === 'inquiry'" @if($defaultIntakeMode !== 'inquiry') x-cloak @endif class="surface-panel p-6 sm:p-8 lg:p-10">
                        <h2 class="font-display text-2xl font-bold text-[var(--color-ink)] mb-2">
                            Send Project Inquiry
                        </h2>
                        <p class="text-sm text-[var(--color-ink-muted)] mb-6">
                            Share your requirements below and we will respond within one business day.
                        </p>

                        <form method="POST" action="{{ route('contact.store') }}" class="space-y-5" data-loading-submit novalidate>
                            @csrf

                            <div class="hidden" aria-hidden="true" style="display: none;">
                                <input type="text" name="my_favorite_color" tabindex="-1" autocomplete="off" />
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="name" class="block font-mono text-xs font-semibold uppercase text-[var(--color-ink)] mb-2">
                                        Full Name *
                                    </label>
                                    <input type="text"
                                           id="name"
                                           name="name"
                                           value="{{ old('name') }}"
                                           required
                                           placeholder="Nova Triansyah"
                                           @if($errors->has('name')) aria-invalid="true" aria-describedby="error-name" @endif
                                           class="editorial-input">
                                    @error('name')
                                        <p id="error-name" class="mt-1.5 text-xs font-medium text-[var(--color-danger)]">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="block font-mono text-xs font-semibold uppercase text-[var(--color-ink)] mb-2">
                                        Work Email *
                                    </label>
                                    <input type="email"
                                           id="email"
                                           name="email"
                                           value="{{ old('email') }}"
                                           required
                                           placeholder="nova@company.com"
                                           @if($errors->has('email')) aria-invalid="true" aria-describedby="error-email" @endif
                                           class="editorial-input">
                                    @error('email')
                                        <p id="error-email" class="mt-1.5 text-xs font-medium text-[var(--color-danger)]">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="company" class="block font-mono text-xs font-semibold uppercase text-[var(--color-ink)] mb-2">
                                        Company / Organization
                                    </label>
                                    <input type="text" id="company" name="company" value="{{ old('company') }}" placeholder="PT Nusantara Digital" class="editorial-input">
                                </div>

                                <div>
                                    <label for="phone" class="block font-mono text-xs font-semibold uppercase text-[var(--color-ink)] mb-2">
                                        Phone / WhatsApp Number
                                    </label>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+62 812..." class="editorial-input">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="service_interest" class="block font-mono text-xs font-semibold uppercase text-[var(--color-ink)] mb-2">
                                        Primary Interest
                                    </label>
                                    <select id="service_interest" name="service_interest" class="editorial-input">
                                        @if(isset($services) && $services->isNotEmpty())
                                            @foreach($services as $srv)
                                                <option value="{{ $srv->title }}" @selected($selectedServiceTitle === $srv->title)>{{ $srv->title }}</option>
                                            @endforeach
                                        @else
                                            <option value="Custom Web Applications" @selected($selectedServiceTitle === 'Custom Web Applications')>Custom Web Applications</option>
                                            <option value="Mobile App Development" @selected($selectedServiceTitle === 'Mobile App Development')>Mobile App Development</option>
                                            <option value="Cloud Architecture & DevOps" @selected($selectedServiceTitle === 'Cloud Architecture & DevOps')>Cloud Architecture &amp; DevOps</option>
                                            <option value="UI/UX Product Design" @selected($selectedServiceTitle === 'UI/UX Product Design')>UI/UX Product Design</option>
                                        @endif
                                        <option value="System Modernization" @selected($selectedServiceTitle === 'System Modernization')>System Modernization</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="timeline" class="block font-mono text-xs font-semibold uppercase text-[var(--color-ink)] mb-2">
                                        Expected Timeline
                                    </label>
                                    <select id="timeline" name="timeline" class="editorial-input">
                                        <option value="Immediate (< 1 Month)" @selected($selectedTimeline === 'Immediate (< 1 Month)')>Immediate (&lt; 1 Month)</option>
                                        <option value="1 - 3 Months" @selected($selectedTimeline === '1 - 3 Months')>1 - 3 Months</option>
                                        <option value="3 - 6 Months" @selected($selectedTimeline === '3 - 6 Months')>3 - 6 Months</option>
                                        <option value="Exploratory / Discovery" @selected($selectedTimeline === 'Exploratory / Discovery')>Exploratory / Discovery</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="message" class="block font-mono text-xs font-semibold uppercase text-[var(--color-ink)] mb-2">
                                    Project Overview &amp; Scope
                                </label>
                                <textarea id="message"
                                          name="message"
                                          rows="5"
                                          placeholder="Briefly describe your goals, current workflow challenges, key capabilities, and target timeline..."
                                          @if($errors->has('message')) aria-invalid="true" aria-describedby="error-message" @endif
                                          class="editorial-input min-h-[140px] resize-y">{{ old('message') }}</textarea>
                                @error('message')
                                    <p id="error-message" class="mt-1.5 text-xs font-medium text-[var(--color-danger)]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="btn-editorial btn-editorial-primary w-full">
                                    <span>Submit Consultation Inquiry</span>
                                    <x-app-icon name="arrow-right" class="w-4 h-4" />
                                </button>
                                <p class="text-center text-xs text-[var(--color-ink-muted)] mt-4">
                                    Bilateral Non-Disclosure Guaranteed. Your technical brief remains strictly confidential.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('frontend.components.engagement-models')

@endsection
