<div class="container-x py-8">
    <div class="panel p-2">
        <div class="flex flex-col gap-2 lg:flex-row lg:items-center">
            <div class="flex gap-1 overflow-x-auto rounded-xl bg-mist p-1 scrollbar-none">
                @foreach (['kegiatan' => ['Kegiatan', 'heroicon-o-clipboard-document-list'], 'variabel' => ['Variabel', 'heroicon-o-variable'], 'indikator' => ['Indikator', 'heroicon-o-presentation-chart-bar']] as $k => [$l, $ic])
                    <button type="button" wire:click="setTab('{{ $k }}')" @class(['inline-flex shrink-0 items-center gap-2 rounded-lg px-3.5 py-2 text-sm font-semibold transition', 'bg-ink text-white shadow' => $tab === $k, 'text-ink-soft hover:bg-white' => $tab !== $k])>
                        <x-dynamic-component :component="$ic" class="size-4" /> {{ $l }} <span @class(['rounded-md px-1.5 font-mono text-[10px]', 'bg-white/15' => $tab === $k, 'bg-white text-muted' => $tab !== $k])>{{ $counts[$k] }}</span>
                    </button>
                @endforeach
            </div>
            <select wire:model.live="tahun" class="field !w-auto !py-2" aria-label="Tahun">
                <option value="">Semua tahun</option>
                @foreach ($years as $y)<option value="{{ $y }}">{{ $y }}</option>@endforeach
            </select>
            <div class="relative flex-1">
                <x-heroicon-o-magnifying-glass class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted" />
                <input type="search" wire:model.live.debounce.300ms="q" placeholder="Apa yang ingin Anda cari?" class="field !border-transparent !bg-transparent !pl-9">
            </div>
        </div>
    </div>

    <div class="mt-5 space-y-3" wire:loading.class="opacity-60">
        @forelse ($items as $it)
            @if ($tab === 'kegiatan')
                <article class="panel panel-hover group relative grid gap-4 p-5 md:grid-cols-[1.4fr_1fr_1fr_1.1fr]" wire:key="a{{ $it->id }}">
                    <div>
                        <a href="{{ route('metadata.kegiatan', $it->slug) }}" wire:navigate class="font-display text-[16px] leading-snug font-semibold text-kobalt-700 after:absolute after:inset-0 group-hover:underline">{{ $it->title }}</a>
                        <div class="mt-1.5 flex items-center gap-1.5 text-xs text-muted"><x-heroicon-o-calendar class="size-3.5" />Diperbarui {{ tgl($it->updated_at, 'D MMMM Y') }}</div>
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            <span class="tag bg-ink text-white">Detail</span>
                            <span class="tag bg-kuning/15 text-[#8a6100]">{{ $it->variables_count }} variabel</span>
                            <span class="tag bg-sian/15 text-[#06708a]">{{ $it->indicators_count }} indikator</span>
                        </div>
                    </div>
                    <dl class="space-y-2 text-xs"><div><dt class="text-muted">Jenis statistik</dt><dd class="font-semibold uppercase">{{ $it->stat_type_label }}</dd></div><div><dt class="text-muted">Tahun</dt><dd class="font-mono font-semibold">{{ $it->year }}</dd></div></dl>
                    <dl class="space-y-2 text-xs"><div><dt class="text-muted">Sektor kegiatan</dt><dd class="font-semibold">{{ $it->sector_label }}</dd></div><div><dt class="text-muted">Cara pengumpulan data</dt><dd class="font-semibold">{{ $it->method_label }}</dd></div></dl>
                    <dl class="space-y-2 text-xs"><div><dt class="text-muted">Instansi penyelenggara</dt><dd class="font-semibold">{{ $it->organization->name }}</dd></div><div><dt class="text-muted">Penanggung jawab</dt><dd class="font-semibold">{{ $it->pic }}</dd></div></dl>
                </article>
            @else
                <article class="panel grid gap-4 p-5 md:grid-cols-[1fr_1fr_1.8fr_0.8fr_1fr]" wire:key="{{ $tab }}{{ $it->id }}">
                    <div>
                        <div class="font-display text-[16px] leading-snug font-semibold text-kobalt-700">{{ $it->name }}</div>
                        <div class="mt-1.5 text-xs text-muted">Diperbarui {{ tgl($it->updated_at, 'D MMM Y') }}</div>
                    </div>
                    <dl class="text-xs"><dt class="text-muted">Kegiatan</dt><dd class="mt-0.5"><a href="{{ route('metadata.kegiatan', $it->activity->slug) }}" wire:navigate class="font-medium hover:text-kobalt-700">{{ \Illuminate\Support\Str::limit($it->activity->title, 70) }}</a></dd><dt class="mt-2 text-muted">Tahun</dt><dd class="font-mono font-semibold">{{ $it->activity->year }}</dd></dl>
                    <dl class="text-xs">
                        <dt class="text-muted">Definisi</dt><dd class="mt-0.5 leading-relaxed text-ink-soft">{{ $it->definition }}</dd>
                        @if ($tab === 'variabel' && $it->concept_list)
                            <dt class="mt-2 text-muted">Konsep</dt><dd class="mt-0.5"><ol class="list-inside list-decimal text-ink-soft">@foreach ($it->concept_list as $c)<li>{{ $c }}</li>@endforeach</ol></dd>
                        @elseif ($tab === 'indikator' && $it->formula)
                            <dt class="mt-2 text-muted">Rumus</dt><dd class="mt-1 rounded-lg bg-mist px-2 py-1.5 font-mono text-[11px]">{{ $it->formula }}</dd>
                        @endif
                    </dl>
                    <dl class="text-xs"><dt class="text-muted">Ukuran</dt><dd class="font-semibold">{{ $it->measure ?: '-' }}</dd><dt class="mt-2 text-muted">Satuan</dt><dd class="font-semibold">{{ $it->unit ?: '-' }}</dd></dl>
                    <dl class="text-xs"><dt class="text-muted">Instansi penyelenggara</dt><dd class="font-semibold">{{ $it->activity->organization->name }}</dd></dl>
                </article>
            @endif
        @empty
            <div class="panel p-12 text-center text-muted">Tidak ada metadata yang cocok.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $items->links() }}</div>
</div>
