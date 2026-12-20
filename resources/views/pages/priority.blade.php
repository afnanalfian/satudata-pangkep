@php $stats = \App\Support\Stats::summary(); @endphp
<x-layouts.app title="Data Prioritas" :crumbs="['Data Prioritas' => null]">
    <x-page-hero eyebrow="Forum Satu Data" title="Daftar data prioritas" glyph="layers" accent="#f26b4b"
        description="Data prioritas adalah data terpilih dari daftar data yang akan dikumpulkan pada tahun berikutnya dan disepakati dalam Forum Satu Data Kabupaten Pangkajene dan Kepulauan.">
        <div class="mt-6 flex flex-wrap gap-3">
            <div class="rounded-xl border border-line bg-white px-4 py-2.5"><div class="font-display text-2xl font-bold">{{ $stats['prioritas'] }}</div><div class="text-xs text-muted">Data prioritas</div></div>
            <div class="rounded-xl border border-line bg-white px-4 py-2.5"><div class="font-display text-2xl font-bold text-hijau">{{ $stats['prioritas_available'] }}</div><div class="text-xs text-muted">Sudah tersedia</div></div>
            <div class="rounded-xl border border-line bg-white px-4 py-2.5"><div class="font-display text-2xl font-bold text-koral-600">{{ $stats['prioritas'] - $stats['prioritas_available'] }}</div><div class="text-xs text-muted">Belum tersedia</div></div>
        </div>
    </x-page-hero>
    <div class="container-x py-8"><div class="panel overflow-hidden"><livewire:priority-table /></div></div>
</x-layouts.app>
