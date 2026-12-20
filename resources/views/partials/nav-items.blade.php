@php
    $nav = [
        'Jelajah' => [
            ['Beranda', 'home', 'heroicon-o-home', 'home'],
            ['Dataset', 'dataset', 'heroicon-o-circle-stack', 'dataset*'],
            ['Metadata', 'metadata', 'heroicon-o-document-magnifying-glass', 'metadata*'],
            ['Infografik', 'infografik', 'heroicon-o-chart-pie', 'infografik*'],
            ['Diseminasi', 'diseminasi', 'heroicon-o-presentation-chart-line', 'diseminasi*'],
            ['Integrasi Data', 'integrasi', 'heroicon-o-arrows-right-left', 'integrasi*'],
        ],
        'Tata Kelola' => [
            ['Data Prioritas', 'prioritas', 'heroicon-o-flag', 'prioritas'],
            ['Produsen Data', 'produsen', 'heroicon-o-building-office-2', 'produsen*'],
            ['Rencana Aksi', 'rencana-aksi', 'heroicon-o-clipboard-document-check', 'rencana-aksi'],
        ],
        'Layanan' => [
            ['Permintaan Data', 'permintaan', 'heroicon-o-inbox-arrow-down', 'permintaan'],
            ['API Developer', 'developer', 'heroicon-o-code-bracket', 'developer'],
            ['Tentang & FAQ', 'tentang', 'heroicon-o-information-circle', 'tentang*|faq'],
        ],
    ];
@endphp
<nav class="space-y-6" aria-label="Navigasi utama">
    @foreach ($nav as $group => $items)
        <div>
            <div class="label-mono mb-2 px-3 !text-[10px]">{{ $group }}</div>
            <ul class="space-y-0.5">
                @foreach ($items as [$label, $route, $icon, $pattern])
                    @php $active = collect(explode('|', $pattern))->contains(fn ($p) => request()->routeIs($p)); @endphp
                    <li>
                        <a href="{{ route($route) }}" wire:navigate @class([
                            'group relative flex items-center gap-3 rounded-xl px-3 py-2 text-[14px] font-medium transition',
                            'bg-kobalt-600 text-white shadow-[0_10px_20px_-12px_rgb(47_75_255/.9)]' => $active,
                            'text-ink-soft hover:bg-mist hover:text-ink' => ! $active,
                        ])>
                            <x-dynamic-component :component="$icon" @class(['size-[18px] shrink-0', 'text-white' => $active, 'text-muted group-hover:text-kobalt-600' => ! $active]) />
                            {{ $label }}
                            @if ($route === 'dataset')
                                <span @class(['ml-auto rounded-md px-1.5 py-0.5 font-mono text-[10px]', 'bg-white/20' => $active, 'bg-mist text-muted' => ! $active])>{{ \App\Support\Stats::summary()['total'] }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</nav>
