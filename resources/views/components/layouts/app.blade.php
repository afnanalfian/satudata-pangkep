@props(['title' => null, 'description' => null, 'crumbs' => []])
@php
    $siteName = setting('site_name', 'Satu Data Pangkep');
    $fullTitle = $title ? $title.' · '.$siteName : $siteName.' · Portal Satu Data Kabupaten Pangkajene dan Kepulauan';
    $desc = \Illuminate\Support\Str::limit(strip_tags($description ?? setting('hero_subtitle', '')), 160);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#f3f5fa">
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

    {{-- ===== Navigasi samping (desktop) ===== --}}
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-[264px] flex-col border-r border-line bg-white lg:flex">
        @include('partials.brand')
        <div class="px-4">
            <button type="button" x-on:click="$dispatch('open-search')" class="group flex w-full items-center gap-2 rounded-xl border border-line bg-mist px-3 py-2.5 text-left text-sm text-muted transition hover:border-kobalt-300">
                <x-heroicon-o-magnifying-glass class="size-4" />
                <span class="flex-1">Cari data…</span>
                <kbd class="rounded-md border border-line bg-white px-1.5 font-mono text-[10px]">Ctrl K</kbd>
            </button>
        </div>
        <div class="scrollbar-thin mt-5 flex-1 overflow-y-auto px-4 pb-4">
            @include('partials.nav-items')
        </div>
        <div class="border-t border-line p-4">
            <a href="{{ route('permintaan') }}" wire:navigate class="relative block overflow-hidden rounded-2xl bg-ink p-4 text-white">
                <div class="dots-light absolute inset-0 opacity-60"></div>
                <div class="relative">
                    <div class="font-display text-[15px] leading-tight font-semibold">Data yang Anda cari belum ada?</div>
                    <div class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-koral-300">Ajukan permintaan <x-heroicon-m-arrow-right class="size-3.5" /></div>
                </div>
            </a>
        </div>
    </aside>

    {{-- ===== Laci navigasi (ponsel) ===== --}}
    <div x-show="drawer" x-cloak class="fixed inset-0 z-[60] lg:hidden" role="dialog" aria-modal="true">
        <div x-show="drawer" x-transition.opacity class="absolute inset-0 bg-ink/50 backdrop-blur-sm" x-on:click="drawer = false"></div>
        <div x-show="drawer" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="-translate-x-full" x-transition:leave="transition duration-200" x-transition:leave-end="-translate-x-full"
            class="absolute inset-y-0 left-0 flex w-[84%] max-w-[320px] flex-col bg-white shadow-2xl">
            <div class="flex items-center justify-between pr-3">
                @include('partials.brand')
                <button x-on:click="drawer = false" class="grid size-10 place-items-center rounded-xl text-muted hover:bg-mist" aria-label="Tutup menu"><x-heroicon-o-x-mark class="size-5" /></button>
            </div>
            <div class="flex-1 overflow-y-auto px-4 pb-24" x-on:click="if ($event.target.closest('a')) drawer = false">
                @include('partials.nav-items')
            </div>
        </div>
    </div>

    <div class="lg:pl-[264px]">
        {{-- ===== Bilah atas ===== --}}
        <header class="sticky top-0 z-30 border-b border-line/80 bg-mist/80 backdrop-blur-xl">
            <div class="container-x flex h-14 items-center gap-3 lg:h-16">
                <button x-on:click="drawer = true" class="-ml-1 grid size-10 place-items-center rounded-xl text-ink hover:bg-white lg:hidden" aria-label="Buka menu"><x-heroicon-o-bars-3-bottom-left class="size-6" /></button>
                <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2 lg:hidden">
                    <img src="{{ media_url(setting('logo', 'images/logo-pangkep.png')) }}" alt="" class="size-7 object-contain">
                    <span class="font-display text-[17px] font-bold tracking-tight">satudata<span class="text-kobalt-600">.</span></span>
                </a>
                <nav class="hidden min-w-0 items-center gap-1.5 text-sm text-muted lg:flex" aria-label="Remah roti">
                    <a href="{{ route('home') }}" wire:navigate class="hover:text-ink">Satu Data</a>
                    @foreach ($crumbs as $label => $url)
                        <x-heroicon-m-chevron-right class="size-3.5 shrink-0 text-line-strong" />
                        @if ($url)<a href="{{ $url }}" wire:navigate class="truncate hover:text-ink">{{ $label }}</a>@else<span class="truncate font-medium text-ink">{{ $label }}</span>@endif
                    @endforeach
                </nav>
                <div class="ml-auto flex items-center gap-2">
                    <div x-data="clock" class="hidden items-center gap-2 rounded-lg border border-line bg-white px-2.5 py-1.5 font-mono text-[11px] text-ink-soft md:flex">
                        <span class="size-1.5 rounded-full bg-hijau"></span><span x-text="date"></span><span class="text-line-strong">|</span><span x-text="time + ' WITA'"></span>
                    </div>
                    <button x-on:click="$dispatch('open-search')" class="grid size-10 place-items-center rounded-xl text-ink hover:bg-white lg:hidden" aria-label="Cari"><x-heroicon-o-magnifying-glass class="size-5" /></button>
                    <a href="{{ setting('portal_url', 'https://pangkepkab.go.id') }}" target="_blank" rel="noopener" class="hidden items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-sm font-medium text-ink-soft hover:bg-white sm:inline-flex">Portal Pangkep <x-heroicon-m-arrow-up-right class="size-3.5" /></a>
                    <a href="/admin" class="btn btn-ink hidden !py-2 sm:inline-flex"><x-heroicon-o-lock-closed class="size-4" /> Masuk</a>
                </div>
            </div>
        </header>

        <main id="konten" class="pb-24 lg:pb-0">
            {{ $slot }}
        </main>

        @include('partials.footer')
    </div>

    {{-- ===== Bilah tab bawah (ponsel) ===== --}}
    <nav class="fixed inset-x-3 bottom-3 z-50 lg:hidden" style="padding-bottom: env(safe-area-inset-bottom)" aria-label="Navigasi cepat">
        <div class="grid grid-cols-5 rounded-2xl border border-white/10 bg-ink/95 p-1.5 shadow-2xl shadow-ink/30 backdrop-blur">
            @foreach ([['Beranda', 'home', 'heroicon-o-home', 'home'], ['Dataset', 'dataset', 'heroicon-o-circle-stack', 'dataset*'], ['Grafik', 'infografik', 'heroicon-o-chart-pie', 'infografik*'], ['Metadata', 'metadata', 'heroicon-o-document-magnifying-glass', 'metadata*']] as [$l, $r, $ic, $p])
                <a href="{{ route($r) }}" wire:navigate @class(['flex flex-col items-center gap-0.5 rounded-xl py-1.5 text-[10px] font-semibold transition', 'bg-kobalt-600 text-white' => request()->routeIs($p), 'text-white/60' => ! request()->routeIs($p)])>
                    <x-dynamic-component :component="$ic" class="size-5" />{{ $l }}
                </a>
            @endforeach
            <button x-on:click="drawer = true" class="flex flex-col items-center gap-0.5 rounded-xl py-1.5 text-[10px] font-semibold text-white/60"><x-heroicon-o-squares-2x2 class="size-5" />Lainnya</button>
        </div>
    </nav>

    <livewire:global-search />
    @livewireScripts
</body>
</html>
