<div class="container-x grid gap-6 py-8 lg:grid-cols-[280px_1fr]" x-data="{ filters: false }">
    {{-- ===== Panel filter ===== --}}
    <aside class="lg:sticky lg:top-24 lg:self-start">
        <button type="button" x-on:click="filters = !filters" class="btn btn-ghost w-full justify-between lg:hidden">
            <span class="inline-flex items-center gap-2"><x-heroicon-o-adjustments-horizontal class="size-4" /> Filter data</span>
            <x-heroicon-m-chevron-down class="size-4 transition" ::class="filters && 'rotate-180'" />
        </button>
        <div class="mt-3 space-y-4 lg:mt-0 lg:block" :class="filters ? 'block' : 'hidden'">
            <div class="panel p-4">
                <div class="label-mono mb-3">Sifat & label</div>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ([['sifat', 'prioritas', 'Prioritas'], ['sifat', 'non_prioritas', 'Non prioritas'], ['tag', 'sdgs', 'SDGs'], ['tag', 'spm', 'SPM']] as [$f, $v, $l])
                        <button type="button" wire:click="toggle('{{ $f }}', '{{ $v }}')" @class(['rounded-lg border px-2.5 py-1 text-xs font-semibold transition', 'border-kobalt-600 bg-kobalt-600 text-white' => $this->{$f} === $v, 'border-line text-ink-soft hover:border-kobalt-300' => $this->{$f} !== $v])>{{ $l }}</button>
                    @endforeach
                </div>
                <div class="label-mono mt-4 mb-2">Frekuensi</div>
                <select wire:model.live="frekuensi" class="field !py-2">
                    <option value="">Semua frekuensi</option>
                    @foreach (\App\Models\Dataset::FREQUENCIES as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach
                </select>
            </div>

            <div class="panel p-4">
                <div class="label-mono mb-3">Kategori sektoral</div>
                <ul class="space-y-0.5">
                    @foreach ($sectors as $s)
                        <li>
                            <button type="button" wire:click="toggle('sektor', '{{ $s['code'] }}')" @class(['flex w-full items-center gap-2 rounded-lg px-2 py-1.5 text-left text-[13px] transition', 'bg-kobalt-50 font-semibold text-kobalt-800' => $sektor === $s['code'], 'text-ink-soft hover:bg-mist' => $sektor !== $s['code']])>
                                <span class="size-2 shrink-0 rounded-[3px]" style="background: {{ $s['color'] }}"></span>
                                <span class="min-w-0 flex-1 truncate">{{ $s['name'] }}</span>
                                <span class="font-mono text-[10px] text-muted">{{ $s['total'] }}</span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="panel p-4" x-data="{ f: '' }">
                <div class="label-mono mb-3">Produsen data</div>
                <input type="search" x-model="f" placeholder="Saring produsen…" class="field mb-2 !py-1.5 !text-xs">
                <ul class="scrollbar-thin max-h-[340px] space-y-0.5 overflow-y-auto pr-1">
                    @foreach ($orgs as $o)
                        <li x-show="!f || {{ \Illuminate\Support\Js::from(mb_strtolower($o['name'].' '.$o['short'])) }}.includes(f.toLowerCase())">
                            <button type="button" wire:click="toggle('produsen', '{{ $o['slug'] }}')" title="{{ $o['name'] }}" @class(['flex w-full items-center gap-2 rounded-lg px-2 py-1.5 text-left text-[13px] transition', 'bg-kobalt-50 font-semibold text-kobalt-800' => $produsen === $o['slug'], 'text-ink-soft hover:bg-mist' => $produsen !== $o['slug']])>
                                <span class="min-w-0 flex-1 truncate">{{ $o['name'] }}</span>
                                <span class="rounded-md bg-koral-50 px-1.5 font-mono text-[10px] font-semibold text-koral-700">{{ $o['datasets_count'] }}</span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </aside>

    {{-- ===== Daftar ===== --}}
    <div class="min-w-0">
        <div class="panel flex flex-col gap-2 p-2 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <x-heroicon-o-magnifying-glass class="pointer-events-none absolute top-1/2 left-3 size-5 -translate-y-1/2 text-muted" />
                <input type="search" wire:model.live.debounce.300ms="q" placeholder="Data apa yang ingin Anda cari?" class="h-11 w-full rounded-xl bg-transparent pr-3 pl-10 text-[15px] outline-none">
            </div>
            <select wire:model.live="urut" class="field !w-auto shrink-0 !border-transparent !bg-mist !py-2 font-medium">
                <option value="terbaru">Terbaru diperbarui</option>
                <option value="populer">Paling banyak dilihat</option>
                <option value="unduhan">Paling banyak diunduh</option>
                <option value="judul">Judul A–Z</option>
            </select>
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-2 text-sm">
            <span class="text-muted"><b class="font-mono text-ink">{{ angka($datasets->total()) }}</b> dataset ditemukan</span>
            @foreach (array_filter(['q' => $q ? '“'.$q.'”' : null, 'sektor' => $activeSector?->name, 'produsen' => $activeOrg['short'] ?? null, 'sifat' => $sifat ? \App\Models\Dataset::NATURES[$sifat] ?? null : null, 'tag' => $tag ? strtoupper($tag) : null, 'frekuensi' => $frekuensi ? ucfirst($frekuensi) : null]) as $f => $l)
                <button type="button" wire:click="$set('{{ $f }}', '')" class="inline-flex items-center gap-1 rounded-lg bg-ink px-2 py-1 text-xs font-medium text-white">{{ $l }} <x-heroicon-m-x-mark class="size-3.5" /></button>
            @endforeach
            @if ($q || $sektor || $produsen || $sifat || $tag || $frekuensi)
                <button type="button" wire:click="resetFilters" class="text-xs font-semibold text-koral-600 hover:underline">Hapus semua</button>
            @endif
            <span wire:loading class="ml-auto inline-flex items-center gap-1 text-xs text-muted"><x-heroicon-o-arrow-path class="size-3.5 animate-spin" /> Memuat…</span>
        </div>

        <div class="mt-4 space-y-3" wire:loading.class="opacity-60">
            @forelse ($datasets as $d)
                <x-dataset-row :d="$d" wire:key="d{{ $d->id }}" />
            @empty
                <div class="panel grid place-items-center p-12 text-center">
                    <x-glyph name="grid" class="size-24" />
                    <div class="mt-4 font-display text-lg font-semibold">Belum ada dataset yang cocok</div>
                    <p class="mt-1 max-w-sm text-sm text-muted">Coba kata kunci lain atau hapus filter. Jika datanya memang belum ada, Anda bisa mengajukan permintaan.</p>
                    <a href="{{ route('permintaan') }}" wire:navigate class="btn btn-primary mt-5">Ajukan permintaan data</a>
                </div>
            @endforelse
        </div>
        <div class="mt-6">{{ $datasets->links() }}</div>
    </div>
</div>
