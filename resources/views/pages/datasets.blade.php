<x-layouts.app title="Dataset" :crumbs="['Dataset' => null]">
    <x-page-hero eyebrow="Katalog data" title="Dataset" glyph="grid"
        description="Kumpulan data mentah berupa tabel yang bisa diolah lebih lanjut. Satu Data Pangkep menyediakan akses ke koleksi dataset dari seluruh perangkat daerah di Kabupaten Pangkajene dan Kepulauan, siap diunduh dalam CSV atau JSON." />
    <livewire:dataset-browser />
</x-layouts.app>
