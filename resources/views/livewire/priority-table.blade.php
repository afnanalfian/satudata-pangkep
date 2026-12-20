<div>
    <div class="flex flex-col gap-3 border-b border-line p-4 sm:flex-row sm:items-center sm:px-6">
        <div class="relative flex-1">
            <x-heroicon-o-magnifying-glass class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted" />
            <input type="search" wire:model.live.debounce.300ms="q" placeholder="Cari judul, kategori sektoral, atau penghasil data…" class="field !pl-9">
        </div>
        <div class="inline-flex shrink-0 rounded-xl border border-line bg-mist p-1 text-xs font-semibold">
            @foreach (['' => 'Semua', 'tersedia' => 'Tersedia', 'belum' => 'Belum tersedia'] as $k => $l)
                <button type="button" wire:click="$set('status', '{{ $k }}')" @class(['rounded-lg px-3 py-1.5 transition', 'bg-white text-ink shadow-sm' => $status === $k, 'text-muted hover:text-ink' => $status !== $k])>{{ $l }}</button>
            @endforeach
        </div>
    </div>
    <div class="overflow-x-auto" wire:loading.class="opacity-50">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-mist/60 text-xs text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Judul</th>
                    <th class="px-3 py-3 font-semibold">Tanggal</th>
                    <th class="px-3 py-3 font-semibold">Sifat & frekuensi</th>
                    <th class="px-3 py-3 font-semibold">Kategori sektoral</th>
                    <th class="px-3 py-3 pr-6 font-semibold">Penghasil data</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($rows as $d)
                    <tr class="group align-top transition hover:bg-kobalt-50/40" wire:key="p{{ $d->id }}">
                        <td class="max-w-[320px] px-6 py-3.5">
                            <a href="{{ route('dataset.show', $d->slug) }}" wire:navigate class="font-semibold text-ink group-hover:text-kobalt-700">{{ $d->title }}</a>
                            <div class="mt-1 flex items-center gap-2">
                                <span class="font-mono text-[11px] text-muted">{{ $d->code }}</span>
                                @if ($d->is_available)
                                    <span class="tag bg-hijau/10 !py-0 text-[#0b7a5e]">Tersedia</span>
                                @else
                                    <span class="tag bg-line !py-0 text-muted">Belum tersedia</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-3 py-3.5 text-xs whitespace-nowrap">
                            <div class="text-muted">Input</div><div class="font-medium">{{ tgl($d->input_at, 'D MMM Y') }}</div>
                            <div class="mt-1 text-muted">Diperbarui</div><div class="font-medium">{{ tgl($d->updated_at, 'D MMM Y') }}</div>
                        </td>
                        <td class="px-3 py-3.5 text-xs">
                            <div class="font-medium">{{ $d->nature_label }}</div>
                            <div class="text-muted">{{ $d->frequency_label }}</div>
                        </td>
                        <td class="px-3 py-3.5 text-xs">
                            <span class="inline-flex items-center gap-1.5"><span class="size-2 shrink-0 rounded-[3px]" style="background: {{ $d->sector->color }}"></span>{{ $d->sector->name }}</span>
                        </td>
                        <td class="px-3 py-3.5 pr-6 text-xs text-ink-soft">{{ $d->organization->name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-muted">Tidak ada data yang cocok dengan "<b>{{ $q }}</b>".</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($limit)
        <div class="border-t border-line p-4 text-center">
            <a href="{{ route('prioritas') }}" wire:navigate class="btn btn-ghost">Lihat seluruh data prioritas <x-heroicon-m-arrow-right class="size-4" /></a>
        </div>
    @elseif ($rows->hasPages())
        <div class="border-t border-line p-4">{{ $rows->links() }}</div>
    @endif
</div>
