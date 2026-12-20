@props(['title', 'eyebrow' => null, 'description' => null, 'glyph' => 'grid', 'accent' => '#2f4bff'])
<section class="relative overflow-hidden border-b border-line bg-white">
    <div class="absolute inset-0" style="background: radial-gradient(60% 120% at 100% 0%, {{ $accent }}24 0%, transparent 60%), radial-gradient(40% 90% at 0% 100%, #f26b4b14 0%, transparent 70%), linear-gradient(180deg, #ffffff, #f7f8fd)"></div>
    <div class="grid-lines absolute inset-0 [mask-image:linear-gradient(90deg,transparent,black_45%,black)]"></div>
    <div class="absolute inset-x-0 bottom-0 h-[3px]" style="background: linear-gradient(90deg, {{ $accent }}, {{ $accent }}55 40%, transparent 80%)"></div>
    <div class="container-x relative grid items-center gap-6 py-10 md:grid-cols-[1fr_auto] md:py-14">
        <div class="max-w-3xl">
            @if ($eyebrow)<div class="mb-4 inline-flex items-center gap-2 rounded-full bg-white py-1 pr-3 pl-1.5 font-mono text-[11px] font-medium tracking-[0.12em] uppercase shadow-sm ring-1 ring-line" style="color: {{ $accent }}"><span class="size-4 rounded-full" style="background: {{ $accent }}22; box-shadow: inset 0 0 0 4px #fff, inset 0 0 0 8px {{ $accent }}"></span>{{ $eyebrow }}</div>@endif
            <h1 class="font-display text-3xl leading-[1.05] font-bold text-balance sm:text-4xl lg:text-[44px]">{{ $title }}</h1>
            @if ($description)<p class="mt-4 max-w-2xl text-[15px] leading-relaxed text-muted">{{ $description }}</p>@endif
            {{ $slot }}
        </div>
        <div class="relative hidden md:block">
            <div class="absolute inset-4 rounded-full blur-2xl" style="background: {{ $accent }}33"></div>
            <div class="relative grid size-44 place-items-center rounded-[2rem] bg-white/80 shadow-[0_24px_48px_-24px_rgb(18_26_82/.35)] ring-1 ring-line backdrop-blur"><x-glyph :name="$glyph" :color="$accent" class="size-32" /></div>
        </div>
    </div>
</section>
