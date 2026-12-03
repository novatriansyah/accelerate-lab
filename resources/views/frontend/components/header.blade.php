<header role="banner" class="sticky top-0 z-50 border-b border-[var(--color-rule)] bg-[var(--color-paper)]/95 backdrop-blur-md">
    <div id="floating-island-navbar"
         x-data="{ isOpen: false }"
         @keydown.escape.window="isOpen = false"
         class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 md:h-[72px] flex items-center justify-between gap-4">

        {{-- Brand Wordmark --}}
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-display text-lg sm:text-xl font-bold tracking-tight text-[var(--color-ink)] min-h-[44px]" aria-label="Accelerate Lab - Home">
            <span>Accelerate</span>
            <span class="font-mono font-normal text-[var(--color-accent-text)]" aria-hidden="true">/&gt;</span>
            <span>Lab</span>
        </a>

        {{-- Desktop Navigation --}}
        <nav aria-label="Main navigation" class="hidden md:flex items-center gap-1">
            @php
                $navItems = [
                    ['label' => 'Home', 'route' => 'home', 'active' => request()->routeIs('home')],
                    ['label' => 'Services', 'route' => 'services', 'active' => request()->routeIs('services') || request()->routeIs('service')],
                    ['label' => 'Case Studies', 'route' => 'case-studies', 'active' => request()->routeIs('case-studies') || request()->routeIs('project')],
                    ['label' => 'About', 'route' => 'about', 'active' => request()->routeIs('about')],
                    ['label' => 'Contact', 'route' => 'contact', 'active' => request()->routeIs('contact')],
                ];
            @endphp
            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="px-3.5 py-2.5 min-h-[44px] inline-flex items-center text-sm font-medium whitespace-nowrap rounded-[var(--radius-control)] transition-colors {{ $item['active'] ? 'text-[var(--color-ink)] font-semibold bg-[var(--color-paper-2)]' : 'text-[var(--color-ink-muted)] hover:text-[var(--color-ink)] hover:bg-[var(--color-paper-2)]/60' }}"
                   @if($item['active']) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Desktop Actions --}}
        <div class="hidden md:flex items-center gap-3">
            <button id="theme-toggle-btn"
                    onclick="toggleTheme()"
                    type="button"
                    class="theme-toggle-btn min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-[var(--radius-control)] border border-[var(--color-rule)] text-[var(--color-ink-muted)] hover:text-[var(--color-ink)] hover:border-[var(--color-rule-strong)] transition-colors"
                    aria-label="Toggle dark mode">
                <x-app-icon name="sun" class="hidden dark:block w-4 h-4" />
                <x-app-icon name="moon" class="block dark:hidden w-4 h-4" />
            </button>

            <a href="{{ route('contact') }}" class="btn-editorial btn-editorial-primary">
                Schedule Consultation
            </a>
        </div>

        {{-- Mobile Actions --}}
        <div class="flex items-center gap-2 md:hidden">
            <button onclick="toggleTheme()"
                    type="button"
                    class="theme-toggle-btn min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-[var(--radius-control)] border border-[var(--color-rule)] text-[var(--color-ink)]"
                    aria-label="Toggle dark mode">
                <x-app-icon name="sun" class="hidden dark:block w-4 h-4" />
                <x-app-icon name="moon" class="block dark:hidden w-4 h-4" />
            </button>
            <button @click="isOpen = !isOpen"
                    type="button"
                    :aria-expanded="isOpen ? 'true' : 'false'"
                    aria-controls="mobile-nav-drawer"
                    class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-[var(--radius-control)] border border-[var(--color-rule)] text-[var(--color-ink)]"
                    aria-label="Toggle Menu">
                <x-app-icon name="menu" x-show="!isOpen" class="w-5 h-5" />
                <x-app-icon name="close" x-show="isOpen" x-cloak class="w-5 h-5" />
            </button>
        </div>

        {{-- Mobile Focus-Trapped Navigation Drawer --}}
        <div id="mobile-nav-drawer"
             x-show="isOpen"
             x-cloak
             x-trap="isOpen"
             @click.away="isOpen = false"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="fixed inset-x-0 top-16 z-50 border-b border-[var(--color-rule)] bg-[var(--color-paper)] px-4 py-5 shadow-lg md:hidden">
            <nav aria-label="Mobile navigation" class="flex flex-col gap-1">
                <a href="{{ route('home') }}" @click="isOpen = false" class="min-h-[44px] px-3 flex items-center text-base font-medium text-[var(--color-ink)] rounded-[var(--radius-control)] hover:bg-[var(--color-paper-2)]">Home</a>
                <a href="{{ route('services') }}" @click="isOpen = false" class="min-h-[44px] px-3 flex items-center text-base font-medium text-[var(--color-ink)] rounded-[var(--radius-control)] hover:bg-[var(--color-paper-2)]">Services</a>
                <a href="{{ route('case-studies') }}" @click="isOpen = false" class="min-h-[44px] px-3 flex items-center text-base font-medium text-[var(--color-ink)] rounded-[var(--radius-control)] hover:bg-[var(--color-paper-2)]">Case Studies</a>
                <a href="{{ route('about') }}" @click="isOpen = false" class="min-h-[44px] px-3 flex items-center text-base font-medium text-[var(--color-ink)] rounded-[var(--radius-control)] hover:bg-[var(--color-paper-2)]">About</a>
                <a href="{{ route('contact') }}" @click="isOpen = false" class="min-h-[44px] px-3 flex items-center text-base font-medium text-[var(--color-ink)] rounded-[var(--radius-control)] hover:bg-[var(--color-paper-2)]">Contact</a>
                <div class="pt-4 mt-2 border-t border-[var(--color-rule)]">
                    <a href="{{ route('contact') }}" @click="isOpen = false" class="btn-editorial btn-editorial-primary w-full">
                        Schedule Consultation
                    </a>
                </div>
            </nav>
        </div>
    </div>
</header>
