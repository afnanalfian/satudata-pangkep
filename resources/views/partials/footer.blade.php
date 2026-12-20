<footer class="relative mt-16 overflow-hidden bg-kobalt-950 text-white">
    <div class="h-[3px] bg-gradient-to-r from-kobalt-500 via-ungu to-koral-500"></div>
    <div class="dots-light pointer-events-none absolute inset-0 opacity-50"></div>
    <div class="pointer-events-none absolute -top-32 right-0 size-96 rounded-full bg-kobalt-600/30 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-40 left-10 size-80 rounded-full bg-koral-500/15 blur-3xl"></div>
    <div class="container-x relative grid gap-10 py-12 md:grid-cols-12">
        <div class="md:col-span-5">
            <a href="{{ route('home') }}" wire:navigate class="mb-5 flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-xl bg-white"><img src="{{ media_url(setting('logo', 'images/logo-pangkep.png')) }}" alt="" class="size-8 object-contain"></span>
                <span class="leading-none">
                    <span class="block font-display text-[20px] font-bold tracking-tight">satudata<span class="text-kobalt-300">.</span><span class="text-koral-400">pangkep</span></span>
                    <span class="mt-1 block font-mono text-[9.5px] tracking-[0.18em] text-white/50 uppercase">Kab. Pangkajene & Kepulauan</span>
                </span>
            </a>
            <p class="max-w-sm text-sm leading-relaxed text-white/60">{{ setting('site_full') }}. Dikelola oleh {{ setting('agency') }} selaku walidata daerah, bersama BPS Kabupaten Pangkajene dan Kepulauan sebagai pembina data.</p>
            <div class="mt-5 flex flex-wrap gap-2">
                <span class="tag bg-white/10 text-white/80 ring-1 ring-white/10"><x-heroicon-m-check-badge class="size-3.5 text-kobalt-300" /> Perpres 39/2019</span>
                <span class="tag bg-white/10 text-white/80 ring-1 ring-white/10"><x-heroicon-m-lock-open class="size-3.5 text-hijau" /> Lisensi CC BY 4.0</span>
                <span class="tag bg-white/10 text-white/80 ring-1 ring-white/10"><x-heroicon-m-code-bracket class="size-3.5 text-koral-300" /> API terbuka</span>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-8 md:col-span-4">
            <div>
                <div class="label-mono mb-3 !text-white/45">Data</div>
                <ul class="space-y-2 text-sm text-white/75">
                    <li><a class="hover:text-white" href="{{ route('dataset') }}" wire:navigate>Dataset</a></li>
                    <li><a class="hover:text-white" href="{{ route('metadata') }}" wire:navigate>Metadata</a></li>
                    <li><a class="hover:text-white" href="{{ route('infografik') }}" wire:navigate>Infografik</a></li>
                    <li><a class="hover:text-white" href="{{ route('diseminasi') }}" wire:navigate>Diseminasi</a></li>
                    <li><a class="hover:text-white" href="{{ route('developer') }}" wire:navigate>API Developer</a></li>
                </ul>
            </div>
            <div>
                <div class="label-mono mb-3 !text-white/45">Tautan</div>
                <ul class="space-y-2 text-sm text-white/75">
                    <li><a class="hover:text-white" href="{{ setting('portal_url') }}" target="_blank" rel="noopener">Portal Pangkep</a></li>
                    <li><a class="hover:text-white" href="{{ setting('sdi_url') }}" target="_blank" rel="noopener">Satu Data Indonesia</a></li>
                    <li><a class="hover:text-white" href="{{ setting('bps_url') }}" target="_blank" rel="noopener">BPS Kab. Pangkep</a></li>
                    <li><a class="hover:text-white" href="{{ setting('ppid_url') }}" target="_blank" rel="noopener">PPID</a></li>
                    <li><a class="hover:text-white" href="{{ route('tentang', 'kebijakan-data') }}" wire:navigate>Kebijakan data</a></li>
                </ul>
            </div>
        </div>
        <div class="md:col-span-3">
            <div class="label-mono mb-3 !text-white/45">Kontak walidata</div>
            <ul class="space-y-2.5 text-sm text-white/75">
                <li class="flex gap-2"><x-heroicon-o-map-pin class="mt-0.5 size-4 shrink-0 text-white/60" />{{ setting('address') }}</li>
                <li class="flex gap-2"><x-heroicon-o-envelope class="mt-0.5 size-4 shrink-0 text-white/60" /><a href="mailto:{{ setting('email') }}" class="hover:text-white">{{ setting('email') }}</a></li>
                <li class="flex gap-2"><x-heroicon-o-clock class="mt-0.5 size-4 shrink-0 text-white/60" />{{ setting('office_hours') }}</li>
            </ul>
        </div>
    </div>
    <div class="relative border-t border-white/10">
        <div class="container-x flex flex-col gap-2 py-5 text-xs text-white/60 sm:flex-row sm:items-center sm:justify-between">
            <span>© {{ date('Y') }} Pemerintah Kabupaten Pangkajene dan Kepulauan · {{ setting('agency_short') }}</span>
            <span class="font-mono">“Kualleangi tallanga na towalia”</span>
        </div>
    </div>
</footer>
