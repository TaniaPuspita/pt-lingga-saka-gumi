{{-- Props: daftar foto galeri, masing-masing berisi image, alt, dan caption. --}}
@props(['items'])

<div
    x-data="galleryCarousel(@js($items))"
    {{ $attributes->merge(['class' => 'mt-8 sm:mt-10']) }}
>
    <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-5 sm:grid-cols-[minmax(0,0.7fr)_minmax(0,1.8fr)_minmax(0,0.7fr)] sm:gap-6">
        <template x-for="offset in [-1, 0, 1]" :key="offset">
            <button
                type="button"
                @click="move(offset)"
                :class="offset === 0
                    ? 'block sm:col-start-2'
                    : offset < 0
                        ? 'hidden sm:col-start-1 sm:block'
                        : 'hidden sm:col-start-3 sm:block'"
                class="group w-full text-center"
                :aria-label="'Tampilkan ' + itemAt(offset).caption"
            >
                <img
                    :src="itemAt(offset).image"
                    :alt="itemAt(offset).alt"
                    :class="offset === 0
                        ? 'aspect-[16/9] opacity-100 blur-0'
                        : 'aspect-[4/3] opacity-45 blur-[2px] group-hover:opacity-75 group-hover:blur-0'"
                    class="w-full rounded-2xl object-cover shadow-xl shadow-black/30 transition duration-300"
                    loading="lazy"
                >

                <span
                    x-text="itemAt(offset).caption"
                    :class="offset === 0
                        ? 'mt-3 block text-base font-semibold text-white sm:text-lg'
                        : 'mt-2 hidden text-sm font-medium text-white/70 sm:block'"
                ></span>
            </button>
        </template>
    </div>

    <div class="mt-6 flex items-center justify-center gap-4">
        <button
            type="button"
            @click="move(-1)"
            aria-label="Foto sebelumnya"
            class="inline-flex size-10 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white shadow-sm transition hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/70"
        >
            <span aria-hidden="true">←</span>
        </button>

        <span class="min-w-16 text-center text-sm font-medium text-white/80">
            <span x-text="activeIndex + 1"></span>
            <span aria-hidden="true"> / </span>
            <span x-text="items.length"></span>
        </span>

        <button
            type="button"
            @click="move(1)"
            aria-label="Foto berikutnya"
            class="inline-flex size-10 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white shadow-sm transition hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/70"
        >
            <span aria-hidden="true">→</span>
        </button>
    </div>
</div>