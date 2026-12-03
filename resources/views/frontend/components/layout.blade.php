<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $studioData = $studio ?? \App\Support\StudioContext::fromSettings($settings ?? collect());
        $pageTitle = $title ?? 'Accelerate Lab - Digital Engineering Studio';
        $pageDescription = $description ?? 'Accelerate Lab is a founder-led software engineering studio building custom operational systems, cloud architectures, and interfaces for growing businesses.';
        $path = request()->getPathInfo();
        $pageCanonical = $canonical ?? (rtrim(config('app.url'), '/') . ($path === '/' ? '' : $path));
        $pageOgType = $ogType ?? 'website';
        $pageOgImage = !empty($ogImage) ? $ogImage : asset('images/og-cover.png');
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta property="og:locale" content="en_US">
    <link rel="canonical" href="{{ $pageCanonical }}">

    {{-- OpenGraph Protocol --}}
    <meta property="og:site_name" content="Accelerate Lab">
    <meta property="og:type" content="{{ $pageOgType }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $pageCanonical }}">
    <meta property="og:image" content="{{ $pageOgImage }}">
    <meta property="og:image:secure_url" content="{{ $pageOgImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="image/png">

    {{-- Twitter Cards Protocol --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageOgImage }}">

    {{-- Pre-Hydration Theme Guard --}}
    <script>
        (function() {
            try {
                var theme = localStorage.getItem('theme');
                if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>

    <style>
        [x-cloak] { display: none !important; }
    </style>

    @if (!empty($settings['google_site_verification'] ?? null))
    <meta name="google-site-verification" content="{{ $settings['google_site_verification'] }}">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- JSON-LD Organization Schema --}}
    <script type="application/ld+json">
    {
        "{{ '@' }}context": "https://schema.org",
        "{{ '@' }}type": "Organization",
        "name": "Accelerate Lab",
        "legalName": "{{ $studioData['legal_name'] }}",
        "alternateName": [
            "Accelerate Lab",
            "AccelerateLab",
            "{{ $studioData['legal_name'] }}"
        ],
        "url": "{{ config('app.url') }}",
        "logo": "{{ !empty($settings['site_logo'] ?? null) ? ((filter_var($settings['site_logo'], FILTER_VALIDATE_URL)) ? $settings['site_logo'] : asset($settings['site_logo'])) : asset('images/logo.webp') }}",
        "description": "Accelerate Lab is a digital engineering studio specializing in custom software development, cloud architecture, and product design.",
        "founder": {
            "{{ '@' }}type": "Person",
            "name": "Nova Triansyah Azis"
        },
        "contactPoint": {
            "{{ '@' }}type": "ContactPoint",
            "contactType": "sales",
            "url": "{{ url('/contact') }}"
        },
        "sameAs": [
            @if (!empty($settings['linkedin_url'] ?? null))
                "{{ $settings['linkedin_url'] }}"
            @endif
        ]
    }
    </script>
    @stack('schema')
</head>
<body class="min-h-[100dvh] flex flex-col bg-[var(--color-paper)] text-[var(--color-ink)] font-sans antialiased overflow-x-clip">

    <a href="#main-content" class="skip-link">Skip to main content</a>

    @include('frontend.components.header')

    <main id="main-content" class="flex-grow focus:outline-none" tabindex="-1">
        @yield('content')
    </main>

    @include('frontend.components.footer')

    @include('frontend.components.whatsapp-button')
    <x-consultation-modal />
</body>
</html>
