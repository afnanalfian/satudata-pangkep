@php
    $years = $d->years();
    $matrix = $d->matrix();
    $labels = array_keys($matrix);
    $last = $years ? end($years) : null;
    $single = count($labels) <= 1;
    $pct = $d->isPercentage();
    $palette = ['#2f4bff', '#f26b4b', '#12a37f', '#e6a100', '#8f5cf0', '#0aa5c2', '#7448d6', '#dc4d2c'];
    $totals = $d->totals();
    $shortLabel = fn ($l) => \Illuminate\Support\Str::of($l)->replace('Liukang Tupabbiring', 'L. Tupabbiring')->replace('Liukang ', 'L. ')->replace('Kabupaten Pangkajene dan Kepulauan', 'Kabupaten')->toString();
    $cite = $d->organization->name.'. ('.($d->updated_at?->year).'). '.$d->title.'. Satu Data Kabupaten Pangkajene dan Kepulauan. '.route('dataset.show', $d->slug);
@endphp
<x-layouts.app :title="$d->title" :description="$d->description" :crumbs="['Dataset' => route('dataset'), \Illuminate\Support\Str::limit($d->title, 50) => null]">
    <section class="relative overflow-hidden border-b border-line bg-white">
        <div class="absolute inset-0" style="background: radial-gradient(55% 130% at 100% 0%, {{ $d->sector->color }}26 0%, transparent 62%), radial-gradient(35% 90% at 0% 100%, #2f4bff0f 0%, transparent 70%)"></div>
        <div class="absolute inset-y-0 right-0 w-1/2 dots opacity-60 [mask-image:linear-gradient(90deg,transparent,black)]"></div>
        <div class="absolute inset-x-0 bottom-0 h-[3px]" style="background: linear-gradient(90deg, {{ $d->sector->color }}, {{ $d->sector->color }}55 40%, transparent 80%)"></div>
        <div class="container-x relative py-8 md:py-10">
            <div class="flex flex-wrap items-center gap-1.5">
                <a href="{{ route('infografik.sektor', $d->sector->slug) }}" wire:navigate class="tag font-mono" style="background: {{ $d->sector->color }}14; color: {{ $d->sector->color }}">{{ $d->sector->code }} · {{ $d->sector->name }}</a>
                @if ($d->nature === 'prioritas')<span class="tag bg-koral-50 text-koral-700"><x-heroicon-s-flag class="size-3" /> Data Prioritas</span>@endif
                @if ($d->is_sdgs)<span class="tag bg-hijau/10 text-[#0b7a5e]">SDGs</span>@endif
                @if ($d->is_spm)<span class="tag bg-ungu/10 text-[#6b3fd0]">SPM</span>@endif
            </div>
            <h1 class="mt-4 max-w-4xl font-display text-3xl leading-[1.08] font-bold text-balance sm:text-[40px]">{{ $d->title }}</h1>
            <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-muted">
                <a href="{{ route('produsen.show', $d->organization->slug) }}" wire:navigate class="inline-flex items-center gap-1.5 font-medium text-ink-soft hover:text-kobalt-700"><x-heroicon-o-building-office-2 class="size-4" />{{ $d->organization->name }}</a>
                <span class="font-mono text-xs">{{ $d->code }}</span>
                <span class="inline-flex items-center gap-1.5"><x-heroicon-o-calendar class="size-4" />Diperbarui {{ tgl($d->updated_at, 'D MMMM Y, HH:mm') }} WITA</span>
            </div>
            @if ($d->is_available)
                <div class="mt-6 flex flex-wrap gap-2" x-data="{ copied: false }">
                    <a href="{{ route('dataset.unduh', [$d->slug, 'csv']) }}" class="btn btn-primary"><x-heroicon-o-arrow-down-tray class="size-4" /> Unduh CSV</a>
                    <a href="{{ route('dataset.unduh', [$d->slug, 'json']) }}" class="btn btn-ghost"><x-heroicon-o-code-bracket-square class="size-4" /> JSON</a>
                    <a href="{{ route('api.dataset', $d->slug) }}" target="_blank" class="btn btn-ghost"><x-heroicon-o-bolt class="size-4" /> API</a>
                    <button type="button" class="btn btn-ghost" x-on:click="navigator.clipboard.writeText(location.href); copied = true; setTimeout(() => copied = false, 1800)">
                        <x-heroicon-o-link class="size-4" /><span x-text="copied ? 'Tautan disalin!' : 'Salin tautan'">Salin tautan</span>
                    </button>
                </div>
            @endif
        </div>
    </section>

    <div class="container-x grid gap-6 py-8 xl:grid-cols-[1fr_340px]">
        <div class="min-w-0 space-y-6">
            @if (! $d->is_available || ! $years)
                <div class="panel grid place-items-center p-12 text-center">
                    <x-glyph name="doc" color="#f26b4b" class="size-28" />
                    <h2 class="mt-4 font-display text-xl font-bold">Data sedang dihimpun produsen</h2>
                    <p class="mt-2 max-w-md text-sm text-muted">Dataset ini masuk daftar data prioritas tetapi nilainya belum diserahkan. Anda dapat mengajukan permintaan agar walidata menindaklanjutinya.</p>
                    <a href="{{ route('permintaan', ['data' => $d->title]) }}" wire:navigate class="btn btn-primary mt-5">Ajukan permintaan</a>
                </div>
            @else
                {{-- ===== Grafik ===== --}}
                <div class="panel p-5" x-data="{ tab: '{{ $single ? 'trend' : 'dim' }}', year: {{ $last }} }">
                    <div class="flex flex-wrap items-center gap-3">
                        <div>
                            <div class="label-mono">Visualisasi</div>
                            <h2 class="mt-1 font-display text-xl font-bold">
                                <span x-show="tab === 'dim'">{{ $d->title }} menurut {{ mb_strtolower($d->dimension) }}, <span x-text="year"></span></span>
                                <span x-show="tab === 'trend'" x-cloak>Tren {{ $pct ? 'rata-rata' : 'jumlah' }} per tahun</span>
                            </h2>
                        </div>
                        <div class="ml-auto flex flex-wrap items-center gap-2">
                            @unless ($single)
                                <div class="inline-flex rounded-lg border border-line bg-mist p-0.5 text-xs font-semibold">
                                    <button x-on:click="tab = 'dim'" :class="tab === 'dim' ? 'bg-white shadow-sm text-ink' : 'text-muted'" class="rounded-md px-3 py-1.5">Per {{ mb_strtolower($d->dimension) }}</button>
                                    <button x-on:click="tab = 'trend'" :class="tab === 'trend' ? 'bg-white shadow-sm text-ink' : 'text-muted'" class="rounded-md px-3 py-1.5">Tren tahunan</button>
                                </div>
                                <select x-show="tab === 'dim'" x-model.number="year" class="field !w-auto !py-1.5 !text-xs" aria-label="Tahun">
                                    @foreach (array_reverse($years) as $y)<option value="{{ $y }}">{{ $y }}</option>@endforeach
                                </select>
                            @endunless
                        </div>
                    </div>
                    <div class="mt-5">
                        @unless ($single)
                            @foreach ($years as $y)
                                <div x-show="tab === 'dim' && year === {{ $y }}" @if ($y !== $last) x-cloak @endif>
                                    @if ($d->chart === 'donut')
                                        <x-donut :unit="$d->unit" :items="array_values(array_map(fn ($l, $i) => ['label' => $l, 'value' => $matrix[$l][$y] ?? 0, 'color' => $palette[$i % 8]], $labels, array_keys($labels)))" size="max-w-[260px]" class="py-4" />
                                    @elseif ($d->chart === 'hbar' || count($labels) > 8)
                                        @php $max = max(1, max(array_map(fn ($l) => $matrix[$l][$y] ?? 0, $labels))); @endphp
                                        <ul class="space-y-2">
                                            @foreach (collect($labels)->sortByDesc(fn ($l) => $matrix[$l][$y] ?? 0) as $i => $l)
                                                @php $v = $matrix[$l][$y] ?? null; @endphp
                                                <li class="group grid grid-cols-[minmax(90px,170px)_1fr_auto] items-center gap-3 text-sm">
                                                    <span class="truncate text-ink-soft" title="{{ $l }}">{{ $l }}</span>
                                                    <span class="h-6 overflow-hidden rounded-md bg-mist"><span class="grow-x block h-full rounded-md bg-kobalt-600 transition group-hover:bg-koral-500" style="width: {{ $v / $max * 100 }}%; --d: {{ $loop->index * 40 }}ms"></span></span>
                                                    <span class="w-28 text-right font-mono text-xs font-semibold">{{ angka($v, fmod((float) $v, 1) ? 2 : 0) }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <x-chart type="bar" :unit="$d->unit" :percent="$d->unit === '%'" :table="false"
                                            :labels="array_map($shortLabel, $labels)" :series="[['name' => (string) $y, 'color' => '#2f4bff', 'data' => array_map(fn ($l) => $matrix[$l][$y] ?? null, $labels)]]" />
                                    @endif
                                </div>
                            @endforeach
                        @endunless
                        <div x-show="tab === 'trend'" @unless ($single) x-cloak @endunless>
                            @php
                                $trendSeries = count($labels) <= 4 && ! $single
                                    ? array_map(fn ($l, $i) => ['name' => $l, 'color' => $palette[$i % 8], 'data' => array_map(fn ($y) => $matrix[$l][$y] ?? null, $years)], $labels, array_keys($labels))
                                    : [['name' => $pct ? 'Rata-rata' : 'Jumlah', 'color' => '#2f4bff', 'data' => array_map(fn ($y) => $pct ? round($totals[$y] / max(1, count($labels)), 2) : $totals[$y], $years)]];
                            @endphp
                            <x-chart :type="count($trendSeries) > 1 ? 'line' : ($d->chart === 'line' || $single ? 'area' : 'bar')" :unit="$d->unit" :percent="$d->unit === '%'" :table="false"
                                :labels="array_map('strval', $years)" :series="$trendSeries" />
                        </div>
                    </div>
                </div>

                {{-- ===== Tabel ===== --}}
                <div class="panel overflow-hidden">
                    <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-4">
                        <div>
                            <div class="label-mono">Tabel data</div>
                            <div class="mt-0.5 text-sm text-muted">Satuan: <b class="text-ink">{{ $d->unit ?: '-' }}</b> · {{ count($labels) }} baris × {{ count($years) }} tahun</div>
                        </div>
                        <a href="{{ route('dataset.unduh', [$d->slug, 'csv']) }}" class="btn btn-ghost !py-2 text-xs"><x-heroicon-o-table-cells class="size-4" /> CSV</a>
                    </div>
                    <div class="scrollbar-thin overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-mist/70 text-xs text-muted">
                                <tr>
                                    <th class="sticky left-0 bg-mist px-5 py-2.5 text-left font-semibold">{{ $d->dimension }}</th>
                                    @foreach ($years as $y)<th class="px-4 py-2.5 text-right font-mono font-semibold">{{ $y }}</th>@endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($matrix as $label => $row)
                                    <tr class="hover:bg-kobalt-50/40">
                                        <td class="sticky left-0 bg-white px-5 py-2 whitespace-nowrap text-ink-soft">{{ $label }}</td>
                                        @foreach ($years as $y)<td class="px-4 py-2 text-right font-mono text-[13px]">{{ angka($row[$y] ?? null, fmod((float) ($row[$y] ?? 0), 1) ? 2 : 0) }}</td>@endforeach
                                    </tr>
                                @endforeach
                                @if (! $single && ! $pct)
                                    <tr class="bg-mist/60 font-semibold">
                                        <td class="sticky left-0 bg-mist px-5 py-2.5">Jumlah</td>
                                        @foreach ($years as $y)<td class="px-4 py-2.5 text-right font-mono text-[13px]">{{ angka($totals[$y] ?? null, fmod((float) ($totals[$y] ?? 0), 1) ? 2 : 0) }}</td>@endforeach
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="panel p-5 sm:p-6">
                <div class="label-mono">Deskripsi</div>
                <p class="mt-2 leading-relaxed text-ink-soft">{{ $d->description }}</p>
                @if ($d->methodology)
                    <div class="label-mono mt-5">Metodologi</div>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $d->methodology }}</p>
                @endif
                @if ($d->tag_list)
                    <div class="mt-5 flex flex-wrap gap-1.5">@foreach ($d->tag_list as $t)<a href="{{ route('dataset', ['q' => $t]) }}" wire:navigate class="rounded-md bg-mist px-2 py-0.5 font-mono text-[11px] text-muted hover:text-kobalt-700">#{{ $t }}</a>@endforeach</div>
                @endif
            </div>
        </div>

        {{-- ===== Samping ===== --}}
        <aside class="space-y-4">
            <div class="panel divide-y divide-line">
                <div class="grid grid-cols-2 divide-x divide-line">
                    <div class="p-4"><div class="font-display text-2xl font-bold num">{{ angka($d->views) }}</div><div class="text-xs text-muted">Kali dilihat</div></div>
                    <div class="p-4"><div class="font-display text-2xl font-bold num">{{ angka($d->downloads) }}</div><div class="text-xs text-muted">Kali diunduh</div></div>
                </div>
                <dl class="space-y-3 p-4 text-sm">
                    @foreach ([
                        'Produsen data' => $d->organization->name,
                        'Kategori sektoral' => $d->sector->name,
                        'Sifat data' => $d->nature_label,
                        'Frekuensi' => $d->frequency_label,
                        'Satuan' => $d->unit ?: '-',
                        'Rincian' => $d->dimension,
                        'Rentang tahun' => $years ? reset($years).'–'.end($years) : '-',
                        'Tanggal input' => tgl($d->input_at),
                        'Lisensi' => $d->license,
                    ] as $k => $v)
                        <div class="grid grid-cols-[120px_1fr] gap-2"><dt class="text-muted">{{ $k }}</dt><dd class="font-medium text-ink-soft">{{ $v }}</dd></div>
                    @endforeach
                </dl>
            </div>

            <div class="panel p-4" x-data="{ copied: false }">
                <div class="label-mono">Kutip dataset ini</div>
                <p class="mt-2 rounded-xl bg-mist p-3 font-mono text-[11px] leading-relaxed break-words text-ink-soft">{{ $cite }}</p>
                <button type="button" x-on:click="navigator.clipboard.writeText({{ \Illuminate\Support\Js::from($cite) }}); copied = true; setTimeout(() => copied = false, 1800)" class="mt-2 text-xs font-semibold text-kobalt-700" x-text="copied ? 'Tersalin ✓' : 'Salin kutipan'">Salin kutipan</button>
            </div>

            @if ($activity)
                <a href="{{ route('metadata.kegiatan', $activity->slug) }}" wire:navigate class="panel panel-hover block p-4">
                    <div class="label-mono flex items-center gap-1.5"><x-heroicon-o-document-magnifying-glass class="size-3.5" />Metadata terkait</div>
                    <div class="mt-2 text-sm leading-snug font-semibold">{{ $activity->title }}</div>
                    <div class="mt-1 text-xs text-muted">{{ $activity->method_label }} · {{ $activity->year }}</div>
                </a>
            @endif

            @if ($related->isNotEmpty())
                <div class="panel p-4">
                    <div class="label-mono mb-2">Dataset terkait</div>
                    <ul class="divide-y divide-line">
                        @foreach ($related as $r)
                            <li><a href="{{ route('dataset.show', $r->slug) }}" wire:navigate class="block py-2.5 text-sm leading-snug hover:text-kobalt-700"><span class="mr-1 font-mono text-[10px] font-semibold" style="color: {{ $r->sector->color }}">{{ $r->sector->code }}</span>{{ $r->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
</x-layouts.app>
