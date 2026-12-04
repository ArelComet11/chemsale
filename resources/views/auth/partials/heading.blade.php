<div class="mb-8">
    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-ice text-brand-blue shadow-sm dark:bg-accent-soft dark:text-accent">
        <x-dynamic-component :component="$icon ?? 'heroicon-o-lock-closed'" class="h-6 w-6" />
    </span>
    <h1 class="mt-5 text-display-md">{{ $title }}</h1>
    @isset($subtitle)<p class="mt-2 text-ink-muted">{{ $subtitle }}</p>@endisset
</div>
