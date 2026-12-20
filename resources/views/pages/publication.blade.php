<x-layouts.app :title="$p->title" :description="$p->excerpt" :crumbs="['Diseminasi' => route('diseminasi', ['tipe' => $p->type]), $p->type_label => null]">
    <div class="container-x grid gap-8 py-8 lg:grid-cols-[360px_1fr] lg:py-12">
        <div class="lg:sticky lg:top-24 lg:self-start">
            @if ($p->type === 'video' && $p->youtube_id)
                <div class="overflow-hidden rounded-2xl border border-line bg-ink shadow-xl"><iframe class="aspect-video w-full" src="https://www.youtube-nocookie.com/embed/{{ $p->youtube_id }}" title="{{ $p->title }}" allowfullscreen loading="lazy"></iframe></div>
            @else
                <div class="overflow-hidden rounded-2xl border border-line shadow-[0_30px_60px_-30px_rgb(16_19_28/.5)]"><x-pub-cover :p="$p" /></div>
            @endif
        </div>
        <article>
            <div class="flex flex-wrap items-center gap-2">
                <span class="tag bg-ink text-white">{{ $p->type_label }}</span>
                @if ($p->sector)<a href="{{ route('infografik.sektor', $p->sector->slug) }}" wire:navigate class="tag font-mono" style="background: {{ $p->sector->color }}14; color: {{ $p->sector->color }}">{{ $p->sector->code }} · {{ $p->sector->name }}</a>@endif
            </div>
            <h1 class="mt-4 font-display text-3xl leading-tight font-bold text-balance sm:text-4xl">{{ $p->title }}</h1>
            <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-sm text-muted">
                @if ($p->organization)<span>{{ $p->organization->name }}</span>@endif
                <span>{{ tgl($p->published_at) }}</span>
                @if ($p->pages)<span>{{ $p->pages }} halaman</span>@endif
                <span>{{ angka($p->views) }} kali dilihat</span>
            </div>
            <div class="prose-sd mt-6">{!! $p->body !!}</div>
            <div class="mt-8 flex flex-wrap gap-2">
                @if ($p->file)
                    <a href="{{ route('diseminasi.unduh', $p->slug) }}" class="btn btn-primary"><x-heroicon-o-arrow-down-tray class="size-4" /> Unduh dokumen</a>
                @elseif ($p->type === 'dokumen')
                    <span class="btn btn-ghost pointer-events-none opacity-70"><x-heroicon-o-clock class="size-4" /> Berkas PDF segera diunggah</span>
                @elseif ($p->type === 'video' && ! $p->youtube_id)
                    <span class="btn btn-ghost pointer-events-none opacity-70"><x-heroicon-o-clock class="size-4" /> Video segera tayang</span>
                @endif
                <a href="{{ route('dataset', ['sektor' => $p->sector?->code]) }}" wire:navigate class="btn btn-ghost">Lihat dataset terkait</a>
            </div>

            @if ($more->isNotEmpty())
                <div class="mt-12 border-t border-line pt-8">
                    <div class="label-mono mb-4">{{ $p->type_label }} lainnya</div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        @foreach ($more as $m)
                            <a href="{{ route('diseminasi.show', $m->slug) }}" wire:navigate class="group">
                                <div class="overflow-hidden rounded-xl border border-line"><x-pub-cover :p="$m" ratio="aspect-[4/3]" /></div>
                                <div class="mt-2 text-sm font-semibold group-hover:text-kobalt-700">{{ $m->title }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </article>
    </div>
</x-layouts.app>
