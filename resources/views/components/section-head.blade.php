@props(['title', 'eyebrow' => null, 'link' => null, 'linkLabel' => 'Lihat semua'])
<div {{ $attributes->class('mb-6 flex items-end justify-between gap-4') }}>
    <div>
        @if ($eyebrow)<div class="mb-3 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-kobalt-50 to-koral-50 py-1 pr-3 pl-1.5 font-mono text-[11px] font-medium tracking-[0.12em] text-kobalt-800 uppercase ring-1 ring-kobalt-100"><span class="grid size-4 place-items-center rounded-full bg-white"><span class="size-1.5 rounded-full bg-koral-500"></span></span>{{ $eyebrow }}</div>@endif
        <h2 class="font-display text-2xl leading-tight font-bold sm:text-[30px]">{{ $title }}</h2>
        {{ $slot }}
    </div>
    @if ($link)
        <a href="{{ $link }}" wire:navigate class="group hidden shrink-0 items-center gap-1.5 text-sm font-semibold text-kobalt-700 sm:inline-flex">{{ $linkLabel }} <x-heroicon-m-arrow-right class="size-4 transition group-hover:translate-x-0.5" /></a>
    @endif
</div>
