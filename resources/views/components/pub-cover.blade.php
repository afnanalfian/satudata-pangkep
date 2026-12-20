{{-- Sampul publikasi otomatis (tanpa gambar), warna mengikuti kategori sektoral --}}
@props(['p', 'ratio' => 'aspect-[3/4]'])
@php $c = $p->sector?->color ?? '#2f4bff'; $style = $p->cover_style; @endphp
@if ($p->cover)
    <img src="{{ media_url($p->cover) }}" alt="" loading="lazy" {{ $attributes->class([$ratio, 'w-full object-cover']) }}>
@else
<div {{ $attributes->class([$ratio, 'relative w-full overflow-hidden text-white']) }} style="background: {{ $c }}">
    <svg class="absolute inset-0 size-full" viewBox="0 0 300 400" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        @if ($style === 'bars')
            @foreach (range(0, 6) as $i)<rect x="{{ 20 + $i * 40 }}" y="{{ 400 - (70 + (($i * 37) % 140)) }}" width="26" height="{{ 70 + (($i * 37) % 140) }}" fill="#fff" fill-opacity="{{ .08 + ($i % 3) * .06 }}"/>@endforeach
        @elseif ($style === 'rings')
            @foreach (range(1, 6) as $i)<circle cx="250" cy="330" r="{{ $i * 34 }}" stroke="#fff" stroke-opacity="{{ .22 - $i * .025 }}" stroke-width="14" fill="none"/>@endforeach
        @elseif ($style === 'wave')
            @foreach (range(0, 5) as $i)<path d="M0 {{ 260 + $i * 24 }} C 80 {{ 220 + $i * 24 }}, 160 {{ 310 + $i * 24 }}, 300 {{ 250 + $i * 24 }}" stroke="#fff" stroke-opacity=".2" stroke-width="2" fill="none"/>@endforeach
        @else
            @foreach (range(0, 7) as $r)@foreach (range(0, 5) as $col)<rect x="{{ 20 + $col * 46 }}" y="{{ 210 + $r * 24 }}" width="38" height="16" rx="3" fill="#fff" fill-opacity="{{ (($r * 6 + $col) % 5) * .05 + .04 }}"/>@endforeach @endforeach
        @endif
        <circle cx="262" cy="40" r="70" fill="#f26b4b" fill-opacity="{{ $c === '#f26b4b' || $c === '#dc4d2c' ? 0 : .9 }}"/>
    </svg>
    <div class="relative flex h-full flex-col p-[9%]">
        <div class="flex items-center gap-1.5 text-[9px] font-bold tracking-[0.2em] uppercase opacity-80"><img src="{{ media_url(setting('logo', 'images/logo-pangkep.png')) }}" class="size-4 object-contain" alt="">Satu Data Pangkep</div>
        <div class="mt-auto">
            <div class="mb-1 font-mono text-[10px] uppercase opacity-70">{{ $p->type_label }} · {{ $p->published_at?->year }}</div>
            <div class="font-display text-[clamp(15px,2.1vw,22px)] leading-[1.05] font-bold">{{ $p->title }}</div>
            @if ($p->subtitle)<div class="mt-1.5 text-[11px] opacity-80">{{ $p->subtitle }}</div>@endif
        </div>
    </div>
</div>
@endif
