@php
    $base = url('/api/v1');
    $endpoints = [
        ['GET', '/datasets', 'Daftar dataset (paginasi).', 'q, sektor (kode/slug), produsen (slug), sifat (prioritas|non_prioritas), per_page (maks. 100), page'],
        ['GET', '/datasets/{slug}', 'Detail dataset beserta seluruh nilai data.', '—'],
        ['GET', '/sektor', 'Daftar kategori sektoral dan jumlah dataset.', '—'],
        ['GET', '/produsen', 'Daftar produsen data dan jumlah dataset.', '—'],
        ['GET', '/statistik', 'Ringkasan statistik katalog.', '—'],
    ];
@endphp
<x-layouts.app title="API Developer" :crumbs="['API Developer' => null]">
    <x-page-hero eyebrow="Interoperabilitas" title="API terbuka untuk pengembang" glyph="flow"
        description="Akses seluruh dataset publik dalam format JSON tanpa kunci API. Batas pemakaian 120 permintaan per menit per alamat IP. Cantumkan sumber data sesuai lisensi CC BY 4.0." />
    <div class="container-x grid gap-6 py-8 xl:grid-cols-[1fr_1fr]">
        <div class="space-y-3">
            <div class="panel p-4"><div class="label-mono">Base URL</div><code class="mt-1 block font-mono text-sm break-all text-kobalt-700">{{ $base }}</code></div>
            @foreach ($endpoints as [$m, $path, $desc, $params])
                <div class="panel p-4">
                    <div class="flex items-center gap-2"><span class="rounded-md bg-hijau/15 px-2 py-0.5 font-mono text-[11px] font-bold text-[#0b7a5e]">{{ $m }}</span><code class="font-mono text-sm font-semibold">{{ $path }}</code></div>
                    <p class="mt-2 text-sm text-ink-soft">{{ $desc }}</p>
                    <p class="mt-1 text-xs text-muted">Parameter: <span class="font-mono">{{ $params }}</span></p>
                </div>
            @endforeach
        </div>
        <div class="space-y-4">
            <div class="overflow-hidden rounded-2xl bg-ink text-white">
                <div class="flex items-center gap-1.5 border-b border-white/10 px-4 py-3"><span class="size-2.5 rounded-full bg-koral-500"></span><span class="size-2.5 rounded-full bg-kuning"></span><span class="size-2.5 rounded-full bg-hijau"></span><span class="ml-2 font-mono text-[11px] text-white/50">terminal</span></div>
                <pre class="scrollbar-thin overflow-x-auto p-4 font-mono text-[12px] leading-relaxed"><span class="text-white/40"># Cari dataset tentang penduduk</span>
<span class="text-koral-300">curl</span> "{{ $base }}/datasets?q=penduduk&amp;per_page=5"

<span class="text-white/40"># Ambil seluruh nilai satu dataset</span>
<span class="text-koral-300">curl</span> "{{ $base }}/datasets/{{ $sample?->slug }}"</pre>
            </div>
            <div class="overflow-hidden rounded-2xl border border-line bg-white">
                <div class="border-b border-line px-4 py-3 font-mono text-[11px] text-muted">Contoh respons</div>
                <pre class="scrollbar-thin max-h-[420px] overflow-auto p-4 font-mono text-[12px] leading-relaxed text-ink-soft">{{ $sample ? json_encode(['data' => array_merge($sample->load('values', 'organization', 'sector')->toApi(true), ['data' => collect($sample->toApi(true)['data'])->take(4)->all()])], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '' }}</pre>
            </div>
        </div>
    </div>
</x-layouts.app>
