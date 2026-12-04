@props(['active'])
<a {{ $attributes->merge(['class' => 'nav-link']) }} @if($active ?? false) aria-current="page" @endif>{{ $slot }}</a>
