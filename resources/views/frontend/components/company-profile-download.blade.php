@php
    $studioData = $studio ?? \App\Support\StudioContext::fromSettings($settings ?? collect());
    $pdfUrl = $studioData['company_profile_pdf_url'];
@endphp

@if(!empty($pdfUrl))
<div class="surface-panel p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
    <div class="flex items-start gap-4">
        <div class="w-11 h-11 rounded-[var(--radius-control)] bg-[var(--color-accent-soft)] border border-[var(--color-rule)] flex items-center justify-center text-[var(--color-accent-text)] shrink-0">
            <x-app-icon name="file_text" class="w-5 h-5" />
        </div>
        <div>
            <p class="text-xs font-medium text-[var(--color-accent-text)]">Official Studio Document</p>
            <h3 class="text-lg font-bold text-[var(--color-ink)] mt-0.5">
                Accelerate Lab Company Profile
            </h3>
            <p class="text-sm text-[var(--color-ink-muted)] mt-1 max-w-md">
                Overview of our engineering methodology, technical capabilities, and corporate entity details in PDF format.
            </p>
        </div>
    </div>

    <a href="{{ $pdfUrl }}"
       target="_blank"
       rel="noopener noreferrer"
       download
       class="btn-editorial btn-editorial-primary shrink-0 w-full sm:w-auto">
        <x-app-icon name="download" class="w-4 h-4" />
        <span>Download Company Profile (PDF)</span>
    </a>
</div>
@endif
