@extends('layouts.public')

@section('title', 'Tentang Kami | PT. Lingga Saka Gumi')
@section('meta_description', $about->hero_description)

@section('content')
    <x-web.header :company="$company" current-page="about" />

    <main>
        {{-- Hero --}}
        <x-web.hero
            :company="$company"
            content-position="top"
            id="hero-tentang"
            :image="$about->hero_image
                ? (str_starts_with($about->hero_image, 'images/')
                    ? $about->hero_image
                    : 'storage/'.$about->hero_image)
                : 'images/tentang_kami/hero_tentangkami.jpg'"
            :image-alt="$about->hero_image_alt"
            :eyebrow="$about->hero_eyebrow"
            :title-first="$about->hero_title_first"
            :title-second="$about->hero_title_second"
            :description="$about->hero_description"
            :primary-label="$about->hero_primary_label"
            :show-secondary="false"
        />

        {{-- Navigasi section --}}
        <nav
            aria-label="Navigasi halaman Tentang Kami"
            class="border-b border-stone-200 bg-brand-cream"
        >
            <div class="mx-auto flex max-w-7xl justify-start gap-2 overflow-x-auto px-5 py-3 sm:justify-center sm:px-8">
                <a
                    href="#profil-perusahaan"
                    class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-medium text-stone-700 transition hover:bg-white hover:text-brand-red focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red"
                >
                    Profil Perusahaan
                </a>
                <a
                    href="#informasi-utama"
                    class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-medium text-stone-700 transition hover:bg-white hover:text-brand-red focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red"
                >
                    Informasi Utama
                </a>
                <a
                    href="#visi-misi"
                    class="whitespace-nowrap rounded-full px-4 py-2 text-sm font-medium text-stone-700 transition hover:bg-white hover:text-brand-red focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red"
                >
                    Visi &amp; Misi
                </a>
            </div>
        </nav>

        {{-- Profil perusahaan --}}
        <section id="profil-perusahaan" class="scroll-mt-32 bg-brand-wine text-white">
            <div class="mx-auto grid max-w-7xl gap-8 px-5 py-12 sm:px-8 sm:py-16 md:grid-cols-2 md:items-center md:gap-12">
                <img
                    src="{{ $about->profile_image
                        ? (str_starts_with($about->profile_image, 'images/')
                            ? asset($about->profile_image)
                            : asset('storage/'.$about->profile_image))
                        : asset('images/beranda/tentang_kami.jpg') }}"
                    alt="{{ $about->profile_image_alt }}"
                    loading="lazy"
                    class="aspect-[4/3] w-full rounded-xl object-cover"
                >

                <div>
                    <p class="text-sm font-semibold uppercase tracking-widest text-brand-cream">
                        {{ $about->profile_eyebrow }}
                    </p>

                    <h2 class="mt-3 text-3xl font-bold leading-tight tracking-tight sm:text-4xl">
                        {{ $about->profile_title }}
                    </h2>

                    <p class="mt-5 text-base leading-7 text-white/85">
                        {{ $about->profile_description }}
                    </p>

                    <p class="mt-5 text-sm font-medium text-brand-cream">
                        {{ $about->profile_location_label }}
                    </p>
                </div>
            </div>
        </section>

        {{-- Informasi utama --}}
        <section id="informasi-utama" class="scroll-mt-32 bg-brand-cream text-stone-900">
            <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-widest text-brand-red">
                        {{ $about->info_eyebrow }}
                    </p>

                    <h2 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">
                        {{ $about->info_title }}
                    </h2>
                </div>

                <div class="mt-8 grid gap-4 md:grid-cols-3">
                    <article class="rounded-xl border border-stone-200 bg-white p-6">
                        <h3 class="text-lg font-bold text-brand-wine">Lokasi</h3>
                        <p class="mt-3 break-words text-sm leading-6 text-stone-600">
                            {{ $company['address'] }}
                        </p>
                    </article>

                    <article class="rounded-xl border border-stone-200 bg-white p-6">
                        <h3 class="text-lg font-bold text-brand-wine">Bidang Usaha</h3>
                        <p class="mt-3 text-sm leading-6 text-stone-600">
                            {{ $about->business_area }}
                        </p>
                    </article>

                    <article class="rounded-xl border border-stone-200 bg-white p-6">
                        <h3 class="text-lg font-bold text-brand-wine">Mitra &amp; Pelanggan</h3>
                        <p class="mt-3 text-sm leading-6 text-stone-600">
                            {{ $about->customer_types }}
                        </p>
                    </article>
                </div>
            </div>
        </section>

        {{-- Visi dan Misi --}}
        <section id="visi-misi" class="scroll-mt-32 bg-brand-cream text-stone-900">
            <div class="mx-auto max-w-7xl px-5 pb-12 sm:px-8 sm:pb-16">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-widest text-brand-red">
                        {{ $about->vision_mission_eyebrow }}
                    </p>

                    <h2 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">
                        {{ $about->vision_mission_title }}
                    </h2>
                </div>

                <div class="mt-8 grid gap-5 lg:grid-cols-2">
                    <article class="rounded-xl bg-brand-wine p-6 text-white sm:p-8">
                        <h3 class="text-2xl font-bold text-brand-cream">Visi</h3>
                        <p class="mt-4 text-base leading-7 text-white/90">
                            {{ $about->vision_text }}
                        </p>
                    </article>

                    <article class="rounded-xl border border-stone-200 bg-white p-6 sm:p-8">
                        <h3 class="text-2xl font-bold text-brand-wine">Misi</h3>

                        <p class="mt-4 text-sm leading-6 text-stone-700 sm:text-base sm:leading-7">
                            {{ $about->mission_intro }}
                        </p>

                        <ul class="mt-6 space-y-5">
                            @forelse ($missions as $mission)
                                <li class="border-l-2 border-brand-red pl-4">
                                    <h4 class="font-semibold text-brand-wine">
                                        {{ $mission->title }}
                                    </h4>
                                    <p class="mt-1 text-sm leading-6 text-stone-600">
                                        {{ $mission->description }}
                                    </p>
                                </li>
                            @empty
                                <li class="rounded-lg bg-stone-50 p-4 text-sm text-stone-600">
                                    Informasi misi akan segera tersedia.
                                </li>
                            @endforelse
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <x-web.contact-cta :company="$company" />
    </main>

    <x-web.footer :company="$company" />
@endsection