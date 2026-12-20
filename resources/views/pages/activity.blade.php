<x-layouts.app :title="$a->title" :crumbs="['Metadata' => route('metadata'), 'Kegiatan' => null]">
    <x-page-hero eyebrow="Metadata kegiatan · {{ $a->year }}" :title="$a->title" glyph="doc" accent="#0aa5c2" :description="$a->purpose">
        <div class="mt-5 flex flex-wrap gap-2 text-xs">
            <span class="tag bg-ink text-white">{{ $a->stat_type_label }}</span>
            <span class="tag bg-mist text-ink-soft">{{ $a->method_label }}</span>
            @if ($a->romantik_code)<span class="tag bg-sian/15 font-mono text-[#06708a]">Rekomendasi BPS {{ $a->romantik_code }}</span>@endif
        </div>
    </x-page-hero>
    <div class="container-x grid gap-6 py-8 xl:grid-cols-[1fr_320px]">
        <div class="space-y-6">
            <section class="panel p-5 sm:p-6">
                <div class="label-mono">Latar belakang</div>
                <p class="mt-2 leading-relaxed text-ink-soft">{{ $a->background }}</p>
            </section>
            <section>
                <h2 class="mb-3 flex items-center gap-2 font-display text-xl font-bold"><x-heroicon-o-variable class="size-5 text-kuning" /> Variabel <span class="font-mono text-sm text-muted">({{ $a->variables->count() }})</span></h2>
                <div class="grid gap-3 md:grid-cols-2">
                    @foreach ($a->variables as $v)
                        <article class="panel p-5">
                            <h3 class="font-display text-[16px] font-semibold">{{ $v->name }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $v->definition }}</p>
                            @if ($v->concept_list)
                                <div class="label-mono mt-4 mb-1.5">Konsep</div>
                                <div class="flex flex-wrap gap-1.5">@foreach ($v->concept_list as $c)<span class="rounded-md bg-mist px-2 py-0.5 text-xs">{{ $c }}</span>@endforeach</div>
                            @endif
                            <div class="mt-4 grid grid-cols-3 gap-2 border-t border-line pt-3 text-xs">
                                <div><div class="text-muted">Ukuran</div><div class="font-semibold">{{ $v->measure }}</div></div>
                                <div><div class="text-muted">Satuan</div><div class="font-semibold">{{ $v->unit }}</div></div>
                                <div><div class="text-muted">Tipe</div><div class="font-semibold capitalize">{{ $v->data_type }}</div></div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
            <section>
                <h2 class="mb-3 flex items-center gap-2 font-display text-xl font-bold"><x-heroicon-o-presentation-chart-bar class="size-5 text-sian" /> Indikator <span class="font-mono text-sm text-muted">({{ $a->indicators->count() }})</span></h2>
                <div class="space-y-3">
                    @foreach ($a->indicators as $i)
                        <article class="panel grid gap-4 p-5 md:grid-cols-[1fr_1fr]">
                            <div>
                                <h3 class="font-display text-[16px] font-semibold">{{ $i->name }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $i->definition }}</p>
                            </div>
                            <div class="space-y-3 text-sm">
                                <div><div class="label-mono mb-1">Rumus</div><div class="rounded-xl bg-ink px-3 py-2.5 font-mono text-[12px] text-white">{{ $i->formula }}</div></div>
                                <div class="grid grid-cols-2 gap-2 text-xs"><div><div class="text-muted">Ukuran</div><div class="font-semibold">{{ $i->measure }}</div></div><div><div class="text-muted">Satuan</div><div class="font-semibold">{{ $i->unit }}</div></div></div>
                                @if ($i->interpretation)<p class="text-xs text-muted">{{ $i->interpretation }}</p>@endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>
        <aside class="space-y-4">
            <div class="panel p-4">
                <dl class="space-y-3 text-sm">
                    @foreach (['Instansi penyelenggara' => $a->organization->name, 'Penanggung jawab' => $a->pic, 'Sektor kegiatan' => $a->sector_label, 'Cara pengumpulan' => $a->method_label, 'Frekuensi' => ucfirst($a->frequency), 'Cakupan wilayah' => $a->coverage, 'Tahun' => $a->year, 'Diperbarui' => tgl($a->updated_at)] as $k => $v)
                        <div><dt class="text-xs text-muted">{{ $k }}</dt><dd class="font-medium">{{ $v }}</dd></div>
                    @endforeach
                </dl>
            </div>
            @if ($datasets->isNotEmpty())
                <div class="panel p-4">
                    <div class="label-mono mb-2">Dataset dari {{ $a->organization->short }}</div>
                    <ul class="divide-y divide-line">@foreach ($datasets as $d)<li><a href="{{ route('dataset.show', $d->slug) }}" wire:navigate class="block py-2.5 text-sm hover:text-kobalt-700">{{ $d->title }}</a></li>@endforeach</ul>
                </div>
            @endif
        </aside>
    </div>
</x-layouts.app>
