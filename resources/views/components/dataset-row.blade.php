@props(['d', 'compact' => false])
<article {{ $attributes->class('group panel panel-hover relative grid gap-4 overflow-hidden p-4 sm:p-5 md:grid-cols-[1fr_190px_170px]') }}>
    <span class="absolute inset-y-0 left-0 w-1 opacity-70 transition-all duration-300 group-hover:w-1.5 group-hover:opacity-100" style="background: linear-gradient(180deg, {{ $d->sector->color }}, {{ $d->sector->color }}55)"></span>
    <div class="min-w-0">
        <div class="mb-2 flex flex-wrap items-center gap-1.5">
            <span class="tag font-mono" style="background: {{ $d->sector->color }}14; color: {{ $d->sector->color }}">{{ $d->sector->code }}</span>
            @if ($d->nature === 'prioritas')<span class="tag bg-koral-50 text-koral-700"><x-heroicon-s-flag class="size-3" /> Prioritas</span>@endif
            @if ($d->is_sdgs)<span class="tag bg-hijau/10 text-[#0b7a5e]">SDGs</span>@endif
            @if ($d->is_spm)<span class="tag bg-ungu/10 text-[#6b3fd0]">SPM</span>@endif
            @unless ($d->is_available)<span class="tag bg-line text-muted">Belum tersedia</span>@endunless
        </div>
        <h3 class="font-display text-[17px] leading-snug font-semibold text-ink group-hover:text-kobalt-700">
            <a href="{{ route('dataset.show', $d->slug) }}" wire:navigate class="after:absolute after:inset-0">{{ $d->title }}</a>
        </h3>
        <div class="mt-1 font-mono text-[11px] text-muted">{{ $d->code }}</div>
        @unless ($compact)
            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted">
                <span class="inline-flex items-center gap-1"><x-heroicon-o-building-office-2 class="size-3.5" />{{ $d->organization->short }}</span>
                <span class="inline-flex items-center gap-1"><x-heroicon-o-calendar class="size-3.5" />Diperbarui {{ tgl($d->updated_at, 'D MMM Y') }}</span>
                <span class="inline-flex items-center gap-1"><x-heroicon-o-eye class="size-3.5" />{{ angka($d->views) }}</span>
                <span class="inline-flex items-center gap-1"><x-heroicon-o-arrow-down-tray class="size-3.5" />{{ angka($d->downloads) }}</span>
            </div>
        @endunless
    </div>
    <dl class="grid grid-cols-2 gap-3 text-xs md:block md:space-y-2.5 md:border-l md:border-line md:pl-4">
        <div><dt class="text-muted">Sifat data</dt><dd class="font-semibold text-ink-soft">{{ $d->nature_label }}</dd></div>
        <div><dt class="text-muted">Frekuensi</dt><dd class="font-semibold text-ink-soft">{{ $d->frequency_label }}</dd></div>
    </dl>
    <div class="hidden text-xs md:block md:border-l md:border-line md:pl-4">
        <div class="text-muted">Kategori sektoral</div>
        <div class="font-semibold text-ink-soft">{{ $d->sector->name }}</div>
        @php $sum = $d->relationLoaded('values') ? $d->latestSummary() : null; @endphp
        @if ($sum !== null)
            <div class="mt-2 text-muted">Nilai terakhir</div>
            <div class="font-mono text-[13px] font-semibold text-ink">{{ angka($sum, fmod($sum, 1) ? 2 : 0) }} <span class="font-sans text-[11px] font-normal text-muted">{{ $d->unit }}</span></div>
        @endif
    </div>
</article>
