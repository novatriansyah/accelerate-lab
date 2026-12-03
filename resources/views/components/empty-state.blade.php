@props([
    'icon' => 'inbox',
    'title' => 'Coming Soon',
    'description' => 'This content is being prepared. Check back later.',
])

<div class="surface-panel py-12 px-6 text-center">
    <h3 class="font-display text-lg font-bold text-[var(--color-ink)] inline-flex items-center justify-center gap-2 mb-1.5">
        <x-app-icon :name="$icon ?? 'inbox'" class="w-5 h-5 text-[var(--color-accent-text)]" />
        <span>{{ $title }}</span>
    </h3>
    <p class="text-sm text-[var(--color-ink-muted)] max-w-md mx-auto leading-relaxed">{{ $description }}</p>
</div>
