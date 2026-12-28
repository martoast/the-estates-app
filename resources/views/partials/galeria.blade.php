{{-- ============================== GALERÍA (dual-row marquee + slideshow lightbox) ============================== --}}
@php
    // Row 1 — interiores. Row 2 — exteriores.
    $rowInteriores = [
        ['img' => 'villa-sala-comedor-vista-mar.webp', 'alt' => 'Sala y comedor con vista al mar'],
        ['img' => 'villa-cocina.webp', 'alt' => 'Cocina con isla y gabinetes de madera'],
        ['img' => 'villa-recamara-principal.webp', 'alt' => 'Recámara principal con salida al jardín'],
        ['img' => 'villa-comedor.webp', 'alt' => 'Comedor y sala con chimenea'],
        ['img' => 'villa-sala-tv.webp', 'alt' => 'Sala de TV con comedor y barra'],
        ['img' => 'villa-recamara-terraza.webp', 'alt' => 'Recámara con salida a la terraza'],
        ['img' => 'villa-sala-cocina.webp', 'alt' => 'Sala de doble altura hacia la cocina'],
    ];
    $rowExteriores = [
        ['img' => 'villa-aerea-pacifico.webp', 'alt' => 'Vista aérea de la villa con el Pacífico al fondo'],
        ['img' => 'villa-terraza-atardecer.webp', 'alt' => 'Terraza de la villa al atardecer'],
        ['img' => 'villa-alberca-jardin.webp', 'alt' => 'Jardín, terraza y alberca'],
        ['img' => 'villa-aerea-jardin.webp', 'alt' => 'Villa con alberca, jardín y fogatero'],
        ['img' => 'villa-terraza-dia.webp', 'alt' => 'Terraza exterior con sala de estar'],
        ['img' => 'villa-aerea-alberca.webp', 'alt' => 'Vista aérea de la villa y su alberca'],
        ['img' => 'villa-portada.webp', 'alt' => 'Villa con pérgola y alberca al atardecer'],
    ];

    // Flat, ordered list shared by the lightbox slideshow. Each gallery
    // button opens at its index in this list (both marquee copies map to it).
    $interioresCount = count($rowInteriores);
    $lightbox = array_map(
        fn ($i) => ['src' => asset('images/' . $i['img']), 'alt' => $i['alt']],
        array_merge($rowInteriores, $rowExteriores),
    );
@endphp

<section
    id="galeria"
    class="overflow-hidden bg-ocean-950 py-24 lg:py-32"
    x-data="{
        items: @js($lightbox),
        i: 0,
        open: false,
        openAt(idx) { this.i = idx; this.open = true; },
        next() { this.i = (this.i + 1) % this.items.length; },
        prev() { this.i = (this.i - 1 + this.items.length) % this.items.length; },
    }"
