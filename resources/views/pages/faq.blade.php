<x-layouts.app title="Tanya Jawab" :crumbs="['Tentang' => route('tentang'), 'FAQ' => null]">
    <x-page-hero eyebrow="Bantuan" title="Tanya jawab" glyph="nodes" description="Pertanyaan yang sering diajukan seputar Satu Data Pangkep." />
    <div class="container-x max-w-4xl py-8">
        @foreach ($groups as $g => $items)
            <h2 class="label-mono mt-8 mb-3 first:mt-0">{{ $g }}</h2>
            <div class="space-y-2">
                @foreach ($items as $f)
                    <div x-data="{ open: false }" class="panel overflow-hidden">
                        <button type="button" x-on:click="open = !open" class="flex w-full items-center gap-4 px-5 py-4 text-left font-semibold" :aria-expanded="open">
                            <span class="flex-1">{{ $f->question }}</span>
                            <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-mist transition" :class="open && 'rotate-45 bg-kobalt-600 text-white'"><x-heroicon-m-plus class="size-4" /></span>
                        </button>
                        <div x-show="open" x-collapse><p class="px-5 pb-5 text-sm leading-relaxed text-ink-soft">{{ $f->answer }}</p></div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</x-layouts.app>
