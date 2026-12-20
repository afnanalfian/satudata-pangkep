@props(['title', 'eyebrow' => null, 'description' => null, 'glyph' => 'grid', 'accent' => '#2f4bff'])
<section class="relative overflow-hidden border-b border-line bg-white">
    <div class="grid-lines absolute inset-0 [mask-image:linear-gradient(90deg,transparent,black_40%,black)]"></div>
    <div class="container-x relative grid items-center gap-6 py-10 md:grid-cols-[1fr_auto] md:py-14">
        <div class="max-w-3xl">
            @if ($eyebrow)<div class="label-mono mb-3 flex items-center gap-2"><span class="h-px w-6" style="background: {{ $accent }}"></span>{{ $eyebrow }}</div>@endif
            <h1 class="font-display text-3xl leading-[1.05] font-bold text-balance sm:text-4xl lg:text-[44px]">{{ $title }}</h1>
            @if ($description)<p class="mt-4 max-w-2xl text-[15px] leading-relaxed text-muted">{{ $description }}</p>@endif
            {{ $slot }}
        </div>
        <div class="hidden md:block"><x-glyph :name="$glyph" :color="$accent" class="size-40" /></div>
    </div>
</section>
