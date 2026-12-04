@props(['title', 'icon' => 'heroicon-o-beaker'])

<div {{ $attributes->merge(['class' => 'empty-state']) }}>
    <div class="empty-state-icon">
        <x-dynamic-component :component="$icon" />
    </div>
    <h3 class="text-lg">{{ $title }}</h3>
    @if (trim($slot) !== '')
        <div class="mt-1.5 max-w-md text-sm text-ink-muted">{{ $slot }}</div>
    @endif
    @isset($actions)
        <div class="mt-6 flex flex-wrap justify-center gap-3">{{ $actions }}</div>
    @endisset
</div>
