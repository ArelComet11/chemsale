{{-- Ilustrasi laboratorium (SVG orisinal, tanpa gambar eksternal) --}}
<svg viewBox="0 0 520 460" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi peralatan laboratorium dan molekul kimia">
    <defs>
        <linearGradient id="hx-liquid" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#16B8C9" stop-opacity=".95"/>
            <stop offset="1" stop-color="#1677B8" stop-opacity=".95"/>
        </linearGradient>
        <linearGradient id="hx-glass" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#FFFFFF" stop-opacity=".22"/>
            <stop offset="1" stop-color="#FFFFFF" stop-opacity=".06"/>
        </linearGradient>
        <linearGradient id="hx-card" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#FFFFFF" stop-opacity=".16"/>
            <stop offset="1" stop-color="#FFFFFF" stop-opacity=".04"/>
        </linearGradient>
        <radialGradient id="hx-glow" cx=".5" cy=".5" r=".5">
            <stop offset="0" stop-color="#16B8C9" stop-opacity=".55"/>
            <stop offset="1" stop-color="#16B8C9" stop-opacity="0"/>
        </radialGradient>
    </defs>

    {{-- glow --}}
    <circle cx="270" cy="250" r="210" fill="url(#hx-glow)" opacity=".55"/>

    {{-- hexagon ring (berputar pelan) --}}
    <g class="origin-[270px_240px] motion-safe:animate-spin-slow" opacity=".45">
        <path d="M270 52 433 146v188L270 428 107 334V146z" stroke="#7FE3EE" stroke-opacity=".35" stroke-width="1.5" stroke-dasharray="4 8"/>
    </g>
    <path d="M270 92 398 166v148L270 388 142 314V166z" stroke="#FFFFFF" stroke-opacity=".12" stroke-width="1.5"/>

    {{-- Molekul (melayang) --}}
    <g class="motion-safe:animate-float">
        <g stroke="#9EE7F0" stroke-width="3" stroke-linecap="round" opacity=".9">
            <path d="M78 118 122 92M122 92l42 26M122 92V46"/>
        </g>
        <circle cx="122" cy="92" r="13" fill="#16B8C9"/>
        <circle cx="78" cy="118" r="9" fill="#FFFFFF"/>
        <circle cx="164" cy="118" r="9" fill="#FFFFFF"/>
        <circle cx="122" cy="46" r="9" fill="#9ED8FF"/>
    </g>
    <g class="motion-safe:animate-float-slow">
        <g stroke="#9EE7F0" stroke-width="2.5" stroke-linecap="round" opacity=".85">
            <path d="M430 86 462 104M430 86l-30 20M430 86V52"/>
        </g>
        <circle cx="430" cy="86" r="11" fill="#1677B8" stroke="#9EE7F0" stroke-width="2"/>
        <circle cx="462" cy="104" r="7" fill="#FFFFFF"/>
        <circle cx="400" cy="106" r="7" fill="#16B8C9"/>
        <circle cx="430" cy="52" r="7" fill="#FFFFFF"/>
    </g>

    {{-- Labu Erlenmeyer --}}
    <g>
        <path d="M232 150h56v62l62 118c8 15-3 32-20 32H190c-17 0-28-17-20-32l62-118z" fill="url(#hx-glass)" stroke="#FFFFFF" stroke-opacity=".55" stroke-width="3" stroke-linejoin="round"/>
        <path d="M198 270h124l28 60c8 15-3 32-20 32H190c-17 0-28-17-20-32z" fill="url(#hx-liquid)"/>
        <path d="M198 270c20-8 42 8 62 0s42-8 62 0" stroke="#FFFFFF" stroke-opacity=".5" stroke-width="2.5" fill="none"/>
        <rect x="224" y="138" width="72" height="16" rx="5" fill="#FFFFFF" fill-opacity=".85"/>
        <circle cx="232" cy="322" r="7" fill="#FFFFFF" fill-opacity=".55" class="motion-safe:animate-float"/>
        <circle cx="262" cy="300" r="4.5" fill="#FFFFFF" fill-opacity=".55" class="motion-safe:animate-float-slow"/>
        <circle cx="290" cy="330" r="5.5" fill="#FFFFFF" fill-opacity=".45" class="motion-safe:animate-float"/>
        <path d="M248 170v34" stroke="#FFFFFF" stroke-opacity=".45" stroke-width="4" stroke-linecap="round"/>
    </g>

    {{-- Tabung reaksi --}}
    <g transform="rotate(-12 384 280)">
        <rect x="364" y="186" width="40" height="160" rx="20" fill="url(#hx-glass)" stroke="#FFFFFF" stroke-opacity=".55" stroke-width="3"/>
        <path d="M367 270h34v56a17 17 0 0 1-34 0z" fill="#16B8C9" fill-opacity=".9"/>
        <rect x="358" y="178" width="52" height="12" rx="4" fill="#FFFFFF" fill-opacity=".85"/>
    </g>

    {{-- Gelas ukur --}}
    <g transform="rotate(8 140 300)">
        <path d="M110 220h60v132c0 7-6 12-12 12h-36c-7 0-12-5-12-12z" fill="url(#hx-glass)" stroke="#FFFFFF" stroke-opacity=".55" stroke-width="3"/>
        <path d="M113 300h54v52c0 5-4 9-9 9h-36c-5 0-9-4-9-9z" fill="#1677B8" fill-opacity=".9"/>
        <g stroke="#FFFFFF" stroke-opacity=".5" stroke-width="2">
            <path d="M152 240h14M156 262h10M152 284h14M156 320h10"/>
        </g>
    </g>

    {{-- Kartu info mengambang --}}
    <g class="motion-safe:animate-float-slow">
        <rect x="336" y="356" width="156" height="58" rx="14" fill="url(#hx-card)" stroke="#FFFFFF" stroke-opacity=".25"/>
        <circle cx="362" cy="385" r="12" fill="#16A36A"/>
        <path d="m356 385 4 4 8-8" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="384" y="373" width="88" height="8" rx="4" fill="#FFFFFF" fill-opacity=".8"/>
        <rect x="384" y="389" width="60" height="7" rx="3.5" fill="#FFFFFF" fill-opacity=".4"/>
    </g>
    <g class="motion-safe:animate-float">
        <rect x="28" y="330" width="132" height="54" rx="14" fill="url(#hx-card)" stroke="#FFFFFF" stroke-opacity=".25"/>
        <path d="M52 357h0" stroke="#16B8C9" stroke-width="16" stroke-linecap="round"/>
        <rect x="72" y="346" width="70" height="8" rx="4" fill="#FFFFFF" fill-opacity=".8"/>
        <rect x="72" y="361" width="46" height="7" rx="3.5" fill="#FFFFFF" fill-opacity=".4"/>
    </g>
</svg>
