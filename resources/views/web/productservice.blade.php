@extends('layouts.public')

@section('title', 'Produk & Layanan | PT. Lingga Saka Gumi')
@section('meta_description', $pageContent->hero_description)

@section('content')
    <x-web.header :company="$company" current-page="products" />

    <main>
        {{-- Hero halaman Produk & Layanan --}}
        <x-web.hero
            :company="$company"
            content-position="top"
            id="produk-layanan"
            :image="$pageContent->hero_image
                ? (str_starts_with($pageContent->hero_image, 'images/')
                    ? $pageContent->hero_image
                    : 'storage/'.$pageContent->hero_image)
                : 'images/produklayanan/hero_produklayanan.jpg'"
            :image-alt="$pageContent->hero_image_alt"
            :eyebrow="$pageContent->hero_eyebrow"
            :title-first="$pageContent->hero_title_first"
            :title-second="$pageContent->hero_title_second"
            :description="$pageContent->hero_description"
            :primary-label="$pageContent->hero_primary_label"
            :secondary-label="$pageContent->hero_secondary_label"
            secondary-href="#kategori-produk"
        />

        {{-- Kategori produk katalog --}}
        <section
            id="kategori-produk"
            class="scroll-mt-28 bg-brand-cream text-stone-900"
        >
            <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-red sm:text-sm">
                        {{ $pageContent->products_eyebrow }}
                    </p>

                    <h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">
                        {{ $pageContent->products_title }}
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-stone-600 sm:text-base">
                        {{ $pageContent->products_description }}
                    </p>
                </div>

                <div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                    @forelse ($products as $product)
                        <x-web.product-card
                            :image="$product->image_path"
                            :alt="$product->image_alt"
                            :title="$product->title"
                            :description="$product->description"
                            :href="route('products.show', ['slug' => $product->slug])"
                        />
                    @empty
                        <p class="col-span-full rounded-xl bg-white p-6 text-center text-sm text-stone-600">
                            Kategori produk akan segera tersedia.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Layanan katalog --}}
        <section
            id="layanan"
            class="scroll-mt-28 border-t border-red-100 bg-[#f3e8e4] text-stone-900"
        >
            <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16">
                <div class="max-w-2xl">
                    <span class="inline-flex rounded-full bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-brand-wine ring-1 ring-brand-wine/10">
                        {{ $pageContent->services_eyebrow }}
                    </span>

                    <h2 class="mt-4 text-2xl font-bold tracking-tight text-brand-wine sm:text-3xl">
                        {{ $pageContent->services_title }}
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-stone-600 sm:text-base">
                        {{ $pageContent->services_description }}
                    </p>
                </div>

                <div class="mt-7 grid gap-4 lg:grid-cols-3">
                    @forelse ($services as $service)
                        <x-web.service-card
                            :image="$service->image_path"
                            :alt="$service->image_alt"
                            :title="$service->title"
                            :description="$service->description"
                            :category="$service->category"
                            :process="$service->process"
                            :href="route('services.show', ['slug' => $service->slug])"
                            link-label="Lihat detail layanan"
                        />
                    @empty
                        <p class="col-span-full rounded-xl bg-white p-6 text-center text-sm text-stone-600">
                            Informasi layanan akan segera tersedia.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- CTA bersama --}}
        <x-web.contact-cta :company="$company" />
    </main>

    <x-web.footer :company="$company" />
@endsection