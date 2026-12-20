@php $bySector = $datasets->groupBy(fn ($d) => $d->sector->name)->map->count()->sortDesc(); @endphp
<x-layouts.app :title="$org->name" :crumbs="['Produsen Data' => route('produsen'), $org->short => null]">
    <x-page-hero :eyebrow="\App\Models\Organization::TYPES[$org->type].' · '.$org->short" :title="$org->name" glyph="nodes" :description="$org->description">
        <div class="mt-5 flex flex-wrap gap-x-5 gap-y-2 text-sm text-muted">
            @if ($org->email)<a href="mailto:{{ $org->email }}" class="inline-flex items-center gap-1.5 hover:text-kobalt-700"><x-heroicon-o-envelope class="size-4" />{{ $org->email }}</a>@endif
            @if ($org->phone)<span class="inline-flex items-center gap-1.5"><x-heroicon-o-phone class="size-4" />{{ $org->phone }}</span>@endif
            @if ($org->address)<span class="inline-flex items-center gap-1.5"><x-heroicon-o-map-pin class="size-4" />{{ $org->address }}</span>@endif
        </div>
    </x-page-hero>
    <div class="container-x grid gap-6 py-8 xl:grid-cols-[1fr_300px]">
        <div class="space-y-3">
            <div class="flex items-center justify-between"><h2 class="font-display text-xl font-bold">{{ $datasets->count() }} dataset</h2><a href="{{ route('dataset', ['produsen' => $org->slug]) }}" wire:navigate class="text-sm font-semibold text-kobalt-700">Buka di katalog →</a></div>
            @forelse ($datasets as $d)
                <x-dataset-row :d="$d" compact />
            @empty
                <div class="panel p-10 text-center text-muted">Belum ada dataset terbit.</div>
            @endforelse
        </div>
        <aside class="space-y-4">
            <div class="panel p-5">
                <div class="label-mono mb-3">Sebaran per sektor</div>
                <ul class="space-y-2.5">
                    @foreach ($bySector as $name => $n)
                        <li class="text-sm"><div class="flex justify-between"><span class="truncate text-ink-soft">{{ $name }}</span><span class="font-mono text-xs font-semibold">{{ $n }}</span></div><div class="mt-1 h-1.5 rounded-full bg-mist"><div class="h-full rounded-full bg-kobalt-600" style="width: {{ $n / max(1, $bySector->max()) * 100 }}%"></div></div></li>
                    @endforeach
                </ul>
            </div>
            @if ($activities->isNotEmpty())
                <div class="panel p-5">
                    <div class="label-mono mb-2">Metadata kegiatan</div>
                    <ul class="divide-y divide-line">
                        @foreach ($activities as $a)
                            <li><a href="{{ route('metadata.kegiatan', $a->slug) }}" wire:navigate class="block py-2.5 text-sm hover:text-kobalt-700">{{ $a->title }}<span class="mt-0.5 block text-xs text-muted">{{ $a->year }} · {{ $a->variables_count }} variabel · {{ $a->indicators_count }} indikator</span></a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
</x-layouts.app>
