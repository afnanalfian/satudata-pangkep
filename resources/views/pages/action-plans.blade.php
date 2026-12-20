<x-layouts.app title="Rencana Aksi" :crumbs="['Rencana Aksi' => null]">
    <x-page-hero eyebrow="Tata kelola Satu Data" :title="'Rencana aksi tata kelola Satu Data '.$year" glyph="bars"
        description="Permasalahan, rencana aksi, penanggung jawab, ukuran keberhasilan, dan target capaian penyelenggaraan Satu Data daerah. Progres diperbarui walidata setiap bulan.">
        @if ($years->count() > 1)
            <div class="mt-5 flex gap-2">@foreach ($years as $y)<a href="{{ route('rencana-aksi', ['tahun' => $y]) }}" wire:navigate @class(['rounded-lg px-3 py-1.5 font-mono text-sm font-semibold', 'bg-ink text-white' => $y == $year, 'border border-line bg-white' => $y != $year])>{{ $y }}</a>@endforeach</div>
        @endif
    </x-page-hero>
    <div class="container-x py-8">
        <div class="relative space-y-4 before:absolute before:top-2 before:bottom-2 before:left-[19px] before:w-px before:bg-line-strong md:before:left-[23px]">
            @foreach ($plans as $i => $p)
                <x-reveal :delay="$i * 60" class="relative grid grid-cols-[40px_1fr] gap-4 md:grid-cols-[48px_1fr]">
                    <span @class(['relative z-10 grid size-10 place-items-center rounded-xl font-mono text-sm font-bold md:size-12', 'bg-hijau text-white' => $p->progress >= 100, 'bg-kobalt-600 text-white' => $p->progress < 100 && $p->progress >= 50, 'border border-line-strong bg-white' => $p->progress < 50])>{{ $p->number }}</span>
                    <div class="panel grid gap-5 p-5 lg:grid-cols-[1.1fr_1fr_1fr]">
                        <div>
                            <div class="label-mono">Permasalahan</div>
                            <p class="mt-1 text-sm text-ink-soft">{{ $p->problem }}</p>
                            <div class="label-mono mt-4">Rencana aksi daerah</div>
                            <p class="mt-1 font-display text-[16px] leading-snug font-semibold">{{ $p->action }}</p>
                        </div>
                        <div class="text-sm">
                            <div class="label-mono">Ukuran keberhasilan</div>
                            <p class="mt-1 text-ink-soft">{{ $p->indicator }}</p>
                            <div class="label-mono mt-4">Target capaian</div>
                            <p class="mt-1 text-ink-soft">{{ $p->target }}</p>
                        </div>
                        <div class="text-sm">
                            <div class="grid grid-cols-2 gap-3">
                                <div><div class="label-mono">PD penanggung jawab</div><p class="mt-1 font-semibold">{{ $p->pic }}</p></div>
                                <div><div class="label-mono">Waktu</div><p class="mt-1 font-semibold">{{ $p->timeline }}</p></div>
                            </div>
                            <div class="mt-4 flex items-center justify-between"><span class="label-mono">Progres</span><span class="font-mono text-sm font-bold">{{ $p->progress }}%</span></div>
                            <div class="mt-1.5 h-2.5 overflow-hidden rounded-full bg-mist"><div class="grow-x h-full rounded-full {{ $p->progress >= 100 ? 'bg-hijau' : 'bg-kobalt-600' }}" style="width: {{ $p->progress }}%"></div></div>
                        </div>
                    </div>
                </x-reveal>
            @endforeach
        </div>
    </div>
</x-layouts.app>
