<x-layouts.app title="Produsen Data" :crumbs="['Produsen Data' => null]">
    <x-page-hero eyebrow="Tata kelola" title="Produsen data" glyph="nodes"
        description="Perangkat daerah dan kecamatan yang menghasilkan data sektoral sesuai urusan pemerintahan yang diampu. Data diverifikasi walidata sebelum terbit di portal." />
    <div class="container-x py-8" x-data="{ f: '', type: '' }">
        <div class="panel flex flex-col gap-2 p-2 sm:flex-row sm:items-center">
            <div class="relative flex-1"><x-heroicon-o-magnifying-glass class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted" /><input type="search" x-model="f" placeholder="Cari produsen data…" class="field !border-transparent !pl-9"></div>
            <div class="flex gap-1 overflow-x-auto rounded-xl bg-mist p-1 text-xs font-semibold scrollbar-none">
                @foreach (['' => 'Semua'] + \App\Models\Organization::TYPES as $k => $l)
                    <button type="button" x-on:click="type = '{{ $k }}'" :class="type === '{{ $k }}' ? 'bg-white shadow-sm text-ink' : 'text-muted'" class="shrink-0 rounded-lg px-3 py-1.5">{{ $l }}</button>
                @endforeach
            </div>
        </div>
        <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($orgs as $o)
                <a href="{{ route('produsen.show', $o['slug']) }}" wire:navigate x-show="(!type || type === '{{ $o['type'] }}') && (!f || {{ \Illuminate\Support\Js::from(mb_strtolower($o['name'].' '.$o['short'])) }}.includes(f.toLowerCase()))"
                    class="panel panel-hover group flex items-center gap-4 p-4">
                    <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-mist font-mono text-[10px] font-bold text-ink-soft group-hover:bg-kobalt-600 group-hover:text-white">{{ \Illuminate\Support\Str::limit(str_replace('KEC ', '', $o['short']), 6, '') }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm leading-snug font-semibold">{{ $o['name'] }}</span>
                        <span class="mt-0.5 block text-xs text-muted">{{ \App\Models\Organization::TYPES[$o['type']] }} · {{ $o['short'] }}</span>
                    </span>
                    <span class="text-right"><span class="block font-display text-xl font-bold">{{ $o['datasets_count'] }}</span><span class="text-[10px] text-muted">dataset</span></span>
                </a>
            @endforeach
        </div>
    </div>
</x-layouts.app>
