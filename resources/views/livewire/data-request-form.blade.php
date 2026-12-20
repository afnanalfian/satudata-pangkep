<div class="container-x grid gap-6 py-8 xl:grid-cols-[1fr_380px]">
    <div class="panel p-5 sm:p-7">
        @if ($ticket)
            <div class="grid place-items-center py-10 text-center">
                <span class="grid size-16 place-items-center rounded-2xl bg-hijau text-white"><x-heroicon-o-check class="size-8" /></span>
                <h2 class="mt-5 font-display text-2xl font-bold">Permintaan terkirim</h2>
                <p class="mt-2 max-w-md text-sm text-muted">Simpan nomor tiket berikut untuk memantau status permintaan Anda. Walidata akan menindaklanjuti paling lambat 10 hari kerja.</p>
                <div class="mt-5 rounded-2xl border-2 border-dashed border-kobalt-300 bg-kobalt-50 px-6 py-3 font-mono text-2xl font-bold tracking-wider text-kobalt-800">{{ $ticket }}</div>
                <button type="button" wire:click="$set('ticket', null)" class="btn btn-ghost mt-6">Ajukan permintaan lain</button>
            </div>
        @else
            <h2 class="font-display text-2xl font-bold">Formulir permintaan data</h2>
            <p class="mt-1 text-sm text-muted">Isi dengan lengkap. Data pribadi Anda hanya dipakai untuk menindaklanjuti permintaan ini.</p>
            <form wire:submit="submit" class="mt-6 grid gap-4 sm:grid-cols-2">
                <input type="text" wire:model="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                @foreach ([['name', 'Nama lengkap', 'text', true], ['email', 'Email', 'email', true], ['phone', 'Nomor WhatsApp', 'tel', false], ['institution', 'Instansi / lembaga', 'text', false]] as [$f, $l, $t, $req])
                    <label class="block text-sm">
                        <span class="font-medium">{{ $l }} @if ($req)<span class="text-koral-600">*</span>@endif</span>
                        <input type="{{ $t }}" wire:model="{{ $f }}" class="field mt-1.5">
                        @error($f)<span class="mt-1 block text-xs text-koral-600">{{ $message }}</span>@enderror
                    </label>
                @endforeach
                <label class="block text-sm">
                    <span class="font-medium">Pekerjaan <span class="text-koral-600">*</span></span>
                    <select wire:model="profession" class="field mt-1.5"><option value="">Pilih…</option>@foreach (\App\Models\DataRequest::PROFESSIONS as $p)<option>{{ $p }}</option>@endforeach</select>
                    @error('profession')<span class="mt-1 block text-xs text-koral-600">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm">
                    <span class="font-medium">Perkiraan produsen data</span>
                    <select wire:model="organization_id" class="field mt-1.5"><option value="">Tidak tahu</option>@foreach ($orgs as $id => $n)<option value="{{ $id }}">{{ $n }}</option>@endforeach</select>
                </label>
                <label class="block text-sm sm:col-span-2">
                    <span class="font-medium">Data yang diminta <span class="text-koral-600">*</span></span>
                    <input type="text" wire:model="data_title" placeholder="mis. Jumlah nelayan per desa di Kecamatan Liukang Tupabbiring" class="field mt-1.5">
                    @error('data_title')<span class="mt-1 block text-xs text-koral-600">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm">
                    <span class="font-medium">Periode data</span>
                    <input type="text" wire:model="period" placeholder="mis. 2021–2025" class="field mt-1.5">
                </label>
                <div class="text-sm">
                    <span class="font-medium">Format yang diinginkan</span>
                    <div class="mt-1.5 grid grid-cols-4 gap-1 rounded-xl bg-mist p-1">
                        @foreach (['CSV', 'XLSX', 'JSON', 'PDF'] as $fm)
                            <label class="cursor-pointer"><input type="radio" wire:model="format" value="{{ $fm }}" class="peer sr-only"><span class="block rounded-lg py-1.5 text-center font-mono text-xs font-semibold text-muted transition peer-checked:bg-white peer-checked:text-ink peer-checked:shadow-sm">{{ $fm }}</span></label>
                        @endforeach
                    </div>
                </div>
                <label class="block text-sm sm:col-span-2">
                    <span class="font-medium">Tujuan penggunaan data <span class="text-koral-600">*</span></span>
                    <textarea wire:model="purpose" rows="4" class="field mt-1.5" placeholder="Jelaskan singkat untuk apa data ini digunakan."></textarea>
                    @error('purpose')<span class="mt-1 block text-xs text-koral-600">{{ $message }}</span>@enderror
                </label>
                <label class="flex items-start gap-2.5 text-sm sm:col-span-2">
                    <input type="checkbox" wire:model="agree" class="mt-0.5 size-4 rounded accent-kobalt-600">
                    <span class="text-ink-soft">Saya menyatakan data yang diperoleh akan digunakan sesuai tujuan di atas dan mencantumkan sumber data.</span>
                </label>
                @error('agree')<span class="-mt-2 text-xs text-koral-600 sm:col-span-2">{{ $message }}</span>@enderror
                <div class="sm:col-span-2">
                    <button class="btn btn-primary" wire:loading.attr="disabled"><span wire:loading.remove wire:target="submit">Kirim permintaan</span><span wire:loading wire:target="submit">Mengirim…</span><x-heroicon-m-paper-airplane class="size-4" /></button>
                </div>
            </form>
        @endif
    </div>

    <aside class="space-y-4">
        <div class="panel p-5">
            <div class="label-mono">Lacak permintaan</div>
            <input type="text" wire:model.live.debounce.400ms="track" placeholder="Nomor tiket, mis. SD-2612-ABCDE" class="field mt-3 font-mono uppercase">
            @if ($tracked)
                <div class="mt-4 rounded-xl bg-mist p-4 text-sm">
                    <div class="flex items-center justify-between"><span class="font-mono text-xs font-bold">{{ $tracked->ticket }}</span>
                        <span @class(['tag', 'bg-kobalt-100 text-kobalt-800' => $tracked->status === 'baru', 'bg-kuning/20 text-[#8a6100]' => $tracked->status === 'diproses', 'bg-hijau/15 text-[#0b7a5e]' => $tracked->status === 'selesai', 'bg-koral-100 text-koral-700' => $tracked->status === 'ditolak'])>{{ $tracked->status_label }}</span></div>
                    <div class="mt-2 font-semibold">{{ $tracked->data_title }}</div>
                    <div class="mt-1 text-xs text-muted">Diajukan {{ tgl($tracked->created_at, 'D MMM Y') }}</div>
                    <ol class="mt-4 space-y-2 text-xs">
                        @foreach (['baru' => 'Diterima walidata', 'diproses' => 'Diteruskan ke produsen data', 'selesai' => 'Data dikirim'] as $k => $l)
                            @php $done = array_search($tracked->status, ['baru', 'diproses', 'selesai']) >= array_search($k, ['baru', 'diproses', 'selesai']); @endphp
                            <li class="flex items-center gap-2"><span @class(['grid size-5 place-items-center rounded-full', 'bg-kobalt-600 text-white' => $done, 'border border-line-strong' => ! $done])>@if ($done)<x-heroicon-m-check class="size-3" />@endif</span>{{ $l }}</li>
                        @endforeach
                    </ol>
                    @if ($tracked->response)<p class="mt-4 border-t border-line pt-3 text-xs text-ink-soft">{{ $tracked->response }}</p>@endif
                </div>
            @elseif (strlen(trim($track)) >= 6)
                <p class="mt-3 text-xs text-muted">Tiket tidak ditemukan.</p>
            @endif
        </div>
        <div class="rounded-2xl bg-ink p-5 text-white">
            <div class="label-mono !text-white/50">Alur layanan</div>
            <ol class="mt-4 space-y-4 text-sm">
                @foreach (['Isi formulir & dapatkan tiket', 'Walidata memeriksa ketersediaan', 'Diteruskan ke produsen data', 'Data dikirim via email & diterbitkan'] as $n => $s)
                    <li class="flex gap-3"><span class="grid size-6 shrink-0 place-items-center rounded-lg bg-white/10 font-mono text-xs">{{ $n + 1 }}</span><span class="text-white/80">{{ $s }}</span></li>
                @endforeach
            </ol>
            <p class="mt-5 border-t border-white/10 pt-4 text-xs text-white/50">Waktu layanan maksimal 10 hari kerja, dapat diperpanjang 7 hari kerja.</p>
        </div>
    </aside>
</div>
