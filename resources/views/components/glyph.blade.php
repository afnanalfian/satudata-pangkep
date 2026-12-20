{{-- Ilustrasi abstrak bertema data (SVG buatan sendiri) --}}
@props(['name' => 'grid', 'color' => '#2f4bff'])
<svg viewBox="0 0 160 160" fill="none" {{ $attributes }} aria-hidden="true">
    <rect x="4" y="4" width="152" height="152" rx="28" fill="{{ $color }}" fill-opacity=".06" stroke="{{ $color }}" stroke-opacity=".18"/>
    @switch($name)
        @case('bars')
            @foreach ([[30, 70], [52, 45], [74, 92], [96, 60], [118, 110]] as $i => [$x, $h])
                <rect class="grow-y" style="--d:{{ $i * 90 }}ms;transform-box:fill-box" x="{{ $x }}" y="{{ 130 - $h }}" width="14" height="{{ $h }}" rx="4" fill="{{ $i === 4 ? '#f26b4b' : $color }}" fill-opacity="{{ $i === 4 ? 1 : .35 + $i * .15 }}"/>
            @endforeach
            <path d="M24 130h112" stroke="#10131c" stroke-opacity=".25" stroke-width="2"/>
            @break
        @case('layers')
            @foreach ([0, 1, 2] as $i)
                <path d="M80 {{ 46 + $i * 24 }} 128 {{ 66 + $i * 24 }} 80 {{ 86 + $i * 24 }} 32 {{ 66 + $i * 24 }}Z" fill="{{ $i === 0 ? '#f26b4b' : $color }}" fill-opacity="{{ $i === 0 ? .9 : .25 + $i * .2 }}" stroke="#fff" stroke-width="2" class="animate-float" style="animation-delay: {{ $i * .4 }}s"/>
            @endforeach
            @break
        @case('nodes')
            <path d="M40 50 80 80 120 46M80 80 56 120M80 80l44 36" stroke="{{ $color }}" stroke-opacity=".4" stroke-width="2" stroke-dasharray="4 5"/>
            @foreach ([[40, 50, 10], [120, 46, 9], [56, 120, 8], [124, 116, 10]] as [$x, $y, $r])
                <circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $r }}" fill="#fff" stroke="{{ $color }}" stroke-width="3"/>
            @endforeach
            <circle cx="80" cy="80" r="18" fill="{{ $color }}"/><circle cx="80" cy="80" r="26" stroke="#f26b4b" stroke-width="2" class="origin-center animate-ping" style="transform-box:fill-box;animation-duration:2.5s"/>
            @break
        @case('donut')
            <circle cx="80" cy="80" r="46" stroke="{{ $color }}" stroke-opacity=".15" stroke-width="20"/>
            <circle cx="80" cy="80" r="46" stroke="{{ $color }}" stroke-width="20" stroke-dasharray="180 400" transform="rotate(-90 80 80)"/>
            <circle cx="80" cy="80" r="46" stroke="#f26b4b" stroke-width="20" stroke-dasharray="60 400" stroke-dashoffset="-186" transform="rotate(-90 80 80)"/>
            @break
        @case('doc')
            <rect x="44" y="28" width="72" height="96" rx="10" fill="#fff" stroke="{{ $color }}" stroke-width="2.5" class="animate-float"/>
            @foreach ([0, 1, 2, 3] as $i)<rect x="56" y="{{ 46 + $i * 14 }}" width="{{ [48, 36, 44, 28][$i] }}" height="6" rx="3" fill="{{ $i === 0 ? '#f26b4b' : $color }}" fill-opacity="{{ $i === 0 ? 1 : .3 }}"/>@endforeach
            <path d="M56 112l12-10 10 6 16-14" stroke="{{ $color }}" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            @break
        @case('flow')
            <rect x="24" y="40" width="40" height="28" rx="8" fill="{{ $color }}" fill-opacity=".25"/><rect x="24" y="92" width="40" height="28" rx="8" fill="{{ $color }}" fill-opacity=".25"/>
            <rect x="100" y="64" width="40" height="32" rx="8" fill="{{ $color }}"/>
            <path d="M64 54c20 0 16 26 36 26M64 106c20 0 16-26 36-26" stroke="#f26b4b" stroke-width="2.5" stroke-dasharray="5 5"><animate attributeName="stroke-dashoffset" from="20" to="0" dur="1s" repeatCount="indefinite"/></path>
            @break
        @default
            @foreach (range(0, 4) as $r)
                @foreach (range(0, 4) as $c)
                    <rect x="{{ 26 + $c * 22 }}" y="{{ 26 + $r * 22 }}" width="16" height="16" rx="4" fill="{{ ($r * 5 + $c) % 7 === 3 ? '#f26b4b' : $color }}" fill-opacity="{{ ($r * 5 + $c) % 7 === 3 ? 1 : (0.1 + (($r + $c) % 4) * 0.2) }}"/>
                @endforeach
            @endforeach
    @endswitch
</svg>