>
    {{-- Header (constrained) --}}
    <div class="mx-auto mb-14 max-w-7xl px-6 lg:px-10">
        <div class="reveal-group max-w-2xl">
            <p class="eyebrow text-terra-300"><x-t><x-slot:es>Galería</x-slot:es><x-slot:en>Gallery</x-slot:en></x-t></p>
            <h2 class="display mt-6 text-4xl font-light text-sand-50 sm:text-5xl">
                <x-t>
                    <x-slot:es>Espacios que <em>se sienten</em></x-slot:es>
                    <x-slot:en>Spaces you <em>can feel</em></x-slot:en>
                </x-t>
            </h2>
            <p class="mt-6 text-lg leading-relaxed text-sand-100/70">
                <x-t>
                    <x-slot:es>Piedra, madera y luz natural. Interiores amplios de doble altura que se abren al jardín, y exteriores de terraza, alberca y horizonte. Cada villa de The Estates está pensada para vivir entre el paisaje mediterráneo y el mar.</x-slot:es>
                    <x-slot:en>Stone, wood, and natural light. Generous double-height interiors that open onto the garden, and outdoor spaces of terrace, pool, and horizon. Every villa at The Estates is designed for life between the Mediterranean landscape and the sea.</x-slot:en>
                </x-t>
            </p>
        </div>
    </div>

    {{-- The two scrolling rows --}}
    <div class="marquee-stage space-y-5">
        {{-- Row 1 → scrolls right-to-left --}}
        <div class="marquee">
            <div class="marquee-track marquee-track--rtl">
                @foreach (range(1, 2) as $copy)
                    <div class="flex" @if ($copy === 2) aria-hidden="true" @endif>
                        @foreach ($rowInteriores as $idx => $item)
                            <button
                                type="button"
                                @click="openAt({{ $idx }})"
                                class="group mr-5 block shrink-0 overflow-hidden rounded-2xl"
                                tabindex="{{ $copy === 2 ? '-1' : '0' }}"
                            >
                                <img
                                    src="{{ asset('images/' . $item['img']) }}"
                                    alt="{{ $copy === 1 ? $item['alt'] : '' }}"
                                    loading="lazy"
                                    class="h-64 w-auto max-w-none object-cover transition-transform duration-700 group-hover:scale-105 lg:h-80"
                                >
                            </button>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Row 2 → scrolls left-to-right (opposite) --}}
        <div class="marquee">
            <div class="marquee-track marquee-track--ltr">
                @foreach (range(1, 2) as $copy)
                    <div class="flex" @if ($copy === 2) aria-hidden="true" @endif>
                        @foreach ($rowExteriores as $idx => $item)
                            <button
                                type="button"
                                @click="openAt({{ $interioresCount + $idx }})"
                                class="group mr-5 block shrink-0 overflow-hidden rounded-2xl"
                                tabindex="{{ $copy === 2 ? '-1' : '0' }}"
                            >
                                <img
                                    src="{{ asset('images/' . $item['img']) }}"
                                    alt="{{ $copy === 1 ? $item['alt'] : '' }}"
                                    loading="lazy"
                                    class="h-64 w-auto max-w-none object-cover transition-transform duration-700 group-hover:scale-105 lg:h-80"
                                >
                            </button>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Lightbox slideshow --}}
    <div
        x-cloak
        x-show="open"
        x-transition.opacity.duration.300ms
        @keydown.escape.window="open = false"
        @keydown.arrow-right.window="open && next()"
        @keydown.arrow-left.window="open && prev()"
        @click="open = false"
        class="fixed inset-0 z-[60] flex items-center justify-center bg-ocean-950/95 p-6 backdrop-blur-sm"
    >
        {{-- Close --}}
        <button type="button" @click="open = false"
            class="absolute right-5 top-5 z-10 flex h-12 w-12 items-center justify-center rounded-full border border-sand-50/20 text-2xl text-sand-50 transition-colors hover:bg-sand-50/10"
            aria-label="Cerrar">&times;</button>

        {{-- Prev --}}
        <button type="button" @click.stop="prev()"
            class="absolute left-4 top-1/2 z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-sand-50/20 text-sand-50 transition-colors hover:bg-sand-50/10 sm:left-8 sm:h-14 sm:w-14"
            aria-label="Anterior">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>

        {{-- Next --}}
        <button type="button" @click.stop="next()"
            class="absolute right-4 top-1/2 z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-sand-50/20 text-sand-50 transition-colors hover:bg-sand-50/10 sm:right-8 sm:h-14 sm:w-14"
            aria-label="Siguiente">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>

        {{-- Image + caption --}}
        <figure @click.stop class="flex max-h-[88vh] max-w-6xl flex-col items-center">
            <img :src="items[i].src" :alt="items[i].alt" class="max-h-[78vh] w-auto rounded-2xl object-contain shadow-2xl">
            <figcaption class="mt-4 flex items-center gap-3 text-sand-200/70">
                <span class="eyebrow text-[0.6rem]" x-text="items[i].alt"></span>
                <span class="text-[0.6rem] text-sand-200/40" x-text="(i + 1) + ' / ' + items.length"></span>
            </figcaption>
        </figure>
    </div>
</section>
