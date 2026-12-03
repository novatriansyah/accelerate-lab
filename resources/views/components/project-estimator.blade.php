@php
    $studioData = $studio ?? \App\Support\StudioContext::fromSettings($settings ?? collect());
    $cleanPhone = $studioData['whatsapp_digits'];

    $step1Options = [
        [
            'id' => 'portal',
            'title' => 'Operational Portal & Management Dashboard',
            'desc' => 'Centralized system for internal data, multi-branch operations, and real-time analytics.'
        ],
        [
            'id' => 'inventory',
            'title' => 'Inventory, Commerce & Billing System',
            'desc' => 'Automated warehouse stock control, point of sale, instant invoicing, and reconciliation.'
        ],
        [
            'id' => 'partner',
            'title' => 'Client & Partner Self-Service Portal',
            'desc' => 'Dedicated workspace for clients, vendors, and partners to track workflows and transactions.'
        ],
        [
            'id' => 'mobile',
            'title' => 'Field Team & Customer Mobile App',
            'desc' => 'Responsive, offline-resilient smartphone applications built for field operations.'
        ],
        [
            'id' => 'modernize',
            'title' => 'Legacy System Modernization & Migration',
            'desc' => 'Performance optimization, UI overhaul, and structured database migration without disruption.'
        ]
    ];

    $step2Options = [
        [
            'id' => 'spreadsheet',
            'title' => 'Operating on spreadsheets or manual workflows',
            'desc' => 'Current business operations rely on spreadsheets, manual files, or disconnected tools.'
        ],
        [
            'id' => 'ready',
            'title' => 'Specifications and workflows ready to build',
            'desc' => 'Feature requirements and business logic are defined, ready for architecture and delivery.'
        ],
        [
            'id' => 'existing',
            'title' => 'Existing system is slow, brittle, or outdated',
            'desc' => 'Current platform faces performance bottlenecks, regressions, or scalability constraints.'
        ],
        [
            'id' => 'consultation',
            'title' => 'Seeking technical guidance & architecture roadmap',
            'desc' => 'Looking to consult with a Principal Architect to define an actionable engineering strategy.'
        ]
    ];

    $timelineOptions = [
        'Fast-Track (3-5 Weeks)',
        'Standard (2-3 Months)',
        'Phased Roadmap'
    ];

    $techOptions = [
        'Principal Architect Recommendation',
        'Centralized Cloud Web Platform',
        'Native iOS & Android Mobile Apps',
        'On-Premise / Private Database Integration',
        'Unified Multi-Platform Ecosystem'
    ];
@endphp

