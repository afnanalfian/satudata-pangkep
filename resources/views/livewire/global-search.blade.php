<div x-data="{ open: false }"
    x-on:open-search.window="open = true; $nextTick(() => $refs.input.focus())"
    x-on:keydown.window.prevent.ctrl.k="open = true; $nextTick(() => $refs.input.focus())"
    x-on:keydown.window.prevent.meta.k="open = true; $nextTick(() => $refs.input.focus())"
    x-on:keydown.escape.window="open = false">
    <div x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-start justify-center p-3 pt-[8vh] sm:p-4 sm:pt-[12vh]" role="dialog" aria-modal="true" aria-label="Pencarian">
        <div x-show="open" x-transition.opacity class="absolute inset-0 bg-ink/50 backdrop-blur-sm" x-on:click="open = false"></div>
        <div x-show="open" x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 scale-[.97] -translate-y-2" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="relative w-full max-w-2xl overflow-hidden rounded-2xl border border-line bg-white shadow-2xl">
            <form action="{{ route('dataset') }}" method="get" class="flex items-center gap-3 border-b border-line px-4">
                <x-heroicon-o-magnifying-glass class="size-5 text-muted" />
                <input x-ref="input" name="q" type="search" wire:model.live.debounce.250ms="q" placeholder="Cari dataset, indikator, produsen data…" autocomplete="off"
                    class="h-14 flex-1 bg-transparent text-base outline-none placeholder:text-muted/70">
                <x-heroicon-o-arrow-path wire:loading class="size-4 animate-spin text-muted" />
                <button type="button" x-on:click="open = false" class="rounded-md border border-line px-1.5 py-0.5 font-mono text-[10px] text-muted">ESC</button>
            </form>
            <div class="scrollbar-thin max-h-[60vh] overflow-y-auto p-2">
                @if (mb_strlen(trim($q)) < 2)
                    <div class="p-3">
                        <div class="label-mono mb-3">Akses cepat</div>
                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                            @foreach ([['Data prioritas', 'prioritas', 'heroicon-o-flag'], ['Metadata', 'metadata', 'heroicon-o-document-magnifying-glass'], ['Infografik', 'infografik', 'heroicon-o-chart-pie'], ['Integrasi data', 'integrasi', 'heroicon-o-arrows-right-left'], ['Produsen data', 'produsen', 'heroicon-o-building-office-2'], ['API developer', 'developer', 'heroicon-o-code-bracket']] as [$l, $r, $ic])
                                <a href="{{ route($r) }}" wire:navigate x-on:click="open = false" class="flex items-center gap-2 rounded-xl border border-line p-3 text-sm font-medium text-ink-soft transition hover:border-kobalt-300 hover:bg-kobalt-50">
                                    <x-dynamic-component :component="$ic" class="size-[18px] text-kobalt-600" /> {{ $l }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @elseif (empty($results))
                    <div class="p-10 text-center text-sm text-muted">Tidak ada hasil untuk “<b class="text-ink">{{ $q }}</b>”.<br><a href="{{ route('permintaan', ['data' => $q]) }}" class="mt-2 inline-block font-semibold text-kobalt-700">Ajukan permintaan data ini →</a></div>
                @else
                    @foreach ($results as $group => $items)
                        <div class="label-mono px-3 pt-3 pb-1">{{ $group }}</div>
                        @foreach ($items as $r)
                            <a href="{{ $r['url'] }}" wire:navigate x-on:click="open = false" class="flex items-center gap-3 rounded-xl p-2.5 transition hover:bg-mist">
                                @if (! empty($r['code']))
                                    <span class="grid size-9 shrink-0 place-items-center rounded-lg font-mono text-[10px] font-bold" style="background: {{ $r['color'] }}14; color: {{ $r['color'] }}">{{ $r['code'] }}</span>
                                @else
                                    <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-mist text-kobalt-600"><x-dynamic-component :component="$r['icon']" class="size-[18px]" /></span>
                                @endif
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-semibold">{{ $r['title'] }}</span>
                                    <span class="block truncate text-xs text-muted">{{ $r['sub'] }}</span>
                                </span>
                            </a>
                        @endforeach
                    @endforeach
                    <a href="{{ route('dataset', ['q' => $q]) }}" wire:navigate x-on:click="open = false" class="mt-1 block rounded-xl bg-mist p-3 text-center text-sm font-semibold text-kobalt-700">Lihat semua dataset untuk “{{ $q }}” →</a>
                @endif
            </div>
        </div>
    </div>
</div>
