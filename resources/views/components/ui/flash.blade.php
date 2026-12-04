{{-- Notifikasi toast global: session flash + Alpine store('toast') --}}
@php
    $initial = collect([
        session('success') ? ['message' => session('success'), 'type' => 'success'] : null,
        session('error') ? ['message' => session('error'), 'type' => 'danger'] : null,
        session('status') && ! in_array(session('status'), ['profile-updated', 'password-updated', 'verification-link-sent'], true)
            ? ['message' => session('status'), 'type' => 'success'] : null,
    ])->filter()->values();
@endphp

<div x-data
     x-init="@js($initial).forEach(t => $store.toast.push(t.message, t.type))"
     class="pointer-events-none fixed inset-x-0 top-[calc(var(--mc-nav-h)+.75rem)] z-[60] flex flex-col items-center gap-2 px-4 sm:inset-x-auto sm:right-6 sm:items-end"
     aria-live="polite" role="status">
    <template x-for="t in $store.toast.items" :key="t.id">
        <div x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-6"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0 translate-x-6"
             class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-2xl border border-line bg-surface p-4 shadow-lift">
            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full"
                  :class="t.type === 'danger' ? 'bg-danger-soft text-danger-ink' : 'bg-success-soft text-success-ink'">
                <template x-if="t.type === 'danger'"><x-heroicon-m-exclamation-triangle class="h-4 w-4" /></template>
                <template x-if="t.type !== 'danger'"><x-heroicon-m-check class="h-4 w-4" /></template>
            </span>
            <p class="flex-1 text-sm font-medium text-heading" x-text="t.message"></p>
            <button type="button" class="text-ink-muted transition hover:text-heading" @click="$store.toast.dismiss(t.id)" aria-label="Tutup notifikasi">
                <x-heroicon-m-x-mark class="h-4 w-4" />
            </button>
        </div>
    </template>
</div>