<div x-data="projectEstimator({
        targetPhone: '{{ $cleanPhone }}',
        step1Options: {{ Illuminate\Support\Js::from($step1Options) }},
        step2Options: {{ Illuminate\Support\Js::from($step2Options) }},
        timelineOptions: {{ Illuminate\Support\Js::from($timelineOptions) }},
        techOptions: {{ Illuminate\Support\Js::from($techOptions) }}
     })"
     class="surface-panel p-6 sm:p-8 lg:p-10">

    <div class="mb-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                    Interactive Scoping Wizard
                </p>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[var(--color-ink)] mt-1">
                    Estimate Your Project Scope
                </h2>
                <p class="text-sm text-[var(--color-ink-muted)] mt-1">
                    Plain language, zero jargon. Define your project goals in four brief steps.
                </p>
            </div>
            <span class="font-mono text-xs font-semibold text-[var(--color-accent-text)]" x-text="`Step ${currentStep} of 4`"></span>
        </div>

        <div class="w-full h-1.5 rounded-full bg-[var(--color-paper-2)] overflow-hidden" role="progressbar" :aria-valuenow="currentStep" aria-valuemin="1" aria-valuemax="4">
            <div class="h-full bg-[var(--color-accent)] transition-all duration-300" :style="`width: ${(currentStep / 4) * 100}%`"></div>
        </div>
    </div>

    <form method="POST" action="{{ route('contact.store') }}" @submit="prepareSubmission" data-loading-submit>
        @csrf

        <div class="sr-only">
            <h3>Engineering Capabilities &amp; Needs</h3>
            <ul>
                @foreach ($step1Options as $option)
                    <li>{{ $option['title'] }}</li>
                @endforeach
            </ul>
            <h3>Project Readiness Stages</h3>
            <ul>
                @foreach ($step2Options as $option)
                    <li>{{ $option['title'] }}</li>
                @endforeach
            </ul>
            <h3>Deployment &amp; Architecture Options</h3>
            <ul>
                @foreach ($techOptions as $option)
                    <li>{{ $option }}</li>
                @endforeach
            </ul>
        </div>

        <input type="hidden" name="service_interest" :value="formData.service_interest">
        <input type="hidden" name="project_stage" :value="formData.project_stage">
        <input type="hidden" name="timeline" :value="formData.timeline">
        <input type="hidden" name="tech_preference" :value="formData.tech_preference">

        <div class="hidden" aria-hidden="true" style="display: none;">
            <input type="text" name="my_favorite_color" tabindex="-1" autocomplete="off" />
        </div>

        {{-- Step 1 --}}
        <div x-show="currentStep === 1" class="space-y-6">
            <div>
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)]">1. What would you like to build?</h3>
                <p class="text-sm text-[var(--color-ink-muted)] mt-1">Select the option that best matches your operational goal.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <template x-for="option in step1Options" :key="option.id">
                    <button type="button"
                            @click="formData.service_interest = option.title"
                            :aria-pressed="formData.service_interest === option.title ? 'true' : 'false'"
                            :class="formData.service_interest === option.title
                                ? 'border-[var(--color-accent)] bg-[var(--color-accent-soft)]'
                                : 'border-[var(--color-rule)] bg-[var(--color-paper-2)] hover:border-[var(--color-rule-strong)]'"
                            class="min-h-[44px] p-4 rounded-[var(--radius-control)] border text-left transition-colors flex items-start gap-3">
                        <span class="p-2 rounded-[var(--radius-control)] bg-[var(--color-surface)] border border-[var(--color-rule)] text-[var(--color-accent-text)] shrink-0">
                            <x-app-icon name="rocket_launch" class="w-4 h-4" />
                        </span>
                        <span>
                            <span class="block font-display text-sm font-bold text-[var(--color-ink)]" x-text="option.title"></span>
                            <span class="block text-xs text-[var(--color-ink-muted)] mt-1 leading-relaxed" x-text="option.desc"></span>
                        </span>
                    </button>
                </template>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="button" @click="nextStep" class="btn-editorial btn-editorial-primary">
                    <span>Continue</span>
                    <x-app-icon name="arrow-right" class="w-4 h-4" />
                </button>
            </div>
        </div>

        {{-- Step 2 --}}
        <div x-show="currentStep === 2" x-cloak class="space-y-6">
            <div>
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)]">2. What stage is your project in right now?</h3>
                <p class="text-sm text-[var(--color-ink-muted)] mt-1">Helps our engineering leads scope discovery and kickoff timelines.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <template x-for="stage in step2Options" :key="stage.id">
                    <button type="button"
                            @click="formData.project_stage = stage.title"
                            :aria-pressed="formData.project_stage === stage.title ? 'true' : 'false'"
                            :class="formData.project_stage === stage.title
                                ? 'border-[var(--color-accent)] bg-[var(--color-accent-soft)]'
                                : 'border-[var(--color-rule)] bg-[var(--color-paper-2)] hover:border-[var(--color-rule-strong)]'"
                            class="min-h-[44px] p-4 rounded-[var(--radius-control)] border text-left transition-colors flex items-start gap-3">
                        <span class="p-2 rounded-[var(--radius-control)] bg-[var(--color-surface)] border border-[var(--color-rule)] text-[var(--color-accent-text)] shrink-0">
                            <x-app-icon name="flag" class="w-4 h-4" />
                        </span>
                        <span>
                            <span class="block font-display text-sm font-bold text-[var(--color-ink)]" x-text="stage.title"></span>
                            <span class="block text-xs text-[var(--color-ink-muted)] mt-1 leading-relaxed" x-text="stage.desc"></span>
                        </span>
                    </button>
                </template>
            </div>

            <div class="pt-4 flex flex-wrap justify-between items-center gap-3">
                <button type="button" @click="prevStep" class="btn-editorial btn-editorial-outline">
                    <span>Back</span>
                </button>
                <button type="button" @click="nextStep" class="btn-editorial btn-editorial-primary">
                    <span>Continue</span>
                    <x-app-icon name="arrow-right" class="w-4 h-4" />
                </button>
            </div>
        </div>

        {{-- Step 3 --}}
        <div x-show="currentStep === 3" x-cloak class="space-y-6">
            <div>
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)]">3. Desired timeline &amp; architecture focus</h3>
                <p class="text-sm text-[var(--color-ink-muted)] mt-1">Indicate target delivery cadence and platform footprint.</p>
            </div>

            <div class="space-y-5">
                <div>
                    <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--color-ink)] mb-2.5">Desired Timeline</p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <template x-for="t in timelineOptions" :key="t">
                            <button type="button"
                                    @click="formData.timeline = t"
                                    :aria-pressed="formData.timeline === t ? 'true' : 'false'"
                                    :class="formData.timeline === t
                                        ? 'border-[var(--color-accent)] bg-[var(--color-accent)] text-white dark:text-[#080C0B]'
                                        : 'border-[var(--color-rule)] bg-[var(--color-paper-2)] text-[var(--color-ink)] hover:border-[var(--color-rule-strong)]'"
                                    class="min-h-[44px] py-2.5 px-4 rounded-[var(--radius-control)] border text-xs font-semibold text-center transition-colors">
                                <span x-text="t"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <div>
                    <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--color-ink)] mb-2.5">Deployment Architecture</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                        <template x-for="tech in techOptions" :key="tech">
                            <button type="button"
                                    @click="formData.tech_preference = tech"
                                    :aria-pressed="formData.tech_preference === tech ? 'true' : 'false'"
                                    :class="formData.tech_preference === tech
                                        ? 'border-[var(--color-accent)] bg-[var(--color-accent-soft)] text-[var(--color-accent-text)] font-semibold'
                                        : 'border-[var(--color-rule)] bg-[var(--color-paper-2)] text-[var(--color-ink-muted)] hover:text-[var(--color-ink)]'"
                                    class="min-h-[44px] py-2.5 px-3 rounded-[var(--radius-control)] border text-xs text-center transition-colors">
                                <span x-text="tech"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex flex-wrap justify-between items-center gap-3">
                <button type="button" @click="prevStep" class="btn-editorial btn-editorial-outline">
                    <span>Back</span>
                </button>
                <button type="button" @click="nextStep" class="btn-editorial btn-editorial-primary">
                    <span>Next: Review &amp; Contact</span>
                    <x-app-icon name="arrow-right" class="w-4 h-4" />
                </button>
            </div>
        </div>

        {{-- Step 4 --}}
        <div x-show="currentStep === 4" x-cloak class="space-y-6">
            <div>
                <h3 class="font-display text-lg font-bold text-[var(--color-ink)]">4. Where should we send your project outline?</h3>
                <p class="text-sm text-[var(--color-ink-muted)] mt-1">Send your scope via WhatsApp or save it directly to our engineering desk.</p>
            </div>

            <div class="surface-well p-4 sm:p-5 text-xs space-y-2 border border-[var(--color-rule)]">
                <div class="flex items-center justify-between gap-4 text-[var(--color-ink-muted)]">
                    <span>Project Scope:</span>
                    <strong class="text-[var(--color-ink)] text-right" x-text="formData.service_interest"></strong>
                </div>
                <div class="flex items-center justify-between gap-4 text-[var(--color-ink-muted)]">
                    <span>Readiness Stage:</span>
                    <strong class="text-[var(--color-ink)] text-right" x-text="formData.project_stage"></strong>
                </div>
                <div class="flex items-center justify-between gap-4 text-[var(--color-ink-muted)]">
                    <span>Estimated Turnaround:</span>
                    <strong class="text-[var(--color-ink)] text-right" x-text="formData.timeline"></strong>
                </div>
                <div class="flex items-center justify-between gap-4 text-[var(--color-ink-muted)]">
                    <span>Deployment Footprint:</span>
                    <strong class="text-[var(--color-accent-text)] font-semibold text-right" x-text="formData.tech_preference"></strong>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="estimator-name" class="block font-mono text-xs font-semibold uppercase text-[var(--color-ink)] mb-1.5">Your Name *</label>
                    <input id="estimator-name" type="text" name="name" x-model="formData.name" required placeholder="Nova Triansyah" class="editorial-input">
                </div>
                <div>
                    <label for="estimator-email" class="block font-mono text-xs font-semibold uppercase text-[var(--color-ink)] mb-1.5">Work Email *</label>
                    <input id="estimator-email" type="email" name="email" x-model="formData.email" required placeholder="nova@company.com" class="editorial-input">
                </div>
                <div>
                    <label for="estimator-phone" class="block font-mono text-xs font-semibold uppercase text-[var(--color-ink)] mb-1.5">WhatsApp / Phone</label>
                    <input id="estimator-phone" type="tel" name="phone" x-model="formData.phone" placeholder="+62 812 3456 7890" class="editorial-input">
                </div>
                <div>
                    <label for="estimator-company" class="block font-mono text-xs font-semibold uppercase text-[var(--color-ink)] mb-1.5">Company / Brand</label>
                    <input id="estimator-company" type="text" name="company" x-model="formData.company" placeholder="PT Digital Mandiri" class="editorial-input">
                </div>
            </div>

            <div>
                <label for="estimator-message" class="block font-mono text-xs font-semibold uppercase text-[var(--color-ink)] mb-1.5">
                    Project Notes <span class="font-normal lowercase text-[var(--color-ink-muted)]">(optional)</span>
                </label>
                <textarea id="estimator-message" name="message" x-model="formData.message" rows="3"
                          placeholder="Any specific features, workflows, or reference links..."
                          class="editorial-input min-h-[88px] resize-y"></textarea>
            </div>

            <div class="pt-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <button type="button" @click="openWhatsApp" class="btn-editorial btn-editorial-whatsapp w-full">
                    <x-app-icon name="whatsapp" class="w-4 h-4" />
                    <span>Send via WhatsApp</span>
                </button>
                <button type="submit" class="btn-editorial btn-editorial-primary w-full">
                    <x-app-icon name="mail" class="w-4 h-4" />
                    <span>Submit Scope Inquiry</span>
                </button>
            </div>

            <div class="flex flex-wrap justify-between items-center gap-3 pt-2">
                <button type="button" @click="prevStep" class="min-h-[44px] inline-flex items-center text-sm text-[var(--color-ink-muted)] hover:text-[var(--color-accent-text)] transition-colors">
                    &larr; Back
                </button>
                <p class="text-xs text-[var(--color-ink-muted)]">Zero spam. Protected under bilateral NDA.</p>
            </div>
        </div>
    </form>
