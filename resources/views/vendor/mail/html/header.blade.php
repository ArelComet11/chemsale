{{-- Header email MOLECORA: logo PNG bila tersedia (SVG tidak didukung banyak klien email), selain itu teks brand + tagline --}}
@use('App\Support\Brand')
@props(['url'])
@php $emailLogo = is_file(public_path(Brand::DIR.'/molecora-logo.png')) ? asset(Brand::DIR.'/molecora-logo.png') : null; @endphp
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block; text-decoration: none;">
@if ($emailLogo)
<img src="{{ $emailLogo }}" class="logo" alt="{{ Brand::NAME }}" style="height: 44px; width: auto; max-height: 44px;">
@else
<span class="brand-name">{{ Brand::NAME }}</span>
@endif
<span class="brand-tagline">{{ Brand::TAGLINE }}</span>
</a>
</td>
</tr>
