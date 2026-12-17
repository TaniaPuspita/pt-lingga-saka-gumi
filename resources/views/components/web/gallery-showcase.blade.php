{{-- Props: daftar foto galeri, judul kategori, dan deskripsi galeri. --}}
@props(['items', 'title', 'description'])

<div
    x-data="galleryCarousel(@js($items))"
    x-on:keydown.escape.window="closeViewer()"
    x-on:keydown.window.left="if (viewerOpen) move(-1)"
    x-on:keydown.window.right="if (viewerOpen) move(1)"
    x-effect="document.body.classList.toggle('overflow-hidden', viewerOpen)"
    {{ $attributes->merge(['class' => 'mx-auto max-w-6xl']) }}
>
    <div class="grid items-center gap-8 lg:grid-cols-[0.72fr_1.28fr] lg:gap-10">
        {{-- Informasi di samping galeri --}}
        <div class="max-w-md">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-white/85">
                <span
                    aria-hidden="true"
                    class="size-1.5 rounded-full bg-red-400"
                ></span>
                GALERI PT. LINGGA SAKA GUMI
            </span>

            <h2 class="mt-5 max-w-sm text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                {{ $title }}
            </h2>

            <span class="mt-4 block h-1 w-20 rounded-full bg-white/70 sm:w-28"></span>

            <p class="mt-4 max-w-md text-sm leading-7 text-white/75 sm:text-base">
                {{ $description }}
            </p>

            <p class="mt-5 text-xs font-medium text-white/60">
                Pilih foto untuk melihat detailnya.
            </p>
        </div>

        {{-- Kolase dan navigasi --}}
        <div class="min-w-0">
            <div class="relative mx-auto h-[300px] w-full max-w-2xl sm:h-[430px] lg:h-[520px]">
                <template x-for="offset in [-1, 0, 1]" :key="offset">
                    <button
                        type="button"
                        @click="offset === 0
                            ? openViewer()
                            : setIndex(activeIndex + offset)"
                        :aria-label="offset === 0
                            ? 'Perbesar foto ' + itemAt(0).caption
                            : 'Tampilkan foto ' + itemAt(offset).caption"
                        :class="offset === 0
                            ? 'left-[8%] top-[10%] z-30 w-[84%] sm:left-[20%] sm:top-[17%] sm:w-[68%] lg:top-[22.5%]'
                            : offset < 0
                                ? 'hidden left-0 top-0 z-10 w-[43%] opacity-65 hover:opacity-90 sm:block'
                                : 'hidden bottom-0 right-0 z-20 w-[43%] opacity-70 hover:opacity-95 sm:block'"
                        class="group absolute overflow-hidden rounded-xl border-2 border-white/80 bg-black shadow-xl transition duration-300 hover:scale-[1.02] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-white/70 sm:rounded-2xl"
                    >
                        <img
                            :src="itemAt(offset).image"
                            :alt="itemAt(offset).alt"
                            class="aspect-[16/10] w-full object-cover"
                            loading="lazy"
                        >

                        <span
                            x-text="itemAt(offset).caption"
                            class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 to-transparent px-3 pb-3 pt-8 text-left text-xs font-bold text-white sm:px-4 sm:pb-4 sm:text-sm"
                        ></span>

                        <span
                            x-show="offset === 0"
                            aria-hidden="true"
                            class="absolute right-3 top-3 rounded-full border border-white/60 bg-black/60 px-3 py-1.5 text-xs font-semibold text-white backdrop-blur-sm"
                        >
                            Perbesar
                        </span>
                    </button>
                </template>

                {{-- Panah kiri dan kanan foto utama --}}
                <button
                    type="button"
                    @click="move(-1)"
                    aria-label="Foto sebelumnya"
                    class="absolute left-0 top-[40%] z-40 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/50 bg-black/70 text-lg text-white shadow-lg transition hover:bg-black focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:left-1 sm:top-1/2 sm:size-12"
                >
                    <span aria-hidden="true">←</span>
                </button>

                <button
                    type="button"
                    @click="move(1)"
                    aria-label="Foto berikutnya"
                    class="absolute right-0 top-[40%] z-40 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/50 bg-black/70 text-lg text-white shadow-lg transition hover:bg-black focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:right-1 sm:top-1/2 sm:size-12"
                >
                    <span aria-hidden="true">→</span>
                </button>
            </div>

            {{-- Nomor foto --}}
            <div class="mt-4 flex justify-center">
                <p
                    aria-live="polite"
                    class="min-w-16 text-center text-sm font-semibold text-white"
                >
                    <span x-text="activeIndex + 1"></span>
                    <span aria-hidden="true"> / </span>
                    <span x-text="items.length"></span>
                </p>
            </div>

            {{-- Thumbnail satu baris, bisa digeser ke samping --}}
            <div
                class="gallery-thumbnails mt-4 flex flex-nowrap justify-start gap-3 overflow-x-auto pb-2"
                role="group"
                aria-label="Pilih foto galeri"
            >
                <template x-for="(item, index) in items" :key="item.image">
                    <button
                        type="button"
                        @click="setIndex(index)"
                        :aria-label="'Tampilkan foto ' + item.caption"
                        :aria-pressed="activeIndex === index"
                        :class="activeIndex === index
                            ? 'border-white opacity-100'
                            : 'border-white/25 opacity-60 hover:border-white/70 hover:opacity-100'"
                        class="w-20 shrink-0 overflow-hidden rounded-lg border-2 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:w-24"
                    >
                        <img
                            :src="item.image"
                            :alt="item.alt"
                            class="aspect-[16/10] w-full object-cover"
                            loading="lazy"
                        >
                    </button>
                </template>
            </div>
        </div>
    </div>

    {{-- Foto besar saat diperbesar --}}
    <div
        x-show="viewerOpen"
        x-transition.opacity
        style="display: none;"
        @click.self="closeViewer()"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm sm:p-8"
        role="dialog"
        aria-modal="true"
        :aria-label="'Pratinjau foto: ' + itemAt(0).caption"
    >
        <button
            x-ref="closeButton"
            type="button"
            @click="closeViewer()"
            aria-label="Tutup foto"
            class="absolute right-4 top-4 z-10 inline-flex size-11 items-center justify-center rounded-full border border-white/40 bg-black/60 text-2xl text-white hover:bg-black focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
        >
            <span aria-hidden="true">&times;</span>
        </button>

        <button
            type="button"
            @click="move(-1)"
            aria-label="Foto sebelumnya"
            class="absolute left-3 top-1/2 z-10 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/40 bg-black/60 text-lg text-white hover:bg-black focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:left-6 sm:size-12"
        >
            <span aria-hidden="true">←</span>
        </button>

        <figure class="flex max-h-[calc(100svh-2rem)] w-full max-w-5xl flex-col items-center overflow-y-auto">
            <img
                :src="itemAt(0).image"
                :alt="itemAt(0).alt"
                class="max-h-[calc(100svh-11rem)] max-w-[82vw] shrink-0 object-contain sm:max-h-[calc(100svh-12rem)]"
            >

            <figcaption class="mt-4 max-w-3xl shrink-0 rounded-xl border border-white/15 bg-black/55 px-5 py-4 text-center text-white backdrop-blur-sm">
                <span
                    x-text="itemAt(0).caption"
                    class="block text-base font-bold sm:text-lg"
                ></span>

                <span
                    x-text="itemAt(0).description || itemAt(0).alt"
                    class="mt-1 block text-sm leading-6 text-white/75"
                ></span>

                <span class="mt-2 block text-xs text-white/55">
                    Foto <span x-text="activeIndex + 1"></span>
                    dari <span x-text="items.length"></span>
                </span>
            </figcaption>
        </figure>

        <button
            type="button"
            @click="move(1)"
            aria-label="Foto berikutnya"
            class="absolute right-3 top-1/2 z-10 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/40 bg-black/60 text-lg text-white hover:bg-black focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:right-6 sm:size-12"
        >
            <span aria-hidden="true">→</span>
        </button>
    </div>
</div>