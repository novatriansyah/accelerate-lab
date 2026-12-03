@php
    $studioData = $studio ?? \App\Support\StudioContext::fromSettings($settings ?? collect());
    $waUrl = ($studioData['whatsapp_url'])('Hello Accelerate Lab, I would like to discuss software engineering solutions for our business.');
@endphp

<div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-40">
    <a href="{{ $waUrl }}"
       id="whatsapp-floating-trigger"
       target="_blank"
       rel="noopener noreferrer"
       class="min-h-[48px] min-w-[48px] px-3.5 inline-flex items-center justify-center gap-2 rounded-full bg-[var(--color-whatsapp)] hover:bg-[var(--color-whatsapp-hover)] text-[var(--color-whatsapp-ink)] shadow-md border border-transparent font-semibold text-sm transition-colors"
       aria-label="Chat with us on WhatsApp">
        <x-app-icon name="whatsapp" class="w-5 h-5" />
        <span class="hidden sm:inline">WhatsApp</span>
    </a>
</div>