</div>

<script>
function projectEstimator(config) {
    return {
        currentStep: 1,
        targetPhone: config.targetPhone || '6281234567890',
        step1Options: config.step1Options || [],
        step2Options: config.step2Options || [],
        timelineOptions: config.timelineOptions || [],
        techOptions: config.techOptions || [],
        formData: {
            service_interest: config.step1Options && config.step1Options[0] ? config.step1Options[0].title : 'Operational Portal & Management Dashboard',
            project_stage: config.step2Options && config.step2Options[0] ? config.step2Options[0].title : 'Operating on spreadsheets or manual workflows',
            timeline: config.timelineOptions && config.timelineOptions[0] ? config.timelineOptions[0] : 'Fast-Track (3-5 Weeks)',
            tech_preference: config.techOptions && config.techOptions[0] ? config.techOptions[0] : 'Principal Architect Recommendation',
            name: '',
            email: '',
            phone: '',
            company: '',
            message: ''
        },
        nextStep() {
            if (this.currentStep < 4) {
                this.currentStep++;
            }
        },
        prevStep() {
            if (this.currentStep > 1) {
                this.currentStep--;
            }
        },
        compileWhatsAppMessage() {
            let nameStr = this.formData.name ? ` My name is ${this.formData.name}.` : '';
            return `Hello Accelerate Lab!${nameStr}\n\nI used the project estimator on your website:\n- Scope: ${this.formData.service_interest}\n- Stage: ${this.formData.project_stage}\n- Timeline: ${this.formData.timeline}\n- Deployment: ${this.formData.tech_preference}\n\nCan we discuss scope and deliverables?`;
        },
        openWhatsApp() {
            let msg = encodeURIComponent(this.compileWhatsAppMessage());
            let url = `https://wa.me/${this.targetPhone}?text=${msg}`;
            window.open(url, '_blank');
        },
        prepareSubmission() {}
    };
}
</script>
