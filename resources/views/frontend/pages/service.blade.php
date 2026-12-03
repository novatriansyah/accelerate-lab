@extends('frontend.components.layout', [
    'title' => $title ?? ($service->title . ' - Accelerate Lab'),
    'description' => $description ?? ($service->short_description ?? 'Digital engineering capabilities by Accelerate Lab.')
])

@push('schema')
<script type="application/ld+json">
{
    "{{ '@' }}context": "https://schema.org",
    "{{ '@' }}type": "Service",
    "name": {!! json_encode($service->title) !!},
    "serviceType": {!! json_encode($service->category ?? $service->title) !!},
    "description": {!! json_encode($service->short_description ?? \Illuminate\Support\Str::limit(strip_tags($service->content ?? ''), 160)) !!},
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
            "name": {!! json_encode($service->title) !!},
            "item": "{{ url('/services/' . $service->slug) }}"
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
            <span class="text-[var(--color-accent-text)]" aria-current="page">{{ $service->title }}</span>
        </nav>

        <div class="max-w-4xl">
            <p class="font-mono text-xs uppercase tracking-[0.14em] text-[var(--color-accent-text)]">
                {{ strtoupper($service->category ?? 'Engineering Capability') }}
            </p>

            <h1 class="font-display text-4xl sm:text-5xl font-bold tracking-[-0.03em] leading-[1.08] text-[var(--color-ink)] mt-3">
                {{ $service->title }}
            </h1>

            @if($service->short_description)
                <p class="text-base sm:text-lg text-[var(--color-ink-muted)] leading-relaxed mt-5 max-w-3xl">
                    {{ $service->short_description }}
                </p>
            @endif

            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a href="{{ route('contact', ['service' => $service->slug]) }}" class="btn-editorial btn-editorial-primary">
                    <span>Request Scope Consultation</span>
                    <x-app-icon name="arrow-right" class="w-4 h-4" />
                </a>
                <a href="{{ $studio['whatsapp_url']('Hello Accelerate Lab! I would like to discuss ' . $service->title . '.') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn-editorial btn-editorial-whatsapp">
                    <x-app-icon name="whatsapp" class="w-4 h-4" />
                    <span>Discuss via WhatsApp</span>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-12 md:py-16 border-t border-[var(--color-rule)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 space-y-10">
                @if(!empty($service->content))
                    <div>
                        <h2 class="font-display text-2xl font-bold text-[var(--color-ink)] mb-4">
                            Technical Specification &amp; Scope
                        </h2>
                        <div class="prose prose-slate dark:prose-invert max-w-none text-[var(--color-ink-muted)] leading-relaxed">
                            {!! $service->content !!}
                        </div>
                    </div>
                @endif

                @if(!empty($service->features) && is_array($service->features))
                    <div class="pt-8 border-t border-[var(--color-rule)]">
                        <h2 class="font-display text-2xl font-bold text-[var(--color-ink)] mb-6">
                            Core Capabilities Included
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($service->features as $feature)
                                @php
                                    $fTitle = is_array($feature) ? ($feature['title'] ?? '') : $feature;
                                    $fDesc = is_array($feature) ? ($feature['description'] ?? '') : '';
                                @endphp
                                @if(!empty($fTitle))
                                    <div class="surface-panel p-5">
                                        <h3 class="font-display text-base font-bold text-[var(--color-ink)]">
                                            {{ $fTitle }}
                                        </h3>
                                        @if(!empty($fDesc))
                                            <p class="text-sm text-[var(--color-ink-muted)] mt-1.5 leading-relaxed">
                                                {{ $fDesc }}
                                            </p>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($service->benefits) && is_array($service->benefits))
                    <div class="pt-8 border-t border-[var(--color-rule)]">
                        <h2 class="font-display text-2xl font-bold text-[var(--color-ink)] mb-5">
                            Operational Outcomes
                        </h2>
                        <ul class="space-y-3">
                            @foreach($service->benefits as $benefit)
                                @php
                                    $bText = is_array($benefit) ? ($benefit['benefit'] ?? '') : $benefit;
                                @endphp
                                @if(!empty($bText))
                                    <li class="flex items-start gap-3 text-sm sm:text-base text-[var(--color-ink)]">
                                        <x-app-icon name="check" class="w-4 h-4 text-[var(--color-accent-text)] shrink-0 mt-1" />
                                        <span>{{ $bText }}</span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(!empty($service->process) && is_array($service->process))
                    <div class="pt-8 border-t border-[var(--color-rule)]">
                        <h2 class="font-display text-2xl font-bold text-[var(--color-ink)] mb-6">
                            Delivery Process
                        </h2>
                        <div class="surface-panel divide-y divide-[var(--color-rule)]">
                            @foreach($service->process as $idx => $step)
                                @php
                                    $sTitle = is_array($step) ? ($step['title'] ?? '') : $step;
                                    $sDesc = is_array($step) ? ($step['description'] ?? '') : '';
                                @endphp
                                @if(!empty($sTitle))
                                    <div class="p-5 sm:p-6 flex items-start gap-4">
                                        <span class="font-mono text-sm font-bold text-[var(--color-accent-text)] shrink-0">
                                            {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <div>
                                            <h3 class="font-display text-base font-bold text-[var(--color-ink)]">
                                                {{ $sTitle }}
                                            </h3>
                                            @if(!empty($sDesc))
                                                <p class="text-sm text-[var(--color-ink-muted)] mt-1 leading-relaxed">
                                                    {{ $sDesc }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-4 space-y-6">
                @if(!empty($service->technologies) && is_array($service->technologies))
                    <div class="surface-panel p-6">
                        <h2 class="font-mono text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-muted)] mb-4">
                            Technical Capabilities
                        </h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($service->technologies as $tech)
                                @php
                                    $techLabel = is_array($tech) ? ($tech['name'] ?? '') : $tech;
                                @endphp
                                @if(!empty($techLabel))
                                    <span class="px-3 py-1.5 rounded-[var(--radius-control)] text-xs font-mono bg-[var(--color-paper-2)] text-[var(--color-ink)] border border-[var(--color-rule)]">
                                        {{ $techLabel }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="surface-well p-6">
                    <h2 class="font-display text-lg font-bold text-[var(--color-ink)]">
                        Direct Architecture Scoping
                    </h2>
                    <p class="text-sm text-[var(--color-ink-muted)] mt-2 leading-relaxed">
                        Consult directly with our engineering team under bilateral NDA under {{ $studio['legal_name'] }}.
                    </p>
                    <div class="mt-5 flex flex-col gap-3">
                        <a href="{{ route('contact', ['service' => $service->slug]) }}" class="btn-editorial btn-editorial-primary w-full">
                            <span>Schedule Consultation</span>
                        </a>
                        <a href="{{ $studio['whatsapp_url']('Hello Accelerate Lab! I would like to discuss ' . $service->title . '.') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn-editorial btn-editorial-outline w-full">
                            <x-app-icon name="whatsapp" class="w-4 h-4 text-[var(--color-accent-text)]" />
                            <span>Chat on WhatsApp</span>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

@endsection
