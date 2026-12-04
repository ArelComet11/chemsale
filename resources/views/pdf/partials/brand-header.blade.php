{{-- Header brand untuk dokumen PDF (DomPDF). $docTitle = judul dokumen --}}
@use('App\Support\Brand')
@php $pdfLogo = Brand::localPath('molecora-logo'); @endphp
<table style="width:100%; border:none; border-bottom:3px solid #16B8C9; margin:0 0 14px; padding:0;">
    <tr style="border:none;">
        <td style="border:none; padding:0 0 10px; vertical-align:middle;">
            @if ($pdfLogo)
                <img src="{{ $pdfLogo }}" alt="{{ Brand::NAME }}" style="height:36px;">
            @else
                <div style="font-size:20px; font-weight:bold; letter-spacing:3px; color:#102A43;">{{ Brand::NAME }}</div>
            @endif
            <div style="font-size:9px; letter-spacing:1.5px; text-transform:uppercase; color:#1677B8; margin-top:3px;">{{ Brand::TAGLINE }}</div>
        </td>
        <td style="border:none; padding:0 0 10px; text-align:right; vertical-align:middle;">
            <div style="font-size:16px; font-weight:bold; color:#102A43;">{{ $docTitle }}</div>
            @isset($docSubtitle)<div style="font-size:10px; color:#627D98; margin-top:3px;">{{ $docSubtitle }}</div>@endisset
        </td>
    </tr>
</table>
