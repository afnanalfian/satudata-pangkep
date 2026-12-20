<x-layouts.app title="Integrasi Data" :crumbs="['Integrasi Data' => null]">
    <x-page-hero eyebrow="Interoperabilitas" title="Integrasi data" glyph="flow" accent="#8f5cf0"
        description="Kumpulan data yang dihasilkan aplikasi perangkat daerah melalui proses integrasi data, mengombinasikan dua atau lebih dataset untuk menghasilkan analisis lain dan mendukung manajemen informasi pemerintah daerah." />
    <div class="container-x grid gap-5 py-8 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($items as $i => $it)
            <x-reveal :delay="($i % 3) * 70">
                <article class="panel panel-hover group relative flex h-full flex-col overflow-hidden">
                    <div class="relative grid h-40 place-items-center overflow-hidden" style="background: {{ $it->color }}12">
                        <div class="dots absolute inset-0 opacity-60"></div>
                        <div class="relative grid size-20 place-items-center rounded-3xl text-white shadow-xl transition duration-500 group-hover:scale-110 group-hover:-rotate-6" style="background: {{ $it->color }}"><x-dynamic-component :component="$it->icon" class="size-10" /></div>
                        <span @class(['absolute top-4 right-4 inline-flex items-center gap-1.5 rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold shadow-sm', 'text-[#0b7a5e]' => $it->status === 'aktif', 'text-[#8a6100]' => $it->status !== 'aktif'])>
                            <span @class(['size-1.5 rounded-full', 'animate-pulse bg-hijau' => $it->status === 'aktif', 'bg-kuning' => $it->status !== 'aktif'])></span>{{ \App\Models\Integration::STATUSES[$it->status] }}
                        </span>
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="font-display text-lg leading-snug font-semibold"><a href="{{ route('integrasi.show', $it->slug) }}" wire:navigate class="after:absolute after:inset-0">{{ $it->title }}</a></h2>
                        <div class="mt-4 border-t border-dashed border-line pt-4 text-sm">
                            <div class="font-mono text-xs font-bold" style="color: {{ $it->color }}">{{ $it->system }}</div>
                            <div class="font-medium">{{ $it->system_name }}</div>
                            <div class="text-xs text-muted">{{ $it->owner }}</div>
                        </div>
                        <div class="mt-auto flex items-center justify-between pt-4 text-xs text-muted">
                            <span>Diperbarui {{ $it->refresh }}</span>
                            <span class="inline-flex items-center gap-1 font-semibold text-kobalt-700">Buka data <x-heroicon-m-arrow-right class="size-3.5" /></span>
                        </div>
                    </div>
                </article>
            </x-reveal>
        @endforeach
    </div>
</x-layouts.app>
