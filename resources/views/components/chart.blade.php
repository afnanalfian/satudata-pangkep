{{--
    Grafik batang/garis/area (SVG via Alpine). Dengan legenda (≥2 seri), tooltip, dan tombol tampilan tabel.
    labels: array label sumbu-x. series: [['name' => .., 'color' => .., 'colors' => [..] (opsional, warna per batang), 'data' => [..]]].
--}}
@props(['type' => 'bar', 'labels' => [], 'series' => [], 'unit' => '', 'height' => 280, 'table' => true, 'percent' => false, 'pick' => null, 'caption' => null])
@php $cfg = ['type' => $type, 'labels' => array_values($labels), 'series' => array_values(array_map(fn ($s) => ['name' => $s['name'], 'color' => $s['color'], 'colors' => isset($s['colors']) ? array_values($s['colors']) : null, 'data' => array_values($s['data'])], $series)), 'unit' => $unit, 'height' => $height, 'percent' => $percent]; @endphp
<div x-data="{ view: 'chart' }" {{ $attributes->class('relative') }}>
    <div class="mb-3 flex flex-wrap items-center gap-x-4 gap-y-2">
        @if (count($series) > 1)
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                @foreach ($series as $s)
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-ink-soft"><span class="size-2.5 rounded-[3px]" style="background: {{ $s['color'] }}"></span>{{ $s['name'] }}</span>
                @endforeach
            </div>
        @elseif ($caption)
            <span class="text-xs text-muted">{{ $caption }}</span>
        @endif
        @if ($table)
            <div class="ml-auto inline-flex rounded-lg border border-line bg-mist p-0.5 text-[11px] font-semibold">
                <button type="button" x-on:click="view = 'chart'" :class="view === 'chart' ? 'bg-white text-ink shadow-sm' : 'text-muted'" class="rounded-md px-2.5 py-1">Grafik</button>
                <button type="button" x-on:click="view = 'table'" :class="view === 'table' ? 'bg-white text-ink shadow-sm' : 'text-muted'" class="rounded-md px-2.5 py-1">Tabel</button>
            </div>
        @endif
    </div>

    <div x-show="view === 'chart'" x-data="chart({{ \Illuminate\Support\Js::from($cfg) }})" class="relative select-none">
        <div x-ref="plot" x-html="svg()" x-on:mousemove="move($event)" x-on:touchmove.passive="move($event)" x-on:mouseleave="hover = null"
            @if ($pick) x-on:click="if (hover !== null) { {!! $pick !!} }" class="cursor-pointer" @endif></div>
        <div x-show="hover !== null" x-cloak class="pointer-events-none absolute top-0 z-10 min-w-[150px] -translate-x-1/2 rounded-xl border border-line bg-white/95 px-3 py-2 shadow-xl backdrop-blur"
            :style="`left: clamp(80px, ${tipLeft}%, calc(100% - 80px))`">
            <div class="text-xs font-semibold text-ink" x-text="labels[hover]"></div>
            <template x-for="s in series" :key="s.name">
                <div class="mt-1 flex items-center gap-2 text-xs text-ink-soft">
                    <span class="size-2 rounded-[2px]" :style="`background:${s.color}`"></span>
                    <span x-show="series.length > 1" x-text="s.name" class="truncate"></span>
                    <span class="ml-auto font-mono font-semibold text-ink" x-text="val(s.data[hover])"></span>
                </div>
            </template>
        </div>
    </div>

    @if ($table)
        <div x-show="view === 'table'" x-cloak class="scrollbar-thin max-h-[320px] overflow-auto rounded-xl border border-line">
            <table class="w-full text-left text-sm">
                <thead class="sticky top-0 bg-mist text-xs text-muted">
                    <tr><th class="px-3 py-2 font-semibold">Label</th>@foreach ($series as $s)<th class="px-3 py-2 text-right font-semibold">{{ $s['name'] }}</th>@endforeach</tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach (array_values($labels) as $i => $l)
                        <tr class="hover:bg-mist/60"><td class="px-3 py-1.5">{{ $l }}</td>@foreach ($series as $s)<td class="px-3 py-1.5 text-right font-mono text-[13px]">{{ angka(array_values($s['data'])[$i] ?? null, (fmod((float) (array_values($s['data'])[$i] ?? 0), 1) != 0) ? 2 : 0) }}</td>@endforeach</tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
