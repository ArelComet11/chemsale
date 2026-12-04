@props(['name', 'bag' => 'default'])
@error($name, $bag)
    <p {{ $attributes->merge(['class' => 'field-error']) }} role="alert">
        <x-heroicon-m-exclamation-circle class="h-4 w-4" /> {{ $message }}
    </p>
@enderror
