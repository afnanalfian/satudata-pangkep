@php
    $pl = $i->payload ?? [];
    $palette = [$i->color, '#f26b4b', '#12a37f', '#e6a100'];
@endphp
<x-layouts.app :title="$i->title" :crumbs="['Integrasi Data' => route('integrasi'), $i->system => null]">
    <section class="border-b border-line bg-white">
        <div class="container-x flex flex-col gap-5 py-8 md:flex-row md:items-center">
            <div class="grid size-20 shrink-0 place-items-center rounded-3xl text-white shadow-xl" style="background: {{ $i->color }}"><x-dynamic-component :component="$i->icon" class="size-10" /></div>
            <div class="flex-1">
                <span class="tag bg-koral-500 text-white">Integrasi data <x-heroicon-m-chevron-right class="size-3" /></span>
                <h1 class="mt-2 font-display text-3xl leading-tight font-bold">{{ $i->title }} di Kabupaten Pangkajene dan Kepulauan</h1>
                <p class="mt-1 text-sm text-muted">Sumber: <b class="text-ink-soft">{{ $i->system }}</b> · {{ $i->system_name }} ({{ $i->owner }})</p>
            </div>
            <div class="rounded-xl border border-line bg-mist px-4 py-3 text-xs">
                <div class="flex items-center gap-1.5 font-semibold"><span @class(['size-2 rounded-full', 'animate-pulse bg-hijau' => $i->status === 'aktif', 'bg-kuning' => $i->status !== 'aktif'])></span>{{ \App\Models\Integration::STATUSES[$i->status] }}</div>
                <div class="mt-1 text-muted">Sinkron {{ $i->synced_at?->diffForHumans() }}</div>
                <div class="text-muted">Pembaruan {{ $i->refresh }}</div>
            </div>
        </div>
    </section>
    <div class="container-x space-y-5 py-8">
        @if ($i->status !== 'aktif')
            <div class="flex items-start gap-3 rounded-2xl border border-kuning/40 bg-kuning/10 p-4 text-sm text-[#6b4c00]"><x-heroicon-o-wrench-screwdriver class="mt-0.5 size-5 shrink-0" />Koneksi ke {{ $i->system }} sedang dalam pemeliharaan. Data di bawah adalah hasil sinkronisasi terakhir.</div>
        @endif
        @if (! empty($pl['stats']))
            <div class="panel grid divide-y divide-line sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-{{ min(4, count($pl['stats'])) }} lg:divide-x">
                @foreach ($pl['stats'] as $k => [$label, $value, $unit])
                    <div class="p-5">
                        <div class="text-sm text-muted">{{ $label }}</div>
                        @if (is_numeric($value))
                            <div class="mt-1 font-display text-3xl font-bold num" x-data="counter({{ $value }}, {{ fmod((float) $value, 1) ? 1 : 0 }})" x-intersect.once="run()" x-text="shown">0</div>
                        @else
                            <div class="mt-1 font-display text-3xl font-bold" style="color: {{ $i->color }}">{{ $value }}</div>
                        @endif
                        <div class="text-xs text-muted">{{ $unit }}</div>
                    </div>
                @endforeach
            </div>
        @endif
        <div class="grid gap-5 @if (! empty($pl['chart']) && (! empty($pl['share']) || ! empty($pl['table']))) xl:grid-cols-[1.5fr_1fr] @endif">
            @if (! empty($pl['chart']))
                <div class="panel p-5">
                    <div class="label-mono">Grafik</div>
                    <h2 class="mt-1 font-display text-xl font-bold">{{ $pl['chart']['title'] ?? '' }}</h2>
                    <x-chart class="mt-4" :type="$pl['chart']['type'] ?? 'bar'" :height="300" :labels="$pl['chart']['labels']"
                        :series="array_map(fn ($s, $k) => ['name' => $s['name'], 'color' => $palette[$k % 4], 'data' => $s['data']], $pl['chart']['series'], array_keys($pl['chart']['series']))" />
                </div>
            @endif
            @if (! empty($pl['share']))
                <div class="panel p-5">
                    <div class="label-mono">Persentase</div>
                    <h2 class="mt-1 mb-5 font-display text-xl font-bold">Komposisi</h2>
                    <x-donut :items="array_map(fn ($s, $k) => ['label' => $s[0], 'value' => $s[1], 'color' => $palette[$k % 4]], $pl['share'], array_keys($pl['share']))" class="!flex-col" />
                </div>
            @endif
            @if (! empty($pl['table']))
                <div class="panel overflow-hidden">
                    <div class="border-b border-line px-5 py-4"><div class="label-mono">Tabel data</div></div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-mist/70 text-xs text-muted"><tr>@foreach ($pl['table']['head'] as $h)<th class="px-5 py-2.5 text-left font-semibold">{{ $h }}</th>@endforeach</tr></thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($pl['table']['rows'] as $row)
                                    <tr class="hover:bg-mist/50">@foreach ($row as $ci => $cell)<td @class(['px-5 py-2.5', 'font-mono text-[13px]' => $ci > 0])>{{ is_numeric($cell) ? angka($cell) : $cell }}</td>@endforeach</tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
        <p class="text-sm text-muted">{{ $i->description }}</p>

        <div class="pt-4">
            <div class="label-mono mb-3">Integrasi lainnya</div>
            <div class="flex flex-wrap gap-2">
                @foreach ($others as $o)
                    <a href="{{ route('integrasi.show', $o->slug) }}" wire:navigate class="inline-flex items-center gap-2 rounded-xl border border-line bg-white px-3 py-2 text-sm font-medium hover:border-kobalt-300"><span class="size-2 rounded-full" style="background: {{ $o->color }}"></span>{{ $o->title }}</a>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.app>
