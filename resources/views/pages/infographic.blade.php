<x-layouts.app title="Infografik" :crumbs="['Infografik' => null]">
    <x-page-hero eyebrow="Visualisasi data" title="Infografik" glyph="donut" accent="#f26b4b"
        description="Ringkasan visual ketersediaan data per kategori sektoral. Pilih sektor untuk melihat statistik, produsen data, dan daftar datanya." />

    {{-- Karusel sektor --}}
    <section class="container-x py-8" x-data="rail">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-display text-xl font-bold">Kategori sektoral</h2>
            <div class="flex gap-2">
                <button x-on:click="go(-1)" :disabled="atStart" class="grid size-9 place-items-center rounded-xl border border-line bg-white disabled:opacity-40" aria-label="Sebelumnya"><x-heroicon-m-arrow-left class="size-4" /></button>
                <button x-on:click="go(1)" :disabled="atEnd" class="grid size-9 place-items-center rounded-xl border border-line bg-white disabled:opacity-40" aria-label="Berikutnya"><x-heroicon-m-arrow-right class="size-4" /></button>
            </div>
        </div>
        <div x-ref="track" x-on:scroll.debounce.50ms="check()" class="scrollbar-none -mx-4 flex snap-x gap-3 overflow-x-auto px-4 pb-2">
            @foreach ($sectors as $i => $s)
                <a href="{{ route('infografik.sektor', $s['slug']) }}" wire:navigate class="group relative w-[220px] shrink-0 snap-start overflow-hidden rounded-2xl p-5 text-white transition hover:-translate-y-1" style="background: {{ $s['color'] }}">
                    <div class="dots-light absolute inset-0 opacity-70"></div>
                    <x-dynamic-component :component="$s['icon']" class="absolute -right-5 -bottom-5 size-28 opacity-20 transition duration-500 group-hover:scale-110 group-hover:rotate-6" />
                    <div class="relative">
                        <div class="font-mono text-xs font-bold opacity-80">{{ $s['code'] }}</div>
                        <div class="mt-8 font-display text-[18px] leading-tight font-bold">{{ $s['name'] }}</div>
                        <div class="mt-3 flex items-baseline gap-1.5"><span class="font-display text-3xl font-bold">{{ $s['total'] }}</span><span class="text-xs opacity-80">dataset</span></div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="container-x grid gap-4 pb-8 xl:grid-cols-[1.7fr_1fr]">
        <x-reveal class="panel p-5">
            <div class="label-mono">Grafik dataset prioritas pembangunan</div>
            <h3 class="mt-1 font-display text-xl font-bold">Jumlah dataset prioritas & non prioritas per sektor</h3>
            <x-chart class="mt-4" type="bar" unit="dataset" :height="320"
                :labels="array_column($sectors, 'code')"
                :series="[['name' => 'Prioritas', 'color' => '#f26b4b', 'data' => array_column($sectors, 'prioritas')], ['name' => 'Non prioritas', 'color' => '#2f4bff', 'data' => array_column($sectors, 'non_prioritas')]]" />
        </x-reveal>
        <x-reveal delay="100" class="panel p-5">
            <div class="label-mono">Komposisi katalog</div>
            <h3 class="mt-1 mb-5 font-display text-xl font-bold">Prioritas vs non prioritas</h3>
            <x-donut :center="angka($stats['total'])" :items="[['label' => 'Prioritas', 'value' => $stats['prioritas'], 'color' => '#f26b4b'], ['label' => 'Non prioritas', 'value' => $stats['non_prioritas'], 'color' => '#2f4bff']]" class="!flex-col" size="max-w-[200px]" />
            <div class="mt-5 space-y-2 border-t border-line pt-4">
                @foreach ($sectors as $s)
                    <div class="flex items-center gap-2 text-xs"><span class="w-9 rounded font-mono font-bold" style="color: {{ $s['color'] }}">{{ $s['code'] }}</span><span class="flex-1 truncate text-ink-soft">{{ $s['name'] }}</span></div>
                @endforeach
            </div>
        </x-reveal>
    </section>

    <section class="container-x grid gap-4 pb-8 lg:grid-cols-2">
        <x-reveal class="panel p-5">
            <div class="label-mono">Kelengkapan</div>
            <h3 class="mt-1 font-display text-xl font-bold">Ketersediaan data prioritas per sektor</h3>
            <ul class="mt-5 space-y-3">
                @foreach (collect($sectors)->sortByDesc(fn ($s) => $s['prioritas'] ? $s['available'] / max(1, $s['total']) : 0) as $s)
                    @php $p = round($s['available'] / max(1, $s['total']) * 100); @endphp
                    <li class="grid grid-cols-[48px_1fr_44px] items-center gap-3 text-sm">
                        <span class="font-mono text-xs font-bold" style="color: {{ $s['color'] }}">{{ $s['code'] }}</span>
                        <span class="h-2.5 overflow-hidden rounded-full bg-mist"><span class="grow-x block h-full rounded-full" style="width: {{ $p }}%; background: {{ $s['color'] }}"></span></span>
                        <span class="text-right font-mono text-xs font-semibold">{{ $p }}%</span>
                    </li>
                @endforeach
            </ul>
        </x-reveal>
        <x-reveal delay="100" class="panel p-5">
            <div class="label-mono">Label nasional</div>
            <h3 class="mt-1 font-display text-xl font-bold">Dataset pendukung SDGs per sektor</h3>
            <x-chart class="mt-4" type="bar" unit="dataset" :height="250" :table="false" :labels="array_column($sectors, 'code')" :series="[['name' => 'SDGs', 'color' => '#12a37f', 'data' => array_column($sectors, 'sdgs')]]" />
        </x-reveal>
    </section>

    @if ($infographics->isNotEmpty())
        <section class="container-x pb-4">
            <x-section-head eyebrow="Diseminasi" title="Infografis terbaru" :link="route('diseminasi', ['tipe' => 'infografis'])" />
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach ($infographics as $p)
                    <a href="{{ route('diseminasi.show', $p->slug) }}" wire:navigate class="group">
                        <div class="overflow-hidden rounded-2xl border border-line transition group-hover:-translate-y-1 group-hover:shadow-xl"><x-pub-cover :p="$p" ratio="aspect-[4/5]" /></div>
                        <div class="mt-2 text-sm font-semibold group-hover:text-kobalt-700">{{ $p->title }}</div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.app>
