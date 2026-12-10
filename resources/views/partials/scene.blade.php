@php
    $houses = [[-20,150,190],[124,120,250],[240,190,160],[426,180,285],[604,120,150],[722,130,205],[850,190,300],[1038,130,180],[1166,170,240],[1334,140,170]];
    $walls = ['#2b1c55','#33216a','#291a50','#2f1f5f'];
@endphp
<svg class="scene" viewBox="0 0 1440 420" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
    <defs>
        <radialGradient id="glow"><stop offset="0" stop-color="#ffd27d" stop-opacity=".75"/><stop offset="1" stop-color="#ffd27d" stop-opacity="0"/></radialGradient>
        <mask id="crescent"><circle cx="0" cy="0" r="30" fill="#fff"/><circle cx="13" cy="-9" r="27" fill="#000"/></mask>
    </defs>
    {{-- Members: the same two neighbours, later in the night. The moon moves on; they keep talking --}}
    @foreach ([[96, 44], [300, 92], [512, 30], [690, 70], [1010, 36], [1180, 96], [1330, 52], [214, 20], [860, 18]] as [$sx, $sy])
        <circle class="star" cx="{{ $sx }}" cy="{{ $sy }}" r="2.6" fill="#fff3d6"/>
    @endforeach
    <g class="moon"><g transform="translate(160 40)"><circle r="46" fill="#fff3d6" opacity=".12"/><circle r="30" fill="#fff1d4" mask="url(#crescent)"/></g></g>
    <path d="M0 420V270l120-40 160 30 150-70 170 60 150-50 190 60 160-60 170 50 170-30v200z" fill="#4a2c7c" opacity=".55"/>
    @foreach ($houses as $h => [$x, $w, $tall])
        @php $top = 420 - $tall; $special = in_array($h, [3, 6], true); @endphp
        <rect x="{{ $x }}" y="{{ $top }}" width="{{ $w }}" height="{{ $tall }}" fill="{{ $walls[$h % 4] }}"/>
        <rect x="{{ $x - 4 }}" y="{{ $top }}" width="{{ $w + 8 }}" height="7" fill="#3f2a7c"/>
        <path d="M{{ $x + $w * .7 }} {{ $top }}v-26m-12 0h24m-18-8h12" stroke="#3f2a7c" stroke-width="3" fill="none"/>
        @for ($row = 0; $top + 26 + $row * 46 < 400; $row++)
            @for ($col = 0; 20 + $col * 42 + 22 < $w; $col++)
                @php
                    $wx = $x + 18 + $col * 42; $wy = $top + 24 + $row * 46;
                    $lit = ($h * 7 + $row * 5 + $col * 11) % 9 === 2;
                @endphp
                @unless ($special && $row < 4)
                    <rect x="{{ $wx }}" y="{{ $wy }}" width="22" height="28" rx="2" fill="{{ $lit ? '#f3b86b' : '#1f1442' }}" @if ($lit) opacity=".85" @endif/>
                @endunless
            @endfor
        @endfor
    @endforeach

    {{-- The two windows. They are near the middle, so a phone shows them too --}}
    @foreach ([[450, 162, 1], [880, 148, -1]] as [$wx, $wy, $side])
        <circle cx="{{ $wx + 65 }}" cy="{{ $wy + 65 }}" r="150" fill="url(#glow)"/>
        <rect x="{{ $wx }}" y="{{ $wy }}" width="130" height="130" rx="6" fill="#ffd27d"/>
        <rect x="{{ $wx }}" y="{{ $wy }}" width="130" height="46" rx="6" fill="#ffe3ac"/>
        @if ($side === 1)
            {{-- Someone in an armchair, with a plant --}}
            <path d="M{{ $wx + 12 }} {{ $wy + 130 }}v-52q0-14 14-14h12v66z" fill="#b04a6e"/>
            <path d="M{{ $wx + 30 }} {{ $wy + 130 }}q-2-44 34-46 36 0 38 46z" fill="#5a2f7d"/>
            <circle cx="{{ $wx + 66 }}" cy="{{ $wy + 62 }}" r="20" fill="#8a4f3d"/>
            <path d="M{{ $wx + 45 }} {{ $wy + 62 }}q0-24 22-24 20 0 21 18-14-2-22-10-8 12-21 16z" fill="#e9e2f2"/>
            <path d="M{{ $wx + 84 }} {{ $wy + 60 }}q12 4 8 24" stroke="#2a1c47" stroke-width="5" fill="none" stroke-linecap="round"/>
            <path d="M{{ $wx + 112 }} {{ $wy + 130 }}v-26m0 8q-14-4-12-18 12 2 12 14m0 0q10-4 12-18-12 0-12 14" stroke="#2f7a56" stroke-width="4" fill="none" stroke-linecap="round"/>
        @else
            {{-- Someone by the lamp, with a cat on the sill --}}
            <path d="M{{ $wx + 14 }} {{ $wy + 30 }}h30l-8-22h-14zm15 0v100" fill="#e58a5a" stroke="#8a4f3d" stroke-width="3"/>
            <path d="M{{ $wx + 40 }} {{ $wy + 130 }}q0-46 34-48 36 2 36 48z" fill="#2f6f86"/>
            <circle cx="{{ $wx + 74 }}" cy="{{ $wy + 62 }}" r="20" fill="#d99a76"/>
            <path d="M{{ $wx + 54 }} {{ $wy + 70 }}q-6-34 20-34 26 0 22 36-4-16-20-22-14 4-22 20z" fill="#33203f"/>
            <path d="M{{ $wx + 56 }} {{ $wy + 60 }}q-12 4-8 24" stroke="#2a1c47" stroke-width="5" fill="none" stroke-linecap="round"/>
            <path d="M{{ $wx + 98 }} {{ $wy + 130 }}q-2-24 12-26l-2-10 7 6h6l7-6-1 14q6 8 2 22z" fill="#33203f"/>
        @endif
        <path d="M{{ $wx }} {{ $wy + 46 }}h130" stroke="#7a4a35" stroke-width="3" opacity=".35"/>
        <rect x="{{ $wx }}" y="{{ $wy }}" width="130" height="130" rx="6" fill="none" stroke="#1d1338" stroke-width="6"/>
        <path d="M{{ $wx - 14 }} {{ $wy + 134 }}h158m-150 0v-22m18 22v-22m18 22v-22m18 22v-22m18 22v-22m18 22v-22m18 22v-22m18 22v-22m-134 0h142" stroke="#1d1338" stroke-width="4" fill="none"/>
    @endforeach
    <path class="voice" d="M585 208C650 108 800 100 876 196" fill="none" stroke="#fff3d6" stroke-width="6" stroke-linecap="round"/>
</svg>
