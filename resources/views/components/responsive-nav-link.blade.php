@props(['active'])
<a {{ $attributes->class(['block rounded-xl px-3 py-3 text-base font-semibold transition', 'bg-brand-ice text-brand-blue' => $active ?? false, 'text-heading hover:bg-surface-2' => ! ($active ?? false)]) }}>{{ $slot }}</a>
