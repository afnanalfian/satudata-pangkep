<x-layouts.app title="Diseminasi" :crumbs="['Diseminasi' => null]">
    <x-page-hero eyebrow="Diseminasi (penyajian)" title="Analisis data statistik" glyph="bars" accent="#12a37f"
        description="Analisis data statistik adalah proses mengumpulkan, mengolah, dan menafsirkan data numerik untuk mengidentifikasi pola dan tren. Hasilnya disajikan dalam bentuk dokumen, infografis, dan video untuk mendukung pengambilan keputusan." />
    <div class="container-x py-8">
        <div class="inline-flex rounded-xl border border-line bg-white p-1">
            @foreach (['dokumen' => ['Dokumen', 'heroicon-o-document-text'], 'infografis' => ['Infografis', 'heroicon-o-photo'], 'video' => ['Video', 'heroicon-o-play-circle']] as $k => [$l, $ic])
                <a href="{{ route('diseminasi', ['tipe' => $k]) }}" wire:navigate @class(['inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold transition', 'bg-ink text-white' => $type === $k, 'text-ink-soft hover:bg-mist' => $type !== $k])>
                    <x-dynamic-component :component="$ic" class="size-4" />{{ $l }}<span class="font-mono text-[10px] opacity-60">{{ $counts[$k] ?? 0 }}</span>
                </a>
            @endforeach
        </div>

        <div @class(['mt-6 grid gap-5', 'sm:grid-cols-2 lg:grid-cols-3' => $type !== 'video', 'sm:grid-cols-2 xl:grid-cols-4' => $type === 'video'])>
            @forelse ($items as $i => $p)
                <x-reveal :delay="($i % 4) * 60">
                    <article class="panel panel-hover group relative flex h-full flex-col overflow-hidden">
                        <div class="relative overflow-hidden">
                            <x-pub-cover :p="$p" :ratio="$type === 'video' ? 'aspect-[4/5]' : 'aspect-[4/3]'" class="transition duration-500 group-hover:scale-[1.03]" />
                            @if ($type === 'video')
                                <span class="absolute inset-0 grid place-items-center"><span class="grid size-14 place-items-center rounded-full bg-white/90 text-ink shadow-xl transition group-hover:scale-110"><x-heroicon-s-play class="ml-0.5 size-6" /></span></span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center gap-2 text-[11px]">
                                @if ($p->sector)<span class="tag font-mono" style="background: {{ $p->sector->color }}14; color: {{ $p->sector->color }}">{{ $p->sector->code }}</span>@endif
                                <span class="text-muted">{{ $p->organization?->short }}</span>
                            </div>
                            <h2 class="mt-2 font-display text-[17px] leading-snug font-semibold group-hover:text-kobalt-700"><a href="{{ route('diseminasi.show', $p->slug) }}" wire:navigate class="after:absolute after:inset-0">{{ $p->title }}</a></h2>
                            @if ($type !== 'video')<p class="mt-2 line-clamp-3 text-sm text-muted">{{ $p->excerpt }}</p>@endif
                            <div class="mt-auto flex flex-wrap items-center gap-x-3 gap-y-1 pt-4 text-[11px] text-muted">
                                <span class="inline-flex items-center gap-1"><x-heroicon-o-calendar class="size-3.5" />{{ tgl($p->published_at, 'D MMM Y') }}</span>
                                <span class="inline-flex items-center gap-1"><x-heroicon-o-eye class="size-3.5" />{{ angka($p->views) }}</span>
                                @if ($type === 'dokumen')<span class="inline-flex items-center gap-1"><x-heroicon-o-arrow-down-tray class="size-3.5" />{{ angka($p->downloads) }}</span>@endif
                            </div>
                        </div>
                    </article>
                </x-reveal>
            @empty
                <div class="panel col-span-full p-12 text-center text-muted">Belum ada publikasi.</div>
            @endforelse
        </div>
        <div class="mt-6">{{ $items->links() }}</div>
    </div>
</x-layouts.app>
