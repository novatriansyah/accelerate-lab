@extends('frontend.components.layout', [
    'title' => $metaTitle,
    'description' => $metaDescription,
])

@push('schema')
<script type="application/ld+json">
{
    "{{ '@' }}context": "https://schema.org",
    "{{ '@' }}type": "Service",
    "name": {!! json_encode($schemaName) !!},
    "serviceType": {!! json_encode($schemaType) !!},
    "description": {!! json_encode($metaDescription) !!},
    "provider": {
        "{{ '@' }}type": "Organization",
        "name": "Accelerate Lab",
        "url": "{{ config('app.url') }}"
    },
    "areaServed": "Worldwide"
}
</script>
<script type="application/ld+json">
{
    "{{ '@' }}context": "https://schema.org",
    "{{ '@' }}type": "BreadcrumbList",
    "itemListElement": [
        {
            "{{ '@' }}type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "{{ url('/') }}"
        },
        {
            "{{ '@' }}type": "ListItem",
            "position": 2,
            "name": "Services",
            "item": "{{ url('/services') }}"
        },
        {
            "{{ '@' }}type": "ListItem",
            "position": 3,
            "name": {!! json_encode($schemaName) !!},
            "item": "{{ url('/services/' . $serviceSlug) }}"
        }
    ]
}
</script>
@endpush

@section('content')

<section class="pt-10 pb-12 md:pt-14 md:pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs font-mono text-[var(--color-ink-muted)] mb-6">
            <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center hover:text-[var(--color-accent-text)] transition-colors">Home</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('services') }}" class="min-h-[44px] inline-flex items-center hover:text-[var(--color-accent-text)] transition-colors">Services</a>
            <span aria-hidden="true">/</span>
            <span class="text-[var(--color-accent-text)]" aria-current="page">{{ $breadcrumbLabel }}</span>
        </nav>

        <div class="max-w-4xl">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                {{ $eyebrow }}
            </p>

            <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.25rem] font-bold tracking-[-0.03em] leading-[1.08] text-[var(--color-ink)] mt-3">
                {{ $headline }}
            </h1>

            <p class="text-base sm:text-lg text-[var(--color-ink-muted)] leading-relaxed mt-5 max-w-3xl">
                {{ $lead }}
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('contact', ['service' => $serviceSlug]) }}" class="btn-editorial btn-editorial-primary">
                    <span>{{ $primaryCtaLabel }}</span>
                    <x-app-icon name="arrow-right" class="w-4 h-4" />
                </a>

                <a href="{{ $studio['whatsapp_url']($whatsappMessage) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn-editorial btn-editorial-whatsapp">
                    <x-app-icon name="whatsapp" class="w-4 h-4" />
                    <span>Discuss via WhatsApp</span>
                </a>

                <a href="{{ route('case-studies') }}" class="btn-editorial btn-editorial-outline">
                    <span>Explore Case Studies</span>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-16 md:py-20 border-t border-[var(--color-rule)] motion-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                Engineering Blueprint
            </p>
            <h2 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-[var(--color-ink)] mt-2">
                {{ $sectionHeading }}
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($pillars as $pillar)
                <article class="surface-panel p-6 sm:p-7 flex flex-col justify-between">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-wider text-[var(--color-accent-text)]">
                            {{ $pillar['eyebrow'] }}
                        </p>
                        <h3 class="font-display text-xl font-bold text-[var(--color-ink)] mt-2.5 mb-3">
                            {{ $pillar['title'] }}
                        </h3>
                        <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
                            {{ $pillar['description'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="surface-well p-6 sm:p-8 mt-10">
            <h2 class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-muted)] mb-4">
                {{ $tagsHeading }}
            </h2>
            <div class="flex flex-wrap gap-2.5">
                @foreach($tags as $tag)
                    <span class="px-3.5 py-2 rounded-[var(--radius-control)] text-xs font-mono font-medium bg-[var(--color-surface)] text-[var(--color-ink)] border border-[var(--color-rule)]">
                        {{ $tag }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection
