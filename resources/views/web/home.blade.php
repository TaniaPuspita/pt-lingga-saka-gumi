@extends('layouts.public')

@section('title', 'Beranda | PT. Lingga Saka Gumi')
@section('meta_description', 'Mitra pengadaan produk dan layanan untuk kebutuhan usaha di Denpasar, Bali.')

@section('content')
    <x-web.header :company="$company" current-page="home" />

    <main>
        {{-- Hero Beranda --}}
        <x-web.hero
            :company="$company"
            content-position="top"
            :eyebrow="$homepage->hero_eyebrow"
            :title-first="$homepage->hero_title_first"
            :title-second="$homepage->hero_title_second"
            :description="$homepage->hero_description"
            :image="$homepage->hero_image
                ? 'storage/'.$homepage->hero_image
                : 'images/beranda/hero_beranda.jpg'"
            :image-alt="$homepage->hero_image_alt"
            :primary-label="$homepage->hero_primary_label"
            :secondary-label="$homepage->hero_secondary_label"
        />

        {{-- Komitmen perusahaan --}}
        <section aria-label="{{ $homepage->commitment_heading }}" class="border-b border-stone-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-5 gap-y-2 px-4 py-4 text-xs font-semibold sm:gap-x-8 sm:px-8 sm:py-5 sm:text-sm">
                <span class="text-brand-red uppercase">
                    {{ $homepage->commitment_heading }}
                </span>
                <span>{{ $homepage->commitment_item_one }}</span>
                <span class="text-brand-red" aria-hidden="true">•</span>
                <span>{{ $homepage->commitment_item_two }}</span>
                <span class="text-brand-red" aria-hidden="true">•</span>
                <span>{{ $homepage->commitment_item_three }}</span>
            </div>
        </section>

        {{-- Tentang Kami di Beranda --}}
        <x-web.about-section
            :company="$company"
            :eyebrow="$homepage->about_eyebrow"
            :title="$homepage->about_title"
            :description="$homepage->about_description"
            :image="$homepage->about_image
                ? asset('storage/'.$homepage->about_image)
                : asset('images/beranda/tentang_kami.jpg')"
            :image-alt="$homepage->about_image_alt"
            :location="$homepage->about_location"
            :button-label="$homepage->about_button_label"
        />

        {{-- Produk --}}
        <section id="produk" class="scroll-mt-6 bg-brand-cream text-stone-900">
            <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-brand-red sm:text-sm">
                            {{ $homepage->products_eyebrow }}
                        </p>

                        <h2 class="mt-2 max-w-3xl text-2xl font-bold tracking-tight sm:text-3xl">
                            {{ $homepage->products_title }}
                        </h2>

                        <p class="mt-3 max-w-2xl text-sm leading-6 text-stone-600">
                            {{ $homepage->products_description }}
                        </p>
                    </div>

                    <a
                        href="{{ route('contact') }}"
                        class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-full bg-brand-wine px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-900 sm:w-auto"
                    >
                        {{ $homepage->products_button_label }}
                    </a>
                </div>

                <div class="mt-7 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-3">
                    @forelse ($products as $product)
                        <x-web.product-card
                            :image="$product->image_path"
                            :alt="$product->image_alt"
                            :title="$product->title"
                            :description="$product->description"
                        />
                    @empty
                        <p class="col-span-full rounded-xl bg-white p-6 text-center text-sm text-stone-600">
                            Informasi produk akan segera tersedia.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Layanan --}}
        <section id="layanan" class="scroll-mt-6 bg-brand-cream text-stone-900">
            <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-brand-red sm:text-sm">
                            {{ $homepage->services_eyebrow }}
                        </p>

                        <h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">
                            {{ $homepage->services_title }}
                        </h2>

                        <p class="mt-3 max-w-2xl text-sm leading-6 text-stone-600">
                            {{ $homepage->services_description }}
                        </p>
                    </div>

                    <a
                        href="{{ route('contact') }}"
                        class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-full bg-brand-wine px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-900 sm:w-auto"
                    >
                        {{ $homepage->services_button_label }}
                    </a>
                </div>

                <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($services as $service)
                        <x-web.service-card
                            :image="$service->image_path"
                            :alt="$service->image_alt"
                            :title="$service->title"
                            :description="$service->description"
                            :category="$service->category"
                            :process="$service->process"
                            class="{{ $loop->last && $loop->count === 3 ? 'sm:col-span-2 lg:col-span-1' : '' }}"
                        />
                    @empty
                        <p class="col-span-full rounded-xl bg-white p-6 text-center text-sm text-stone-600">
                            Informasi layanan akan segera tersedia.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Galeri Beranda --}}
        <section id="galeri" class="scroll-mt-6 bg-brand-black text-white">
            <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-brand-red sm:text-sm">
                            Galeri
                        </p>

                        <h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">
                            Dokumentasi Kegiatan &amp; Produk
                        </h2>
                    </div>

                    <p class="max-w-md text-sm leading-6 text-white/75">
                        Lihat dokumentasi produk, pekerjaan, dan kegiatan PT. Lingga Saka Gumi.
                    </p>
                </div>

                <x-web.gallery-carousel :items="$galleryItems" />
            </div>
        </section>

        {{-- CTA bersama --}}
        <x-web.contact-cta :company="$company" />
    </main>

    {{-- Footer bersama --}}
    <x-web.footer :company="$company" />
@endsection