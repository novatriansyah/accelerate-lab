@extends('frontend.components.layout', [
    'title' => $title ?? 'Privacy Policy - Accelerate Lab',
    'description' => $description ?? 'Read Accelerate Lab\'s privacy policy. Learn how we collect, use, and protect personal information.'
])

@section('content')

<section class="pt-10 pb-16 md:pt-14 md:pb-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                Legal &amp; Compliance
            </p>
            <h1 class="font-display text-3xl sm:text-5xl font-bold tracking-[-0.03em] text-[var(--color-ink)] mt-2 mb-3">
                Privacy Policy
            </h1>
            <p class="font-mono text-xs text-[var(--color-ink-muted)]">
                Effective Date: January 1, 2025 &middot; Last Updated: December 2026
            </p>
        </div>

        <div class="surface-panel p-6 sm:p-10 space-y-8 text-[var(--color-ink-muted)] leading-relaxed text-sm sm:text-base">
            <div>
                <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">1. Operating Entity &amp; Scope</h2>
                <p>
                    This Privacy Policy applies to the digital platforms, software services, and websites operated by <strong class="text-[var(--color-ink)]">{{ $studio['legal_name'] }}</strong> (&ldquo;Accelerate Lab&rdquo;, &ldquo;we&rdquo;, &ldquo;us&rdquo;, or &ldquo;our&rdquo;). We are committed to safeguarding the privacy of visitors, clients, and partners who interact with our services.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">2. Data We Collect</h2>
                <p class="mb-3">
                    We collect only the minimum necessary information required to evaluate client inquiries, provide architectural consulting, and deliver software services:
                </p>
                <ul class="list-disc list-inside space-y-2 text-sm pl-2">
                    <li><strong class="text-[var(--color-ink)]">Contact Inquiries:</strong> Full name, professional work email, telephone or WhatsApp number, organization name, and project scope submitted via our inquiry forms.</li>
                    <li><strong class="text-[var(--color-ink)]">Security Telemetry:</strong> Standard server request metadata strictly used for abuse prevention, service reliability, and transport security.</li>
                    <li><strong class="text-[var(--color-ink)]">Essential Storage State:</strong> Local browser storage utilized only to remember interface theme preferences (light or dark) and form CSRF tokens.</li>
                </ul>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">3. Purpose of Data Processing</h2>
                <p class="mb-3">
                    Your information is processed strictly for the following purposes:
                </p>
                <ul class="list-disc list-inside space-y-2 text-sm pl-2">
                    <li>Reviewing and responding to project scoping and technical consultation requests.</li>
                    <li>Drafting bilateral non-disclosure agreements (NDAs) and engineering service agreements.</li>
                    <li>Preventing automated form spam and maintaining application availability.</li>
                </ul>
                <p class="mt-3 font-semibold text-[var(--color-ink)]">
                    We never sell, rent, or lease personal or client data to third-party advertisers or data brokers.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">4. Data Security &amp; Storage</h2>
                <p>
                    All communication with our web platforms is encrypted in transit using modern TLS cryptographic protocols. Client engineering credentials and project briefs are maintained with strict role-based access control and least-privilege separation.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">5. Data Subject Rights</h2>
                <p>
                    In accordance with applicable personal data protection laws (including Indonesia's Law No. 27 of 2022 on Personal Data Protection / UU PDP), you have the right to request access to, correction of, or deletion of personal information held by us. To submit a request, contact <a href="mailto:{{ $studio['email'] }}" class="text-[var(--color-accent-text)] underline underline-offset-4 font-mono">{{ $studio['email'] }}</a>.
                </p>
            </div>

            <div>
                <h2 class="font-display text-xl font-bold text-[var(--color-ink)] mb-3">6. Legal Contact</h2>
                <p class="mb-3">
                    For privacy inquiries or governance requests, contact:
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
