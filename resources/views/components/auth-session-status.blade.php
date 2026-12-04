@props(['status'])
@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-success']) }}><x-heroicon-o-check-circle class="text-success-ink" /> {{ $status }}</div>
@endif
