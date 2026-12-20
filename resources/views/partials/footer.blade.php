<footer class="mt-16 border-t border-line bg-white">
    <div class="container-x grid gap-10 py-12 md:grid-cols-12">
        <div class="md:col-span-5">
            <div class="-ml-5 -mt-5">@include('partials.brand')</div>
            <p class="max-w-sm text-sm leading-relaxed text-muted">{{ setting('site_full') }}. Dikelola oleh {{ setting('agency') }} selaku walidata daerah, bersama BPS Kabupaten Pangkajene dan Kepulauan sebagai pembina data.</p>
            <div class="mt-5 flex flex-wrap gap-2">
                <span class="tag bg-mist text-ink-soft"><x-heroicon-m-check-badge class="size-3.5 text-kobalt-600" /> Perpres 39/2019</span>
                <span class="tag bg-mist text-ink-soft"><x-heroicon-m-lock-open class="size-3.5 text-hijau" /> Lisensi CC BY 4.0</span>
                <span class="tag bg-mist text-ink-soft"><x-heroicon-m-code-bracket class="size-3.5 text-koral-500" /> API terbuka</span>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-8 md:col-span-4">
            <div>
                <div class="label-mono mb-3">Data</div>
                <ul class="space-y-2 text-sm text-ink-soft">
                    <li><a class="hover:text-kobalt-700" href="{{ route('dataset') }}" wire:navigate>Dataset</a></li>
                    <li><a class="hover:text-kobalt-700" href="{{ route('metadata') }}" wire:navigate>Metadata</a></li>
                    <li><a class="hover:text-kobalt-700" href="{{ route('infografik') }}" wire:navigate>Infografik</a></li>
                    <li><a class="hover:text-kobalt-700" href="{{ route('diseminasi') }}" wire:navigate>Diseminasi</a></li>
                    <li><a class="hover:text-kobalt-700" href="{{ route('developer') }}" wire:navigate>API Developer</a></li>
                </ul>
            </div>
            <div>
                <div class="label-mono mb-3">Tautan</div>
                <ul class="space-y-2 text-sm text-ink-soft">
                    <li><a class="hover:text-kobalt-700" href="{{ setting('portal_url') }}" target="_blank" rel="noopener">Portal Pangkep</a></li>
                    <li><a class="hover:text-kobalt-700" href="{{ setting('sdi_url') }}" target="_blank" rel="noopener">Satu Data Indonesia</a></li>
                    <li><a class="hover:text-kobalt-700" href="{{ setting('bps_url') }}" target="_blank" rel="noopener">BPS Kab. Pangkep</a></li>
                    <li><a class="hover:text-kobalt-700" href="{{ setting('ppid_url') }}" target="_blank" rel="noopener">PPID</a></li>
                    <li><a class="hover:text-kobalt-700" href="{{ route('tentang', 'kebijakan-data') }}" wire:navigate>Kebijakan data</a></li>
                </ul>
            </div>
        </div>
        <div class="md:col-span-3">
            <div class="label-mono mb-3">Kontak walidata</div>
            <ul class="space-y-2.5 text-sm text-ink-soft">
                <li class="flex gap-2"><x-heroicon-o-map-pin class="mt-0.5 size-4 shrink-0 text-muted" />{{ setting('address') }}</li>
                <li class="flex gap-2"><x-heroicon-o-envelope class="mt-0.5 size-4 shrink-0 text-muted" /><a href="mailto:{{ setting('email') }}" class="hover:text-kobalt-700">{{ setting('email') }}</a></li>
                <li class="flex gap-2"><x-heroicon-o-clock class="mt-0.5 size-4 shrink-0 text-muted" />{{ setting('office_hours') }}</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-line">
        <div class="container-x flex flex-col gap-2 py-5 text-xs text-muted sm:flex-row sm:items-center sm:justify-between">
            <span>© {{ date('Y') }} Pemerintah Kabupaten Pangkajene dan Kepulauan · {{ setting('agency_short') }}</span>
            <span class="font-mono">“Kualleangi tallanga na towalia”</span>
        </div>
    </div>
</footer>
