@php $c = $sector->color; @endphp
<x-layouts.app :title="$sector->name" :crumbs="['Infografik' => route('infografik'), $sector->name => null]">
    <section class="relative overflow-hidden text-white" style="background: {{ $c }}">
        <div class="dots-light absolute inset-0"></div>
        <x-dynamic-component :component="$sector->icon" class="absolute -right-10 -bottom-16 size-80 opacity-10" />
        <div class="container-x relative py-10 md:py-14">
            <a href="{{ route('infografik') }}" wire:navigate class="inline-flex items-center gap-1.5 rounded-lg bg-white/15 px-2.5 py-1 text-xs font-semibold backdrop-blur hover:bg-white/25">Kategori sektoral <x-heroicon-m-chevron-right class="size-3.5" /></a>
            <div class="mt-4 font-mono text-sm font-bold opacity-75">{{ $sector->code }}</div>
            <h1 class="mt-1 max-w-3xl font-display text-4xl leading-[1.02] font-bold sm:text-5xl">{{ $sector->name }}</h1>
            <p class="mt-4 max-w-2xl text-white/85">{{ $sector->description }}</p>
            <div class="mt-6 flex flex-wrap gap-2">
                @foreach ($sectors as $s)
                    <a href="{{ route('infografik.sektor', $s['slug']) }}" wire:navigate @class(['rounded-lg px-2.5 py-1 font-mono text-xs font-bold transition', 'bg-white text-ink' => $s['id'] === $sector->id, 'bg-white/15 hover:bg-white/30' => $s['id'] !== $sector->id])>{{ $s['code'] }}</a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="container-x grid gap-4 py-8 lg:grid-cols-[1.4fr_1fr]">
        <x-reveal class="panel grid gap-6 p-5 sm:grid-cols-[1fr_200px]">
            @php $max = max(1, $stat['prioritas'], $stat['non_prioritas']); @endphp
            <div class="flex h-56 items-end gap-6 border-b border-line px-4">
                @foreach ([['Prioritas', $stat['prioritas'], '#f26b4b'], ['Non prioritas', $stat['non_prioritas'], $c === '#f26b4b' ? '#2f4bff' : $c]] as $i => [$l, $v, $col])
                    <div class="flex flex-1 flex-col items-center justify-end" style="height: 100%">
                        <span class="mb-1 font-mono text-sm font-bold">{{ $v }}</span>
                        <div class="grow-y w-full max-w-[110px] rounded-t-lg" style="height: {{ $v / $max * 85 }}%; background: {{ $col }}; --d: {{ $i * 120 }}ms"></div>
                    </div>
                @endforeach
            </div>
            <div class="flex flex-col justify-center gap-5">
                <div><div class="flex items-center gap-2 text-sm text-muted"><span class="size-2.5 rounded-full bg-koral-500"></span>Dataset prioritas</div><div class="font-display text-4xl font-bold">{{ $stat['prioritas'] }}</div></div>
                <div><div class="flex items-center gap-2 text-sm text-muted"><span class="size-2.5 rounded-full" style="background: {{ $c === '#f26b4b' ? '#2f4bff' : $c }}"></span>Non prioritas</div><div class="font-display text-4xl font-bold">{{ $stat['non_prioritas'] }}</div></div>
            </div>
        </x-reveal>
        <x-reveal delay="100" class="flex flex-col gap-4">
            @php $pa = round($stat['available'] / max(1, $stat['total']) * 100, 2); @endphp
            <div class="panel p-5">
                <div class="flex items-center justify-between text-sm"><span class="font-semibold">Data tersedia</span><span class="font-mono text-xs text-muted">{{ persen($pa, 2) }}</span></div>
                <div class="mt-1 text-xs text-muted">{{ $stat['available'] }} dataset</div>
                <div class="mt-2 h-2 overflow-hidden rounded-full bg-mist"><div class="grow-x h-full rounded-full bg-hijau" style="width: {{ $pa }}%"></div></div>
                <div class="mt-5 flex items-center justify-between text-sm"><span class="font-semibold">Data belum tersedia</span><span class="font-mono text-xs text-muted">{{ persen(100 - $pa, 2) }}</span></div>
                <div class="mt-1 text-xs text-muted">{{ $stat['total'] - $stat['available'] }} dataset</div>
                <div class="mt-2 h-2 overflow-hidden rounded-full bg-mist"><div class="grow-x h-full rounded-full bg-koral-500" style="width: {{ 100 - $pa }}%"></div></div>
            </div>
            <div class="panel flex-1 p-5">
                <div class="label-mono mb-3">Produsen data</div>
                <ul class="space-y-2">
                    @foreach ($orgs->take(6) as $o)
                        <li class="flex items-center gap-2 text-sm"><a href="{{ route('produsen.show', $o->organization->slug) }}" wire:navigate class="min-w-0 flex-1 truncate hover:text-kobalt-700">{{ $o->organization->name }}</a><span class="font-mono text-xs font-semibold">{{ $o->c }}</span></li>
                    @endforeach
                </ul>
            </div>
        </x-reveal>
    </section>

    @if ($highlights->isNotEmpty())
        <section class="container-x grid gap-4 pb-8 lg:grid-cols-2">
            @foreach ($highlights as $h)
                @php $t = $h->totals(); $pct = $h->isPercentage(); $n = max(1, count($h->labels())); @endphp
                <x-reveal class="panel p-5">
                    <div class="label-mono">Sorotan · {{ $h->organization?->short }}</div>
                    <a href="{{ route('dataset.show', $h->slug) }}" wire:navigate class="mt-1 block font-display text-lg font-bold hover:text-kobalt-700">{{ $h->title }}</a>
                    <x-chart class="mt-3" type="area" :unit="$h->unit" :height="220" :table="false" :labels="array_map('strval', array_keys($t))"
                        :series="[['name' => $pct ? 'Rata-rata' : 'Jumlah', 'color' => $c, 'data' => array_map(fn ($v) => $pct ? round($v / $n, 2) : $v, array_values($t))]]" />
                </x-reveal>
            @endforeach
        </section>
    @endif

    <section class="container-x pb-6">
        <div class="panel overflow-hidden">
            <div class="border-b border-line p-5 sm:px-6">
                <div class="label-mono">Daftar data</div>
                <h2 class="mt-1 font-display text-2xl font-bold">Data {{ $sector->name }}</h2>
            </div>
            <livewire:priority-table :sector-id="$sector->id" :all-natures="true" />
        </div>
    </section>
</x-layouts.app>
