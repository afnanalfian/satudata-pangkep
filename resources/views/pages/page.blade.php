<x-layouts.app :title="$page->title" :crumbs="['Tentang' => route('tentang'), $page->title => null]">
    <x-page-hero eyebrow="Tentang" :title="$page->title" :description="$page->subtitle" glyph="layers" />
    <div class="container-x grid gap-8 py-8 lg:grid-cols-[240px_1fr]">
        <nav class="flex gap-1 overflow-x-auto scrollbar-none lg:flex-col lg:self-start lg:sticky lg:top-24">
            @foreach ($pages as $pg)
                <a href="{{ route('tentang', $pg->slug) }}" wire:navigate @class(['shrink-0 rounded-xl px-3 py-2 text-sm font-medium transition', 'bg-ink text-white' => $pg->slug === $page->slug, 'text-ink-soft hover:bg-white' => $pg->slug !== $page->slug])>{{ $pg->title }}</a>
            @endforeach
            <a href="{{ route('faq') }}" wire:navigate class="shrink-0 rounded-xl px-3 py-2 text-sm font-medium text-ink-soft hover:bg-white">Tanya jawab (FAQ)</a>
        </nav>
        <div>
            <article class="panel prose-sd p-6 sm:p-8">{!! $page->body !!}</article>
            @if ($page->slug === 'tentang')
                <div class="mt-6 grid gap-3 sm:grid-cols-3">
                    @foreach ([['Walidata', 'Diskominfo SP', 'Mengumpulkan, memeriksa, dan menyebarluaskan data dari produsen data.', 'heroicon-o-server-stack', '#2f4bff'], ['Produsen data', $stats['organizations'].' perangkat daerah', 'Menghasilkan data sesuai standar dan menyerahkannya ke walidata.', 'heroicon-o-building-office-2', '#f26b4b'], ['Pembina data', 'BPS Kab. Pangkep', 'Membina standar data, metadata, dan rekomendasi kegiatan statistik.', 'heroicon-o-academic-cap', '#12a37f']] as [$r, $w, $desc, $ic, $c])
                        <div class="panel p-5"><span class="grid size-10 place-items-center rounded-xl text-white" style="background: {{ $c }}"><x-dynamic-component :component="$ic" class="size-5" /></span><div class="mt-4 label-mono">{{ $r }}</div><div class="mt-1 font-display text-lg font-bold">{{ $w }}</div><p class="mt-1 text-sm text-muted">{{ $desc }}</p></div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
