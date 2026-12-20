@php
    $words = explode('|', setting('search_words', 'jumlah penduduk'));
    $sum = $spotlight ? $spotlight->matrix() : [];
    $spotYears = $spotlight ? $spotlight->years() : [];
    $lastYear = end($spotYears);
@endphp
<x-layouts.app>
    {{-- ================= HERO ================= --}}
    <section class="relative overflow-hidden bg-kobalt-950 text-white">
        <div class="absolute inset-0 bg-[radial-gradient(120%_90%_at_85%_0%,#2f4bff_0%,transparent_55%),radial-gradient(70%_70%_at_0%_100%,#5b3bd6_0%,transparent_60%)] opacity-90"></div>
        <div class="dots-light absolute inset-0 [mask-image:linear-gradient(180deg,black,transparent_85%)]"></div>
        <div class="pointer-events-none absolute -right-24 bottom-[-180px] size-[460px] rounded-full bg-koral-500/30 blur-3xl"></div>
        <div class="pointer-events-none absolute top-24 left-[38%] size-56 rounded-full bg-sian/20 blur-3xl"></div>
        <svg class="pointer-events-none absolute right-0 bottom-0 w-[720px] max-w-none opacity-[0.12]" viewBox="0 0 720 200" fill="none" aria-hidden="true"><path d="M0 170 C80 160 120 110 200 120 S330 60 410 80 540 20 620 40 700 10 720 8" stroke="#fff" stroke-width="2"/><path d="M0 190 C90 185 140 150 220 155 S350 110 430 120 560 80 640 90 700 70 720 66" stroke="#ffa086" stroke-width="2" stroke-dasharray="4 6"/></svg>

        <div class="container-x relative grid gap-10 py-10 md:py-14 xl:grid-cols-[1.15fr_1fr] xl:items-center">
            <div>
                <x-reveal class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 py-1 pr-3 pl-1 text-xs font-medium text-white/85 backdrop-blur">
                    <span class="rounded-full bg-koral-500 px-2 py-0.5 font-mono text-[10px] text-white">v2026</span>
                    Portal resmi data sektoral Pemkab Pangkep
                </x-reveal>
                <x-reveal as="h1" delay="80" class="mt-5 font-display text-[40px] leading-[0.98] font-bold tracking-tight text-balance sm:text-[56px] xl:text-[64px]">
                    Satu data,<br><span class="relative inline-block bg-gradient-to-r from-kobalt-200 via-white to-koral-200 bg-clip-text text-transparent">satu Pangkep<svg class="absolute -bottom-2 left-0 w-full" viewBox="0 0 300 12" preserveAspectRatio="none" aria-hidden="true"><path d="M2 9c60-6 140-8 296-3" stroke="#f9805f" stroke-width="4" fill="none" stroke-linecap="round"/></svg></span>.
                </x-reveal>
                <x-reveal as="p" delay="160" class="mt-6 max-w-xl text-[16px] leading-relaxed text-white/70">{{ setting('hero_subtitle') }}</x-reveal>

                <x-reveal delay="240" class="mt-7">
                    <form action="{{ route('dataset') }}" method="get" x-data="typer({{ \Illuminate\Support\Js::from($words) }})" class="group flex items-center gap-2 rounded-2xl bg-white p-2 text-ink shadow-[0_30px_60px_-24px_rgb(0_0_0/.55)] ring-4 ring-white/10 focus-within:ring-kobalt-300/50">
                        <x-heroicon-o-magnifying-glass class="ml-2 size-5 shrink-0 text-muted" />
                        <label for="hero-q" class="sr-only">Cari dataset</label>
                        <input id="hero-q" name="q" type="search" autocomplete="off" :placeholder="'Coba: ' + text + '▍'" class="h-11 min-w-0 flex-1 bg-transparent text-[15px] outline-none placeholder:text-muted/80">
                        <button class="btn btn-primary !rounded-xl !px-5">Cari<span class="hidden sm:inline"> data</span></button>
                    </form>
                    <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
                        <span class="text-white/55">Jelajah cepat:</span>
                        @foreach (array_slice($sectors, 0, 6) as $s)
                            <a href="{{ route('dataset', ['sektor' => $s['code']]) }}" wire:navigate class="inline-flex items-center gap-1.5 rounded-lg border border-white/15 bg-white/[.07] px-2.5 py-1 font-medium text-white/85 backdrop-blur transition hover:border-white/40 hover:bg-white/15 hover:text-white">
                                <span class="size-1.5 rounded-full ring-2 ring-white/20" style="background: {{ $s['color'] }}"></span>{{ $s['name'] }}
                            </a>
                        @endforeach
                    </div>
                </x-reveal>
            </div>

            {{-- Kartu data hidup --}}
            <x-reveal delay="200" class="relative">
                <div class="absolute -top-3 -left-3 z-10 hidden rotate-[-4deg] rounded-xl bg-koral-500 px-3 py-1.5 font-mono text-[11px] font-semibold text-white shadow-lg sm:block">● data terbuka</div>
                <div class="panel relative overflow-hidden border-white/20 p-5 text-ink shadow-[0_40px_80px_-30px_rgb(0_0_0/.6)]">
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-24 animate-scan bg-gradient-to-b from-transparent via-kobalt-100/50 to-transparent"></div>
                    @if ($spotlight)
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="label-mono">Sorotan data · {{ $lastYear }}</div>
                                <a href="{{ route('dataset.show', $spotlight->slug) }}" wire:navigate class="mt-1 block font-display text-lg leading-tight font-semibold hover:text-kobalt-700">{{ $spotlight->title }}</a>
                            </div>
                            <span class="tag shrink-0 bg-kobalt-50 font-mono text-kobalt-700">{{ $spotlight->organization->short }}</span>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2" x-data="counter({{ (int) $spotlight->latestSummary() }})" x-intersect.once="run()">
                            <span class="font-display text-4xl font-bold num" x-text="shown">0</span><span class="text-sm text-muted">{{ $spotlight->unit }}</span>
                        </div>
                        <x-chart class="mt-2" type="bar" :table="false" :height="190" :unit="$spotlight->unit"
                            :labels="array_map(fn ($l) => \Illuminate\Support\Str::of($l)->replace('Liukang Tupabbiring', 'L. Tupabbiring')->replace('Liukang ', 'L. ')->toString(), array_keys($sum))"
                            :series="[['name' => (string) $lastYear, 'color' => '#2f4bff', 'data' => array_map(fn ($r) => $r[$lastYear] ?? null, array_values($sum))]]" />
                    @endif
                    <div class="mt-4 grid grid-cols-3 gap-2 border-t border-line pt-4">
                        @foreach ([['Dataset', $stats['total'], 'text-ink'], ['Produsen', $stats['organizations'], 'text-kobalt-700'], ['Unduhan', $stats['downloads'], 'text-koral-600']] as [$l, $v, $c])
                            <div x-data="counter({{ $v }})" x-intersect.once="run()">
                                <div class="font-display text-xl font-bold num {{ $c }}" x-text="shown">0</div>
                                <div class="text-[11px] text-muted">{{ $l }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </x-reveal>
        </div>
    </section>

    {{-- ================= RINGKASAN (bento) ================= --}}
    <section class="container-x -mt-px py-10">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6">
            <x-reveal class="panel relative overflow-hidden border-0 bg-gradient-to-br from-kobalt-600 via-kobalt-800 to-kobalt-950 p-5 text-white sm:col-span-2 lg:row-span-2 xl:col-span-2">
                <div class="dots-light absolute inset-0"></div>
                <div class="pointer-events-none absolute -right-16 -bottom-20 size-64 rounded-full bg-koral-500/40 blur-3xl"></div>
                <div class="relative flex h-full flex-col">
                    <div class="label-mono !text-white/60">Total data</div>
                    <div class="mt-2 font-display text-6xl font-bold num" x-data="counter({{ $stats['total'] }})" x-intersect.once="run()" x-text="shown">0</div>
                    <div class="mt-auto pt-6">
                        @php $pa = round($stats['available'] / max(1, $stats['total']) * 100, 1); @endphp
                        <div class="flex h-2.5 overflow-hidden rounded-full bg-white/10">
                            <div class="grow-x h-full rounded-full bg-gradient-to-r from-koral-400 to-kuning" style="width: {{ $pa }}%"></div>
                        </div>
                        <div class="mt-3 grid grid-cols-2 gap-3 text-sm">
                            <div><div class="flex items-center gap-1.5 text-white/60"><span class="size-2 rounded-full bg-koral-400"></span>Tersedia</div><div class="font-mono text-lg font-semibold">{{ angka($stats['available']) }} <span class="text-xs text-white/50">{{ persen($pa) }}</span></div></div>
                            <div><div class="flex items-center gap-1.5 text-white/60"><span class="size-2 rounded-full bg-white/25"></span>Belum tersedia</div><div class="font-mono text-lg font-semibold">{{ angka($stats['unavailable']) }}</div></div>
                        </div>
                    </div>
                </div>
            </x-reveal>
            @foreach ([
                ['Data prioritas', $stats['prioritas'], 'heroicon-o-flag', '#f26b4b', route('prioritas')],
                ['Non prioritas', $stats['non_prioritas'], 'heroicon-o-square-3-stack-3d', '#2f4bff', route('dataset', ['sifat' => 'non_prioritas'])],
                ['Indikator SDGs', $stats['sdgs'], 'heroicon-o-globe-asia-australia', '#12a37f', route('dataset', ['tag' => 'sdgs'])],
                ['Standar Pelayanan Minimal', $stats['spm'], 'heroicon-o-check-badge', '#8f5cf0', route('dataset', ['tag' => 'spm'])],
                ['Metadata kegiatan', $stats['activities'], 'heroicon-o-document-magnifying-glass', '#0aa5c2', route('metadata')],
                ['Variabel & indikator', $stats['variables'] + $stats['indicators'], 'heroicon-o-variable', '#e6a100', route('metadata', ['tab' => 'variabel'])],
                ['Produsen data', $stats['organizations'], 'heroicon-o-building-office-2', '#10131c', route('produsen')],
                ['Kali diunduh', $stats['downloads'], 'heroicon-o-arrow-down-tray', '#dc4d2c', route('dataset', ['urut' => 'unduhan'])],
            ] as $i => [$l, $v, $ic, $c, $u])
                <x-reveal :delay="$i * 50" class="h-full">
                    <a href="{{ $u }}" wire:navigate class="panel panel-hover group relative flex h-full flex-col overflow-hidden p-4" style="background: linear-gradient(155deg, {{ $c }}14 0%, #fff 55%); border-color: {{ $c }}2e">
                        <span class="pointer-events-none absolute -top-8 -right-8 size-24 rounded-full opacity-0 blur-2xl transition duration-500 group-hover:opacity-100" style="background: {{ $c }}33"></span>
                        <div class="flex items-center justify-between">
                            <span class="grid size-10 place-items-center rounded-xl text-white shadow-[0_8px_16px_-8px_var(--c)]" style="background: {{ $c }}; --c: {{ $c }}"><x-dynamic-component :component="$ic" class="size-5" /></span>
                            <x-heroicon-m-arrow-up-right class="size-4 text-line-strong transition group-hover:text-ink" />
                        </div>
                        <div class="mt-4 font-display text-[28px] leading-none font-bold num" x-data="counter({{ $v }})" x-intersect.once="run()" x-text="shown">0</div>
                        <div class="mt-1 text-[13px] text-muted">{{ $l }}</div>
                    </a>
                </x-reveal>
            @endforeach
        </div>
    </section>

    {{-- ================= PIMPINAN DAERAH ================= --}}
    <section class="container-x py-8">
        <div class="panel relative overflow-hidden">
            <div class="dots absolute inset-0 opacity-60"></div>
            <div class="relative grid gap-8 p-5 sm:p-8 xl:grid-cols-[1fr_1.25fr] xl:items-center xl:gap-12">
                <x-reveal>
                    <div class="label-mono flex items-center gap-2"><span class="h-px w-6 bg-koral-500"></span> Pimpinan daerah</div>
                    <h2 class="mt-3 font-display text-3xl leading-[1.05] font-bold tracking-tight text-balance sm:text-4xl">Membangun Pangkep dengan <span class="text-kobalt-600">data yang dapat dipercaya</span>.</h2>
                    <p class="mt-4 max-w-lg text-[15px] leading-relaxed text-muted">{{ setting('pimpinan_pesan') }}</p>
                    <div class="mt-6 flex flex-wrap items-center gap-2">
                        <span class="tag border border-line bg-white text-ink-soft"><x-heroicon-m-calendar-days class="size-3.5 text-kobalt-600" /> Masa jabatan {{ setting('pimpinan_periode') }}</span>
                        <span class="tag border border-line bg-white text-ink-soft italic">“Kualleangi tallanga na towalia”</span>
                    </div>
                </x-reveal>

                <div class="grid w-full max-w-2xl grid-cols-2 gap-3 sm:gap-4 xl:max-w-none">
                    @foreach ([
                        ['Bupati', setting('bupati_nama'), setting('bupati_foto'), 'from-kobalt-600 to-kobalt-900', 'bg-kobalt-400'],
                        ['Wakil Bupati', setting('wabup_nama'), setting('wabup_foto'), 'from-koral-500 to-koral-700', 'bg-koral-300'],
                    ] as $i => [$role, $name, $photo, $grad, $glow])
                        <x-reveal :delay="120 + $i * 120" class="h-full">
                            <figure class="group flex h-full flex-col overflow-hidden rounded-3xl border border-line bg-white shadow-[0_20px_40px_-28px_rgb(16_19_28/0.45)]">
                                <div class="relative aspect-[4/5] overflow-hidden bg-gradient-to-b {{ $grad }}">
                                    <div class="dots-light absolute inset-0 opacity-70"></div>
                                    <div class="absolute -bottom-10 left-1/2 size-3/4 -translate-x-1/2 rounded-full {{ $glow }} opacity-40 blur-3xl"></div>
                                    <img src="{{ media_url($photo) }}" alt="Foto {{ $role }} Pangkep, {{ $name }}" loading="lazy"
                                        class="absolute inset-x-0 bottom-0 mx-auto h-[94%] w-auto max-w-none object-contain object-bottom drop-shadow-[0_12px_20px_rgb(0_0_0/0.25)] transition duration-700 group-hover:scale-[1.04]">
                                </div>
                                <figcaption class="flex flex-1 flex-col p-3.5 sm:p-4">
                                    <div class="label-mono">{{ $role }}<span class="hidden sm:inline"> Pangkajene dan Kepulauan</span></div>
                                    <div class="mt-1.5 font-display text-[15px] leading-snug font-bold text-balance sm:text-lg">{{ $name }}</div>
                                </figcaption>
                            </figure>
                        </x-reveal>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- ================= GRAFIK PER SEKTOR ================= --}}
    <section class="container-x py-8">
        <x-section-head eyebrow="Peta katalog" title="Jumlah data per kategori sektoral" :link="route('infografik')" link-label="Buka infografik">
            <p class="mt-2 max-w-2xl text-sm text-muted">Persentase dataset tiap kategori terhadap seluruh katalog. Ketuk batang untuk membuka infografik sektor.</p>
        </x-section-head>
        <div class="grid gap-4 xl:grid-cols-[1.6fr_1fr]">
            <x-reveal class="panel p-5">
                <x-chart type="bar" unit="%" :percent="true" :height="320"
                    :labels="array_column($sectors, 'code')"
                    :series="[['name' => 'Persentase dataset', 'color' => '#2f4bff', 'colors' => array_column($sectors, 'color'), 'data' => array_column($sectors, 'pct')]]"
                    caption="Persentase terhadap total dataset"
                    pick="Livewire.navigate({{ \Illuminate\Support\Js::from(array_map(fn ($s) => route('infografik.sektor', $s['slug']), $sectors)) }}[hover])" />
            </x-reveal>
            <x-reveal delay="100" class="panel divide-y divide-line">
                @foreach ($sectors as $s)
                    <a href="{{ route('infografik.sektor', $s['slug']) }}" wire:navigate class="group flex items-center gap-3 px-4 py-2.5 transition hover:bg-mist/70">
                        <span class="w-10 shrink-0 font-mono text-[11px] font-semibold" style="color: {{ $s['color'] }}">{{ $s['code'] }}</span>
                        <span class="min-w-0 flex-1 truncate text-sm text-ink-soft group-hover:text-ink">{{ $s['name'] }}</span>
                        <span class="font-mono text-xs font-semibold">{{ $s['total'] }}</span>
                        <span class="w-14 text-right font-mono text-[11px] text-muted">{{ persen($s['pct'], 1) }}</span>
                    </a>
                @endforeach
            </x-reveal>
        </div>
    </section>

    {{-- ================= TREN & POPULER ================= --}}
    <section class="container-x grid gap-4 py-8 xl:grid-cols-[1.6fr_1fr]">
        <x-reveal class="panel p-5">
            <div class="mb-1 flex flex-wrap items-end justify-between gap-2">
                <div>
                    <div class="label-mono">Pertumbuhan katalog</div>
                    <h3 class="mt-1 font-display text-xl font-bold">Jumlah dataset per tahun input</h3>
                </div>
                <span class="tag bg-hijau/10 text-[#0b7a5e]"><x-heroicon-m-arrow-trending-up class="size-3.5" /> {{ end($years)['new'] }} dataset baru tahun ini</span>
            </div>
            <x-chart class="mt-3" type="area" :height="270" unit="dataset"
                :labels="array_map('strval', array_keys($years))"
                :series="[['name' => 'Kumulatif', 'color' => '#2f4bff', 'data' => array_column($years, 'cumulative')], ['name' => 'Baru per tahun', 'color' => '#f26b4b', 'data' => array_column($years, 'new')]]" />
        </x-reveal>
        <x-reveal delay="100" class="panel p-5">
            <div class="label-mono">Paling sering dilihat</div>
            <h3 class="mt-1 font-display text-xl font-bold">Dataset populer</h3>
            <ol class="mt-4 space-y-1">
                @foreach ($popular as $i => $d)
                    <li>
                        <a href="{{ route('dataset.show', $d->slug) }}" wire:navigate class="group flex items-start gap-3 rounded-xl p-2 transition hover:bg-mist">
                            <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-mist font-mono text-xs font-bold text-muted group-hover:bg-kobalt-600 group-hover:text-white">{{ $i + 1 }}</span>
                            <span class="min-w-0">
                                <span class="line-clamp-2 text-sm leading-snug font-medium">{{ $d->title }}</span>
                                <span class="mt-0.5 flex items-center gap-2 text-[11px] text-muted"><span style="color: {{ $d->sector->color }}" class="font-mono font-semibold">{{ $d->sector->code }}</span>{{ $d->organization->short }} · {{ angka($d->views) }} dilihat</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ol>
        </x-reveal>
    </section>

    {{-- ================= DATA PRIORITAS ================= --}}
    <section class="container-x py-8">
        <x-reveal class="panel overflow-hidden">
            <div class="relative overflow-hidden border-b border-line bg-gradient-to-r from-kobalt-50 via-white to-koral-50 p-5 sm:p-6">
                <div class="grid gap-4 md:grid-cols-[1fr_auto] md:items-center">
                    <div>
                        <div class="label-mono flex items-center gap-2"><x-heroicon-s-flag class="size-3.5 text-koral-500" /> Forum Satu Data</div>
                        <h2 class="mt-1 font-display text-2xl font-bold sm:text-3xl">Daftar Data Prioritas Kab. Pangkep</h2>
                        <p class="mt-2 max-w-2xl text-sm text-muted">Data terpilih yang disepakati Forum Satu Data untuk dikumpulkan dan dimutakhirkan setiap tahun, sebagai dasar perencanaan pembangunan, SDGs, dan SPM.</p>
                    </div>
                    @php $pp = round($stats['prioritas_available'] / max(1, $stats['prioritas']) * 100); @endphp
                    <div class="flex items-center gap-4 rounded-2xl border border-line bg-white p-4">
                        <svg viewBox="0 0 36 36" class="size-16 -rotate-90"><circle cx="18" cy="18" r="15.5" fill="none" stroke="#e3e7f1" stroke-width="4"/><circle cx="18" cy="18" r="15.5" fill="none" stroke="#f26b4b" stroke-width="4" stroke-linecap="round" stroke-dasharray="{{ $pp * 0.974 }} 100"/></svg>
                        <div><div class="font-display text-2xl font-bold">{{ $pp }}%</div><div class="text-xs text-muted">{{ $stats['prioritas_available'] }} dari {{ $stats['prioritas'] }} terisi</div></div>
                    </div>
                </div>
            </div>
            <livewire:priority-table :limit="6" />
        </x-reveal>
    </section>

    {{-- ================= TERBARU ================= --}}
    <section class="container-x py-8">
        <x-section-head eyebrow="Baru dimutakhirkan" title="Dataset terbaru" :link="route('dataset', ['urut' => 'terbaru'])" />
        <div class="space-y-3">
            @foreach ($latest as $i => $d)
                <x-reveal :delay="$i * 60"><x-dataset-row :d="$d" /></x-reveal>
            @endforeach
        </div>
    </section>

    {{-- ================= INTEGRASI (gelap) ================= --}}
    <section class="py-10">
        <div class="container-x">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#2a1d6b] via-kobalt-950 to-ink p-6 text-white sm:p-10">
                <div class="dots-light absolute inset-0"></div>
                <div class="pointer-events-none absolute -top-24 -right-24 size-72 rounded-full bg-ungu/40 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-28 left-1/4 size-72 rounded-full bg-sian/20 blur-3xl"></div>
                <div class="relative grid gap-8 lg:grid-cols-[1fr_1.6fr] lg:items-center">
                    <div>
                        <div class="label-mono !text-white/50">Integrasi data</div>
                        <h2 class="mt-2 font-display text-3xl leading-tight font-bold">Langsung dari aplikasi, tanpa input ulang.</h2>
                        <p class="mt-3 text-sm leading-relaxed text-white/60">Data dari SIAK, SIMPUS, Info Pangan, dan aplikasi lain ditarik otomatis melalui API, lalu disajikan di sini secara berkala.</p>
                        <a href="{{ route('integrasi') }}" wire:navigate class="btn mt-6 bg-white text-ink hover:bg-kobalt-50">Lihat semua integrasi <x-heroicon-m-arrow-right class="size-4" /></a>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach ($integrations as $i => $it)
                            @php $first = $it->payload['stats'][0] ?? null; @endphp
                            <x-reveal :delay="$i * 80">
                                <a href="{{ route('integrasi.show', $it->slug) }}" wire:navigate class="group block h-full rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur transition hover:border-white/30 hover:bg-white/10">
                                    <div class="flex items-center justify-between">
                                        <span class="grid size-9 place-items-center rounded-xl" style="background: {{ $it->color }}"><x-dynamic-component :component="$it->icon" class="size-5" /></span>
                                        <span class="flex items-center gap-1 font-mono text-[10px] text-white/50"><span class="size-1.5 animate-pulse rounded-full bg-hijau"></span>{{ $it->synced_at?->diffForHumans(short: true) }}</span>
                                    </div>
                                    <div class="mt-4 font-mono text-[10px] tracking-wider text-white/50 uppercase">{{ $it->system }}</div>
                                    <div class="mt-1 text-sm leading-snug font-semibold">{{ $it->title }}</div>
                                    @if ($first)
                                        <div class="mt-4 font-display text-2xl font-bold num">{{ is_numeric($first[1]) ? angka($first[1]) : $first[1] }}</div>
                                        <div class="text-[11px] text-white/50">{{ $first[0] }}</div>
                                    @endif
                                </a>
                            </x-reveal>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= PUBLIKASI ================= --}}
    <section class="container-x py-8" x-data="rail">
        <div class="mb-6 flex items-end justify-between gap-4">
            <div>
                <div class="label-mono mb-2 flex items-center gap-2"><span class="inline-block size-1.5 rounded-full bg-koral-500"></span>Diseminasi</div>
                <h2 class="font-display text-2xl leading-tight font-bold sm:text-[30px]">Publikasi & infografis</h2>
            </div>
            <div class="flex gap-2">
                <button x-on:click="go(-1)" :disabled="atStart" class="grid size-10 place-items-center rounded-xl border border-line bg-white transition hover:border-kobalt-300 disabled:opacity-40" aria-label="Sebelumnya"><x-heroicon-m-arrow-left class="size-4" /></button>
                <button x-on:click="go(1)" :disabled="atEnd" class="grid size-10 place-items-center rounded-xl border border-line bg-white transition hover:border-kobalt-300 disabled:opacity-40" aria-label="Berikutnya"><x-heroicon-m-arrow-right class="size-4" /></button>
            </div>
        </div>
        <div x-ref="track" x-on:scroll.debounce.50ms="check()" class="scrollbar-none -mx-4 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-2">
            @foreach ($publications as $p)
                <a href="{{ route('diseminasi.show', $p->slug) }}" wire:navigate class="group w-[200px] shrink-0 snap-start sm:w-[230px]">
                    <div class="overflow-hidden rounded-2xl border border-line shadow-sm transition duration-300 group-hover:-translate-y-1 group-hover:shadow-xl">
                        <x-pub-cover :p="$p" class="transition duration-500 group-hover:scale-[1.03]" />
                    </div>
                    <div class="mt-3 text-sm leading-snug font-semibold group-hover:text-kobalt-700">{{ $p->title }}</div>
                    <div class="mt-1 text-xs text-muted">{{ $p->type_label }} · {{ tgl($p->published_at, 'D MMM Y') }}</div>
                </a>
            @endforeach
            <a href="{{ route('diseminasi') }}" wire:navigate class="grid w-[200px] shrink-0 snap-start place-items-center rounded-2xl border border-dashed border-line-strong text-sm font-semibold text-kobalt-700 sm:w-[230px]">
                <span class="flex flex-col items-center gap-2"><x-heroicon-o-squares-plus class="size-7" />Semua publikasi</span>
            </a>
        </div>
    </section>

    {{-- ================= RENCANA AKSI & PRODUSEN ================= --}}
    <section class="container-x grid gap-4 py-8 xl:grid-cols-[1.5fr_1fr]">
        <x-reveal class="panel p-5 sm:p-6">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <div class="label-mono">Tata kelola</div>
                    <h3 class="mt-1 font-display text-xl font-bold">Rencana Aksi Satu Data {{ $plans->first()?->year }}</h3>
                </div>
                <a href="{{ route('rencana-aksi') }}" wire:navigate class="text-sm font-semibold text-kobalt-700">Rinciannya →</a>
            </div>
            <ul class="mt-5 space-y-4">
                @foreach ($plans as $p)
                    <li class="grid grid-cols-[auto_1fr] gap-3">
                        <span class="grid size-7 place-items-center rounded-lg bg-mist font-mono text-xs font-bold">{{ $p->number }}</span>
                        <div>
                            <div class="text-sm leading-snug font-medium">{{ $p->action }}</div>
                            <div class="mt-2 flex items-center gap-3">
                                <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-mist"><div class="grow-x h-full rounded-full {{ $p->progress >= 100 ? 'bg-hijau' : 'bg-kobalt-600' }}" style="width: {{ $p->progress }}%"></div></div>
                                <span class="w-10 text-right font-mono text-[11px] font-semibold">{{ $p->progress }}%</span>
                            </div>
                            <div class="mt-1 text-[11px] text-muted">{{ $p->pic }} · {{ $p->timeline }}</div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </x-reveal>
        <x-reveal delay="100" class="flex flex-col gap-4">
            <div class="panel p-5 sm:p-6">
                <div class="label-mono">Produsen data teraktif</div>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($organizations as $o)
                        <a href="{{ route('produsen.show', $o['slug']) }}" wire:navigate title="{{ $o['name'] }}" class="inline-flex items-center gap-2 rounded-xl border border-line px-2.5 py-1.5 text-xs font-semibold transition hover:border-kobalt-300 hover:text-kobalt-700">
                            {{ $o['short'] }} <span class="rounded-md bg-mist px-1.5 font-mono text-[10px] text-muted">{{ $o['datasets_count'] }}</span>
                        </a>
                    @endforeach
                </div>
                <a href="{{ route('produsen') }}" wire:navigate class="mt-4 inline-block text-sm font-semibold text-kobalt-700">Semua {{ $stats['organizations'] }} produsen →</a>
            </div>
            <div class="relative flex-1 overflow-hidden rounded-2xl bg-koral-500 p-6 text-white">
                <x-glyph name="nodes" color="#ffffff" class="absolute -right-6 -bottom-6 size-40 opacity-30" />
                <div class="relative">
                    <h3 class="font-display text-2xl leading-tight font-bold">Butuh data yang belum ada?</h3>
                    <p class="mt-2 max-w-xs text-sm text-white/85">Ajukan permintaan, dapatkan nomor tiket, dan pantau prosesnya secara daring.</p>
                    <a href="{{ route('permintaan') }}" wire:navigate class="btn mt-5 bg-white text-koral-700 hover:bg-koral-50">Ajukan permintaan data <x-heroicon-m-arrow-right class="size-4" /></a>
                </div>
            </div>
        </x-reveal>
    </section>
</x-layouts.app>
