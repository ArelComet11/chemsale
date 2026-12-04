@props(['value'])
<span {{ $attributes }}>Rp&nbsp;{{ number_format((float) $value, 0, ',', '.') }}</span>
