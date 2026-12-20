@props(['items' => [], 'unit' => '', 'center' => null, 'size' => 'max-w-[220px]'])
<div x-data="donut({{ \Illuminate\Support\Js::from(['items' => array_values($items), 'unit' => $unit]) }})" {{ $attributes->class('flex flex-col items-center gap-5 sm:flex-row') }}>
    <div class="relative w-full {{ $size }} shrink-0">
        <div x-html="svg()" x-on:mouseover="over($event)" x-on:mouseleave="hover = null" x-on:touchstart.passive="over($event)"></div>
        <div class="pointer-events-none absolute inset-0 grid place-items-center text-center">
            <div>
                <div class="font-display text-2xl font-bold num" x-text="current ? pct(current.value) : '{{ $center ?? '' }}'"></div>
                <div class="mx-auto max-w-[110px] truncate text-[11px] text-muted" x-text="current ? current.label : 'Total'"></div>
            </div>
        </div>
    </div>
    <ul class="w-full space-y-1.5 text-sm">
        <template x-for="(it, i) in items" :key="i">
            <li class="flex items-center gap-2 rounded-lg px-2 py-1 transition" :class="hover === i && 'bg-mist'" x-on:mouseenter="hover = i" x-on:mouseleave="hover = null">
                <span class="size-2.5 shrink-0 rounded-[3px]" :style="`background:${it.color}`"></span>
                <span class="min-w-0 flex-1 truncate text-ink-soft" x-text="it.label"></span>
                <span class="font-mono text-xs font-semibold" x-text="fmt(it.value)"></span>
                <span class="w-12 text-right font-mono text-[11px] text-muted" x-text="pct(it.value)"></span>
            </li>
        </template>
    </ul>
</div>
