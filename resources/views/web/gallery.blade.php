@extends('layouts.public')

@section('title', 'Galeri | PT. Lingga Saka Gumi')
@section('meta_description', $galleryContent->hero_description)

@section('content')
    <x-web.header :company="$company" current-page="gallery" />

    <main>
        <x-web.hero
            :company="$company"
            content-position="top"
            id="hero-galeri"
            :image="$galleryContent->hero_image"
            :image-alt="$galleryContent->hero_image_alt"
            :eyebrow="$galleryContent->hero_eyebrow"
            :title-first="$galleryContent->hero_title_first"
            :title-second="$galleryContent->hero_title_second"
            :description="$galleryContent->hero_description"
            :primary-label="$galleryContent->hero_primary_label"
            :secondary-label="$galleryContent->hero_secondary_label"
            secondary-href="#galeri-konten"
        />

        <section
            id="galeri-konten"
            class="scroll-mt-28 bg-brand-cream"
            x-data="{ activeGallery: 'produk' }"
        >
            {{-- Pilihan galeri --}}
            <div class="flex justify-center bg-white px-4 py-5 sm:py-7">
                <div
                    role="group"
                    aria-label="Pilih galeri"
                    class="flex flex-wrap justify-center gap-3"
                >
                    <button
                        type="button"
                        @click="activeGallery = 'produk'"
                        :aria-pressed="activeGallery === 'produk'"
                        :class="activeGallery === 'produk'
                            ? 'border-brand-wine bg-brand-wine text-white'
                            : 'border-brand-red bg-white text-brand-red hover:bg-red-50'"
                        class="min-w-36 rounded-full border-2 px-5 py-2.5 text-sm font-bold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2 sm:min-w-44 sm:px-7 sm:py-3 sm:text-base"
                    >
                        Galeri Produk
                    </button>

                    <button
                        type="button"
                        @click="activeGallery = 'layanan'"
                        :aria-pressed="activeGallery === 'layanan'"
                        :class="activeGallery === 'layanan'
                            ? 'border-brand-wine bg-brand-wine text-white'
                            : 'border-brand-red bg-white text-brand-red hover:bg-red-50'"
                        class="min-w-36 rounded-full border-2 px-5 py-2.5 text-sm font-bold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2 sm:min-w-44 sm:px-7 sm:py-3 sm:text-base"
                    >
                        Galeri Layanan
                    </button>
                </div>
            </div>

            {{-- Isi galeri --}}
            <div class="rounded-t-3xl bg-gradient-to-br from-brand-wine via-[#351b1b] to-brand-black px-5 py-8 sm:px-8 sm:py-12">
                <template x-if="activeGallery === 'produk'">
                    <x-web.gallery-showcase
                        title="Galeri Produk"
                        description="Lihat berbagai produk yang mendukung kebutuhan usaha, mulai dari bahan tekstil dan konstruksi hingga perlengkapan kerja."
                        :items="$productGalleryItems"
                    />
                </template>

                <template x-if="activeGallery === 'layanan'">
                    <x-web.gallery-showcase
                        title="Galeri Layanan"
                        description="Kenali layanan konveksi pakaian, konstruksi gedung, dan reparasi komputer yang dapat dikonsultasikan sesuai kebutuhan."
                        :items="$serviceGalleryItems"
                    />
                </template>
            </div>
        </section>

        <x-web.contact-cta :company="$company" />
    </main>

    <x-web.footer :company="$company" />
@endsection