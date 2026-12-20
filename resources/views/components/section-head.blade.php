@props(['title', 'eyebrow' => null, 'link' => null, 'linkLabel' => 'Lihat semua'])
<div {{ $attributes->class('mb-6 flex items-end justify-between gap-4') }}>
    <div>
        @if ($eyebrow)<div class="label-mono mb-2 flex items-center gap-2"><span class="inline-block size-1.5 rounded-full bg-koral-500"></span>{{ $eyebrow }}</div>@endif
        <h2 class="font-display text-2xl leading-tight font-bold sm:text-[30px]">{{ $title }}</h2>
        {{ $slot }}
    </div>
    @if ($link)
        <a href="{{ $link }}" wire:navigate class="group hidden shrink-0 items-center gap-1.5 text-sm font-semibold text-kobalt-700 sm:inline-flex">{{ $linkLabel }} <x-heroicon-m-arrow-right class="size-4 transition group-hover:translate-x-0.5" /></a>
    @endif
</div>
