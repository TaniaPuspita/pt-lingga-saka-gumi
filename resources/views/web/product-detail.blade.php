@extends('layouts.public')

@section('title', $product->get('title') . ' | PT. Lingga Saka Gumi')
@section('meta_description', $product->get('description'))

@section('content')
    <x-web.header :company="$company" current-page="products" />

    <main>
        {{-- Hero detail produk --}}
         <x-web.hero
            :company="$company"
            content-position="top"
            id="detail-produk"
            :image="$product->get('image')"
            :image-alt="$product->get('image_alt')"
            :eyebrow="$product->get('eyebrow')"
            :title-first="$product->get('title_first')"
            :title-second="$product->get('title_second')"
            :description="$product->get('description')"
            primary-label="Tanyakan Produk Ini"
            secondary-label="Kembali ke Produk & Layanan"
            :secondary-href="route('products')"
            secondary-arrow=""
        />

        {{-- Ringkasan keunggulan --}}
        <x-web.product-highlights
            :items="$product->get('highlights', [])"
        />

        {{-- Informasi dan keunggulan produk --}}
        <section
            id="informasi-produk"
            class="scroll-mt-28 bg-brand-cream text-stone-900"
        >
            <div class="mx-auto grid max-w-7xl gap-10 px-5 py-16 sm:px-8 sm:py-20 lg:grid-cols-2 lg:items-stretch lg:gap-16">
                <div class="relative min-h-[280px] overflow-hidden rounded-3xl bg-white shadow-lg ring-1 ring-black/5 sm:min-h-[380px] lg:min-h-0">
                    <img
                        src="{{ asset($product->get('detail_image', $product->get('image'))) }}"
                        alt="{{ $product->get('detail_image_alt', $product->get('image_alt')) }}"
                        class="absolute inset-0 size-full object-cover"
                        loading="lazy"
                    >
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-red sm:text-sm">
                        Tentang Kategori Ini
                    </p>

                    <h2 class="mt-3 max-w-xl text-2xl font-bold leading-tight tracking-tight text-brand-wine sm:text-3xl lg:text-4xl">
                        {{ $product->get('detail_heading') }}
                    </h2>

                    <p class="mt-5 text-base leading-7 text-slate-600 sm:text-lg sm:leading-8">
                        {{ $product->get('detail_description') }}
                    </p>

                    @if ($product->get('benefits'))
                        <div class="mt-8">
                            <h3 class="text-2xl font-bold text-brand-wine sm:text-3xl">
                                Keunggulan
                            </h3>

                            <ul class="mt-5 space-y-5">
                                @foreach ($product->get('benefits') as $benefit)
                                    <li class="border-l-2 border-brand-red pl-4">
                                        <h4 class="font-bold text-stone-900">
                                            {{ data_get($benefit, 'title') }}
                                        </h4>

                                        <p class="mt-1 text-sm leading-6 text-slate-600 sm:text-base">
                                            {{ data_get($benefit, 'description') }}
                                        </p>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- Informasi konsultasi tanpa galeri foto tambahan --}}
        <section class="bg-white py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-red sm:text-sm">
                        {{ data_get($product->get('product_information'), 'eyebrow') }}
                    </p>

                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-brand-wine sm:text-3xl">
                        {{ data_get($product->get('product_information'), 'heading') }}
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base">
                        {{ data_get($product->get('product_information'), 'description') }}
                    </p>
                </div>

                <ol class="mt-7 grid gap-4 border-t border-stone-300 pt-5 md:grid-cols-3 md:gap-6">
                    @foreach (data_get($product->get('product_information'), 'steps', []) as $step)
                        <li class="flex items-start gap-3 rounded-xl border border-brand-wine/20 bg-white p-4 shadow-sm transition hover:border-brand-wine/40 hover:shadow-md">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand-wine text-xs font-bold text-white">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <div>
                                <h3 class="text-sm font-bold text-stone-900">
                                    {{ data_get($step, 'title') }}
                                </h3>

                                <p class="mt-1 text-sm leading-5 text-slate-600">
                                    {{ data_get($step, 'description') }}
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- CTA kontak bersama --}}
        <x-web.contact-cta :company="$company" />
    </main>

    <x-web.footer :company="$company" />
@endsection