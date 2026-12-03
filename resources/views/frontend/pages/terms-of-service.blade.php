@extends('frontend.components.layout', [
    'title' => $title ?? 'Terms of Service - Accelerate Lab',
    'description' => $description ?? 'Read the terms of service for Accelerate Lab and PT Akselerasi Digital Mandiri.'
])

@section('content')

<section class="pt-10 pb-16 md:pt-14 md:pb-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                Legal &amp; Governance
            </p>
            <h1 class="font-display text-3xl sm:text-5xl font-bold tracking-[-0.03em] text-[var(--color-ink)] mt-2 mb-3">
                Terms of Service
            </h1>
            <p class="font-mono text-xs text-[var(--color-ink-muted)]">
                Effective Date: January 1, 2025 &middot; Last Updated: December 2026
            </p>
        </div>

        <div class="surface-panel p-6 sm:p-10 space-y-8 text-[var(--color-ink-muted)] leading-relaxed text-sm sm:text-base">
            <div>
                <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">1. Agreement to Terms</h2>
                <p>
                    These Terms of Service constitute a legally binding agreement made between you and <strong class="text-[var(--color-ink)]">{{ $studio['legal_name'] }}</strong> (&ldquo;Accelerate Lab&rdquo;, &ldquo;we&rdquo;, &ldquo;us&rdquo;, or &ldquo;our&rdquo;), concerning your access to and use of our website, applications, and digital engineering consulting services.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">2. Engineering &amp; Development Services</h2>
                <p>
                    All commercial software engineering engagements, custom development sprints, and architecture audits provided by Accelerate Lab are governed by executed Master Services Agreements (MSAs) and Statements of Work (SOWs). In any conflict between these general website terms and an executed SOW, the executed SOW prevails.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">3. Intellectual Property Rights</h2>
                <p class="mb-3">
                    Unless agreed otherwise in writing:
                </p>
                <ul class="list-disc list-inside space-y-2 text-sm pl-2">
                    <li><strong class="text-[var(--color-ink)]">Website Materials:</strong> Brand marks, editorial text, and presentation materials published on this site belong to {{ $studio['legal_name'] }}.</li>
                    <li><strong class="text-[var(--color-ink)]">Client Deliverables:</strong> Upon full milestone settlement under an executed agreement, bespoke software source code, database schemas, and client assets transfer 100% to the client.</li>
                </ul>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">4. Disclaimer of Warranties</h2>
                <p>
                    Informational pages on this public website are provided on an &ldquo;as-is&rdquo; and &ldquo;as-available&rdquo; basis. Production SLAs and support obligations apply specifically as documented in formal client service contracts.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">5. Limitation of Liability</h2>
                <p>
                    To the maximum extent permitted by applicable law, neither {{ $studio['legal_name'] }} nor its directors, employees, or contractors shall be liable for indirect, incidental, consequential, or punitive damages arising from informational browsing of this website.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">6. Governing Law &amp; Jurisdiction</h2>
                <p>
                    These Terms and related disputes shall be governed by the laws of the <strong class="text-[var(--color-ink)]">Republic of Indonesia</strong>, subject to the jurisdiction of the applicable courts in Jakarta, Indonesia.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">7. Contact Information</h2>
                <p class="mb-3">
                    To clarify terms or request legal entity documentation, contact:
                </p>
                <dl class="surface-well p-4 border border-[var(--color-rule)] font-mono text-xs text-[var(--color-ink)] space-y-1.5">
                    <div><strong class="font-semibold">{{ $studio['legal_name'] }}</strong></div>
                    <div>Email: <a href="mailto:{{ $studio['email'] }}" class="text-[var(--color-accent-text)] hover:underline">{{ $studio['email'] }}</a></div>
                    <div>WhatsApp: {{ $studio['phone_display'] }}</div>
                    <div>Location: {{ $studio['city'] }}</div>
                </dl>
            </div>
        </div>
    </div>
</section>

@endsection
