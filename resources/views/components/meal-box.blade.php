{{-- Ilustrasi kotak makan tampak atas. $v: 0 ayam, 1 salmon, 2 tahu-tempe --}}
@props(['v' => 0])
@php $v = ((int) $v) % 3; @endphp
<svg viewBox="0 0 420 318" role="img" aria-label="Kotak makan berisi nasi, lauk, sayur, dan telur" {{ $attributes }}>
    <ellipse cx="210" cy="298" rx="176" ry="12" fill="#1B3A2E" opacity=".28"/>
    <rect x="16" y="22" width="388" height="262" rx="38" fill="#1B3A2E"/>
    <rect x="24" y="26" width="372" height="250" rx="34" fill="#2F5C4A"/>
    <rect x="38" y="40" width="176" height="222" rx="24" fill="#244B3C"/>
    <rect x="226" y="40" width="156" height="104" rx="24" fill="#244B3C"/>
    <rect x="226" y="158" width="156" height="104" rx="24" fill="#244B3C"/>

    {{-- nasi --}}
    <path d="M126 78c40 0 70 22 72 62 2 44-26 86-72 86s-74-40-72-86c2-40 32-62 72-62Z" fill="#FAF8F2"/>
    <path d="M168 96c18 14 26 36 22 66-4 30-22 52-52 60 30 2 56-22 60-58 3-28-8-52-30-68Z" fill="#E9E3D0"/>
    <g fill="#CFC7AE">
        <ellipse cx="92" cy="120" rx="6" ry="2.6" transform="rotate(-30 92 120)"/><ellipse cx="122" cy="106" rx="6" ry="2.6" transform="rotate(20 122 106)"/>
        <ellipse cx="150" cy="128" rx="6" ry="2.6" transform="rotate(-50 150 128)"/><ellipse cx="102" cy="150" rx="6" ry="2.6" transform="rotate(35 102 150)"/>
        <ellipse cx="136" cy="156" rx="6" ry="2.6" transform="rotate(-15 136 156)"/><ellipse cx="86" cy="180" rx="6" ry="2.6" transform="rotate(50 86 180)"/>
        <ellipse cx="118" cy="188" rx="6" ry="2.6" transform="rotate(-35 118 188)"/><ellipse cx="150" cy="190" rx="6" ry="2.6" transform="rotate(25 150 190)"/>
        <ellipse cx="104" cy="212" rx="6" ry="2.6" transform="rotate(10 104 212)"/><ellipse cx="134" cy="132" rx="6" ry="2.6" transform="rotate(60 134 132)"/>
    </g>
    <g fill="#244B3C" opacity=".7"><circle cx="112" cy="134" r="2.2"/><circle cx="142" cy="172" r="2.2"/><circle cx="96" cy="198" r="2.2"/><circle cx="128" cy="116" r="2.2"/><circle cx="158" cy="150" r="2.2"/></g>

    {{-- lauk --}}
    @if($v === 0)
        <g transform="rotate(-8 304 92)">
            <rect x="248" y="58" width="108" height="26" rx="13" fill="#D98322"/><rect x="244" y="86" width="116" height="26" rx="13" fill="#F29A38"/><rect x="252" y="114" width="100" height="22" rx="11" fill="#D98322"/>
            <path d="M268 62v18M286 62v18M304 62v18M322 62v18M340 62v18" stroke="#9A5410" stroke-width="3" stroke-linecap="round" opacity=".55"/>
            <path d="M262 90v18M280 90v18M298 90v18M316 90v18M334 90v18" stroke="#B8641A" stroke-width="3" stroke-linecap="round" opacity=".5"/>
        </g>
    @elseif($v === 1)
        <g transform="rotate(-6 304 92)">
            <rect x="246" y="56" width="116" height="74" rx="26" fill="#F6B26B"/>
            <path d="M258 72c20 8 38-6 60 2s30 0 38-4M258 92c20 8 38-6 60 2s30 0 38-4M258 112c20 8 38-6 60 2s30 0 38-4" stroke="#FCE3C4" stroke-width="5" stroke-linecap="round" fill="none"/>
            <ellipse cx="344" cy="60" rx="14" ry="8" fill="#8BAF91"/>
        </g>
    @else
        <g>
            <rect x="248" y="58" width="44" height="40" rx="10" fill="#F2DDA8"/><rect x="298" y="60" width="44" height="40" rx="10" fill="#E8C97E" transform="rotate(8 320 80)"/>
            <rect x="262" y="100" width="44" height="34" rx="10" fill="#C98A3A" transform="rotate(-6 284 117)"/><rect x="314" y="102" width="44" height="34" rx="10" fill="#F2DDA8"/>
        </g>
    @endif

    {{-- brokoli --}}
    <rect x="296" y="214" width="14" height="32" rx="7" fill="#8BAF91"/>
    <g fill="#6F9877"><circle cx="254" cy="204" r="24"/><circle cx="288" cy="190" r="26"/><circle cx="324" cy="204" r="24"/><circle cx="270" cy="226" r="22"/><circle cx="308" cy="228" r="22"/></g>
    <g fill="#8BAF91"><circle cx="250" cy="198" r="14"/><circle cx="286" cy="184" r="15"/><circle cx="322" cy="198" r="14"/></g>

    {{-- telur --}}
    <ellipse cx="354" cy="196" rx="20" ry="26" fill="#FAF8F2" transform="rotate(14 354 196)"/>
    <circle cx="352" cy="198" r="9" fill="#F29A38"/><circle cx="349" cy="195" r="3" fill="#fff" opacity=".6"/>
</svg>
