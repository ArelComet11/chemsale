@props(['messages'])
@if ($messages)
    <ul {{ $attributes->merge(['class' => 'space-y-1']) }}>
        @foreach ((array) $messages as $message)
            <li class="field-error"><x-heroicon-m-exclamation-circle class="h-4 w-4" /> {{ $message }}</li>
        @endforeach
    </ul>
@endif
