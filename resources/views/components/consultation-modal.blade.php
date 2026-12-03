@php
    $studioData = $studio ?? \App\Support\StudioContext::fromSettings($settings ?? collect());
    $consultationWaUrl = ($studioData['whatsapp_url'])('Hello Accelerate Lab! I would like to schedule a free 15-minute consultation to discuss my project idea and timeline.');
@endphp

<div id="consultation-modal"
     x-cloak
     x-data="{ open: false }"
     @open-consultation-modal.window="open = true"
     @keydown.escape.window="open = false"
     class="relative z-50">

    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/50 backdrop-blur-xs"
         x-cloak></div>

    <div x-show="open"
         role="dialog"
         aria-modal="true"
         aria-labelledby="consultation-modal-title"
         x-trap="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-3"
         class="fixed inset-0 z-10 overflow-y-auto flex items-center justify-center p-4 sm:p-6"
         x-cloak>

        <div @click.outside="open = false"
             class="surface-panel relative w-full max-w-lg p-6 sm:p-8 shadow-xl">

            <button @click="open = false"
                    type="button"
                    aria-label="Close consultation modal"
                    class="absolute top-4 right-4 min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-[var(--radius-control)] text-[var(--color-ink-muted)] hover:text-[var(--color-ink)] hover:bg-[var(--color-paper-2)] transition-colors">
                <x-app-icon name="close" class="w-5 h-5" />
            </button>

            <p class="text-xs font-medium text-[var(--color-accent-text)] mb-2 inline-flex items-center gap-1.5">
                <x-app-icon name="calendar_today" class="w-4 h-4" />
                <span>15-Min Discovery Call</span>
            </p>

            <h3 id="consultation-modal-title" class="font-display text-2xl font-bold text-[var(--color-ink)] leading-tight pr-10">
                Talk Directly with our Principal Architect
            </h3>

            <p class="mt-2.5 text-sm text-[var(--color-ink-muted)] leading-relaxed">
                A 15-minute technical and strategic discovery session with our senior team. We outline your system architecture, implementation timeline, and realistic cost projections.
            </p>

            <ul class="mt-5 pt-4 border-t border-[var(--color-rule)] space-y-2.5 text-sm text-[var(--color-ink-muted)]">
                <li class="flex items-start gap-2.5">
                    <x-app-icon name="check_circle" class="w-4 h-4 text-[var(--color-accent-text)] mt-0.5" />
                    <span><strong class="text-[var(--color-ink)]">100% Free &amp; Confidential:</strong> Zero obligations</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <x-app-icon name="check_circle" class="w-4 h-4 text-[var(--color-accent-text)] mt-0.5" />
                    <span><strong class="text-[var(--color-ink)]">Direct Technical Alignment:</strong> High-level architectural consultation with senior systems engineers</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <x-app-icon name="check_circle" class="w-4 h-4 text-[var(--color-accent-text)] mt-0.5" />
                    <span><strong class="text-[var(--color-ink)]">Tech-Agnostic Advice:</strong> Best tools for your budget</span>
                </li>
            </ul>

            <div class="mt-6 flex flex-col gap-3">
                <a href="{{ $consultationWaUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn-editorial btn-editorial-whatsapp w-full">
                    <x-app-icon name="whatsapp" class="w-4 h-4" />
                    <span>Schedule via WhatsApp Chat</span>
                </a>

                <a href="/contact#scoping-wizard"
                   @click="open = false"
                   class="btn-editorial btn-editorial-outline w-full">
                    <x-app-icon name="mail" class="w-4 h-4" />
                    <span>Use the Interactive Scoping Wizard</span>
                </a>
            </div>
        </div>
    </div>
</div>
