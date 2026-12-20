@props(['title' => null, 'description' => null, 'crumbs' => []])
@php
    $siteName = setting('site_name', 'Satu Data Pangkep');
    $fullTitle = $title ? $title.' · '.$siteName : $siteName.' · Portal Satu Data Kabupaten Pangkajene dan Kepulauan';
    $desc = \Illuminate\Support\Str::limit(strip_tags($description ?? setting('hero_subtitle', '')), 160);
    $is = fn (string $pattern) => collect(explode('|', $pattern))->contains(fn ($p) => request()->routeIs($p));
    $menu = [
        ['Beranda', 'home', 'home'],
        ['Dataset', 'dataset', 'dataset*'],
        ['Metadata', 'metadata', 'metadata*'],
        ['Infografik', 'infografik', 'infografik*'],
        ['Diseminasi', 'diseminasi', 'diseminasi*'],
    ];
    $dropdowns = [
        'Tata Kelola' => [
            ['Data Prioritas', 'prioritas', 'prioritas', 'heroicon-o-flag', '#f26b4b', 'Data wajib hasil Forum Satu Data'],
            ['Produsen Data', 'produsen', 'produsen*', 'heroicon-o-building-office-2', '#2f4bff', 'Perangkat daerah & kecamatan'],
            ['Integrasi Data', 'integrasi', 'integrasi*', 'heroicon-o-arrows-right-left', '#8f5cf0', 'Data otomatis dari aplikasi OPD'],
            ['Rencana Aksi', 'rencana-aksi', 'rencana-aksi', 'heroicon-o-clipboard-document-check', '#12a37f', 'Target tata kelola tahun berjalan'],
        ],
        'Layanan' => [
            ['Permintaan Data', 'permintaan', 'permintaan', 'heroicon-o-inbox-arrow-down', '#e6a100', 'Ajukan data yang belum tersedia'],
            ['API Developer', 'developer', 'developer', 'heroicon-o-code-bracket', '#0aa5c2', 'Akses JSON terbuka tanpa kunci'],
            ['Tentang Satu Data', 'tentang', 'tentang*', 'heroicon-o-information-circle', '#2f4bff', 'Dasar hukum & tata kelola'],
            ['Tanya Jawab', 'faq', 'faq', 'heroicon-o-chat-bubble-left-right', '#f26b4b', 'Pertanyaan yang sering diajukan'],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#121a52">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $desc }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:type" content="website">
    <link rel="icon" href="{{ media_url(setting('logo', 'images/logo-pangkep.png')) }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen overflow-x-hidden" x-data="{ drawer: false }" x-on:keydown.escape.window="drawer = false">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] focus:rounded-lg focus:bg-kobalt-600 focus:px-4 focus:py-2 focus:text-white">Lewati ke konten</a>

    {{-- ===== Bilah info (atas) ===== --}}
    <div class="relative hidden bg-kobalt-950 text-[12px] text-white/70 lg:block">
        <div class="container-x flex h-9 items-center gap-4">
            <span class="inline-flex items-center gap-2"><span class="relative flex size-1.5"><span class="absolute inline-flex size-full animate-ping rounded-full bg-hijau opacity-75"></span><span class="relative size-1.5 rounded-full bg-hijau"></span></span>Portal resmi data sektoral Pemkab Pangkajene dan Kepulauan</span>
            <span x-data="clock" class="hidden font-mono text-[11px] text-white/50 xl:inline"><span x-text="date"></span> · <span x-text="time + ' WITA'"></span></span>
            <nav class="ml-auto flex items-center gap-4" aria-label="Tautan luar">
                <a href="{{ setting('portal_url', 'https://pangkepkab.go.id') }}" target="_blank" rel="noopener" class="transition hover:text-white">Portal Pangkep</a>
                <a href="{{ setting('sdi_url', 'https://data.go.id') }}" target="_blank" rel="noopener" class="transition hover:text-white">Satu Data Indonesia</a>
                <a href="{{ setting('bps_url', 'https://pangkepkab.bps.go.id') }}" target="_blank" rel="noopener" class="transition hover:text-white">BPS Pangkep</a>
                <a href="{{ setting('ppid_url', 'https://eppid.pangkepkab.go.id') }}" target="_blank" rel="noopener" class="transition hover:text-white">PPID</a>
            </nav>
        </div>
    </div>

    {{-- ===== Navigasi utama ===== --}}
    <header class="sticky top-0 z-40 border-b border-line/70 bg-white/85 backdrop-blur-xl">
        <div class="h-[3px] bg-gradient-to-r from-kobalt-600 via-ungu to-koral-500"></div>
        <div class="container-x flex h-16 items-center gap-4 lg:h-[72px]">
            <a href="{{ route('home') }}" wire:navigate class="flex shrink-0 items-center gap-2.5">
                <img src="{{ media_url(setting('logo', 'images/logo-pangkep.png')) }}" alt="Lambang Kabupaten Pangkajene dan Kepulauan" class="size-9 object-contain lg:size-10">
                <span class="leading-none">
                    <span class="block font-display text-[18px] font-bold tracking-tight lg:text-[19px]">satudata<span class="text-kobalt-600">.</span><span class="text-koral-500">pangkep</span></span>
                    <span class="label-mono mt-1 block !text-[9px] !tracking-[0.16em] lg:hidden xl:block">Kab. Pangkajene & Kepulauan</span>
                </span>
            </a>

            <nav class="ml-auto hidden items-center lg:flex xl:gap-0.5" aria-label="Navigasi utama">
                @foreach ($menu as [$label, $route, $pattern])
                    <a href="{{ route($route) }}" wire:navigate @class([
                        'relative rounded-lg px-2.5 py-2 text-[14px] xl:px-3 font-semibold whitespace-nowrap transition',
                        'text-kobalt-700 after:absolute after:inset-x-3 after:-bottom-[15px] after:h-[3px] after:rounded-full after:bg-kobalt-600' => $is($pattern),
                        'text-ink-soft hover:bg-kobalt-50 hover:text-kobalt-700' => ! $is($pattern),
                    ])>{{ $label }}</a>
                @endforeach
                @foreach ($dropdowns as $group => $items)
                    @php $groupActive = collect($items)->contains(fn ($it) => $is($it[2])); @endphp
                    <div class="relative" x-data="{ open: false }" x-on:mouseenter="open = true" x-on:mouseleave="open = false" x-on:keydown.escape="open = false">
                        <button type="button" x-on:click="open = !open" :aria-expanded="open" @class([
                            'relative inline-flex items-center gap-1 rounded-lg px-2.5 py-2 text-[14px] xl:px-3 font-semibold whitespace-nowrap transition',
                            'text-kobalt-700 after:absolute after:inset-x-3 after:-bottom-[15px] after:h-[3px] after:rounded-full after:bg-kobalt-600' => $groupActive,
                            'text-ink-soft hover:bg-kobalt-50 hover:text-kobalt-700' => ! $groupActive,
                        ])>
                            {{ $group }} <x-heroicon-m-chevron-down class="size-4 transition" ::class="open && 'rotate-180'" />
                        </button>
                        <div x-show="open" x-cloak x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 translate-y-1" x-transition:leave="transition duration-150" x-transition:leave-end="opacity-0"
                            class="absolute top-full right-0 w-[340px] pt-3">
                            <div class="rounded-2xl border border-line bg-white p-2 shadow-[0_30px_60px_-24px_rgb(18_26_82/.35)]">
                                @foreach ($items as [$label, $route, $pattern, $icon, $color, $hint])
                                    <a href="{{ route($route) }}" wire:navigate x-on:click="open = false" @class(['group flex items-start gap-3 rounded-xl p-2.5 transition hover:bg-mist', 'bg-mist' => $is($pattern)])>
                                        <span class="grid size-9 shrink-0 place-items-center rounded-xl transition group-hover:scale-105" style="background: {{ $color }}1a; color: {{ $color }}"><x-dynamic-component :component="$icon" class="size-5" /></span>
                                        <span class="min-w-0">
                                            <span class="block text-[14px] font-semibold text-ink">{{ $label }}</span>
                                            <span class="block text-xs text-muted">{{ $hint }}</span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </nav>

            <div class="ml-auto flex items-center gap-1.5 lg:ml-2">
                <button type="button" x-on:click="$dispatch('open-search')" class="group flex items-center gap-2 rounded-xl border border-line bg-mist/70 p-2.5 text-sm text-muted transition hover:border-kobalt-300 hover:text-kobalt-700 xl:py-2 xl:pr-2 xl:pl-3" aria-label="Cari data">
                    <x-heroicon-o-magnifying-glass class="size-5 xl:size-4" />
                    <span class="hidden xl:inline">Cari</span>
                    <kbd class="hidden rounded-md border border-line bg-white px-1.5 font-mono text-[10px] whitespace-nowrap xl:inline">Ctrl K</kbd>
                </button>
                <a href="/admin" class="btn btn-primary hidden !py-2.5 sm:inline-flex lg:!px-3 xl:!px-4" aria-label="Masuk"><x-heroicon-o-arrow-right-end-on-rectangle class="size-4" /><span class="lg:hidden xl:inline">Masuk</span></a>
                <button type="button" x-on:click="drawer = true" class="-mr-1 grid size-11 place-items-center rounded-xl text-ink hover:bg-mist lg:hidden" aria-label="Buka menu"><x-heroicon-o-bars-3 class="size-6" /></button>
            </div>
        </div>
    </header>

    {{-- ===== Laci menu (tablet & ponsel) ===== --}}
    <div x-show="drawer" x-cloak class="fixed inset-0 z-[60] lg:hidden" role="dialog" aria-modal="true" aria-label="Menu">
        <div x-show="drawer" x-transition.opacity class="absolute inset-0 bg-kobalt-950/60 backdrop-blur-sm" x-on:click="drawer = false"></div>
        <div x-show="drawer" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-x-full" x-transition:leave="transition duration-200" x-transition:leave-end="translate-x-full"
            class="absolute inset-y-0 right-0 flex w-[86%] max-w-[360px] flex-col bg-white shadow-2xl">
            <div class="h-[3px] shrink-0 bg-gradient-to-r from-kobalt-600 via-ungu to-koral-500"></div>
            <div class="flex items-center justify-between py-1 pr-3">
                @include('partials.brand')
                <button x-on:click="drawer = false" class="grid size-10 place-items-center rounded-xl text-muted hover:bg-mist" aria-label="Tutup menu"><x-heroicon-o-x-mark class="size-5" /></button>
            </div>
            <div class="flex-1 overflow-y-auto px-4 pb-6" x-on:click="if ($event.target.closest('a')) drawer = false">
                @include('partials.nav-items')
            </div>
            <div class="grid grid-cols-2 gap-2 border-t border-line p-4">
                <a href="{{ route('permintaan') }}" wire:navigate x-on:click="drawer = false" class="btn btn-ghost">Minta data</a>
                <a href="/admin" class="btn btn-primary"><x-heroicon-o-arrow-right-end-on-rectangle class="size-4" /> Masuk</a>
            </div>
        </div>
    </div>

    @if ($crumbs)
        <nav class="border-b border-line bg-white" aria-label="Remah roti">
            <div class="container-x scrollbar-none flex h-11 items-center gap-1.5 overflow-x-auto text-[13px] whitespace-nowrap text-muted">
                <a href="{{ route('home') }}" wire:navigate class="inline-flex items-center gap-1 hover:text-kobalt-700"><x-heroicon-m-home class="size-3.5" /> Beranda</a>
                @foreach ($crumbs as $label => $url)
                    <x-heroicon-m-chevron-right class="size-3.5 shrink-0 text-line-strong" />
                    @if ($url)<a href="{{ $url }}" wire:navigate class="hover:text-kobalt-700">{{ $label }}</a>@else<span class="truncate font-semibold text-ink">{{ $label }}</span>@endif
                @endforeach
            </div>
        </nav>
    @endif

    <main id="konten">
        {{ $slot }}
    </main>

    @include('partials.footer')

    <livewire:global-search />
    @livewireScripts
</body>
</html>
