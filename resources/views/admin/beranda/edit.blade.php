@extends('layouts.app')

@section('breadcrumb', 'Beranda / '.$sectionTitle)

@section('content')
    @php
        $heroImage = $content->hero_image
            ? asset('storage/'.$content->hero_image)
            : asset('images/beranda/hero_beranda.jpg');

        $aboutImage = $content->about_image
            ? asset('storage/'.$content->about_image)
            : asset('images/beranda/tentang_kami.jpg');
    @endphp

    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-wine sm:text-3xl">
                {{ $sectionTitle }}
            </h1>

            <p class="mt-2 text-sm leading-6 text-stone-600">
                Perbarui bagian ini. Section lain tidak akan berubah saat kamu menyimpan.
            </p>
        </div>


        @if ($errors->any())
            <div
                class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"
                role="alert"
            >
                Periksa kembali isian yang ditandai, lalu simpan ulang.
            </div>
        @endif

        <form
            action="{{ route('admin.beranda.sections.update', ['section' => $section]) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            {{-- Pratinjau section --}}
            <aside class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="border-b border-stone-100 pb-4">
                    <h2 class="text-lg font-bold text-brand-wine">Pratinjau</h2>
                    <p class="mt-1 text-sm text-stone-500">
                        Menampilkan konten yang sudah tersimpan di website publik.
                    </p>
                </div>

                <div class="mt-5 overflow-hidden rounded-xl border border-stone-200">
                    @if ($section === 'hero')
                        <div class="relative min-h-80 bg-stone-900 sm:min-h-[26rem]">
                            <img
                                src="{{ $heroImage }}"
                                alt="{{ $content->hero_image_alt }}"
                                class="absolute inset-0 size-full object-cover"
                            >

                            <div class="absolute inset-0 bg-black/60"></div>

                            <div class="relative z-10 flex min-h-80 flex-col justify-center p-6 text-white sm:min-h-[26rem] sm:p-10">
                                <p class="text-xs font-bold uppercase tracking-widest sm:text-sm">
                                    {{ $content->hero_eyebrow }}
                                </p>

                                <h3 class="mt-3 max-w-3xl text-2xl font-bold leading-tight sm:text-4xl">
                                    {{ $content->hero_title_first }}
                                    <span class="block">{{ $content->hero_title_second }}</span>
                                </h3>

                                <p class="mt-3 max-w-2xl text-sm leading-6 text-white/85 sm:text-base sm:leading-7">
                                    {{ $content->hero_description }}
                                </p>

                                <div class="mt-5 flex flex-col gap-2 text-sm font-semibold sm:flex-row sm:flex-wrap">
                                    <span class="inline-flex w-fit rounded-full bg-white px-4 py-2 text-brand-wine">
                                        {{ $content->hero_primary_label }}
                                    </span>

                                    <span class="inline-flex w-fit rounded-full border border-white/70 px-4 py-2 text-white">
                                        {{ $content->hero_secondary_label }}
                                    </span>
                                </div>
                            </div>
                        </div>

                    @elseif ($section === 'komitmen')
                        <section class="border-b border-stone-200 bg-white">
                            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-center gap-x-5 gap-y-2 px-4 py-5 text-center text-xs font-semibold sm:gap-x-8 sm:px-8 sm:py-6 sm:text-sm">
                                <span class="text-brand-red uppercase">
                                    {{ $content->commitment_heading }}
                                </span>
                                <span>{{ $content->commitment_item_one }}</span>
                                <span class="text-brand-red" aria-hidden="true">•</span>
                                <span>{{ $content->commitment_item_two }}</span>
                                <span class="text-brand-red" aria-hidden="true">•</span>
                                <span>{{ $content->commitment_item_three }}</span>
                            </div>
                        </section>

                    @elseif ($section === 'tentang-kami')
                        <section class="bg-brand-wine text-white">
                            <div class="mx-auto grid max-w-7xl items-stretch sm:grid-cols-2">
                                <img
                                    src="{{ $aboutImage }}"
                                    alt="{{ $content->about_image_alt }}"
                                    class="h-72 w-full object-cover sm:h-full sm:min-h-[24rem]"
                                >

                                <div class="flex flex-col justify-center p-6 sm:p-10">
                                    <p class="text-xs font-bold uppercase tracking-widest text-red-200 sm:text-sm">
                                        {{ $content->about_eyebrow }}
                                    </p>

                                    <h3 class="mt-3 text-2xl font-bold leading-tight sm:text-3xl">
                                        {{ $content->about_title }}
                                    </h3>

                                    <p class="mt-4 text-sm leading-6 text-white/85 sm:text-base sm:leading-7">
                                        {{ $content->about_description }}
                                    </p>

                                    <p class="mt-4 text-sm text-white/75">
                                        {{ $content->about_location }}
                                    </p>

                                    <span class="mt-5 inline-flex w-fit rounded-full bg-white px-5 py-3 text-sm font-semibold text-brand-wine">
                                        {{ $content->about_button_label }}
                                    </span>
                                </div>
                            </div>
                        </section>

                    @elseif ($section === 'produk')
                        <section class="bg-brand-cream text-stone-900">
                            <div class="mx-auto max-w-7xl px-5 py-10 sm:px-8 sm:py-14">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-brand-red sm:text-sm">
                                            {{ $content->products_eyebrow }}
                                        </p>

                                        <h3 class="mt-2 max-w-3xl text-2xl font-bold tracking-tight sm:text-3xl">
                                            {{ $content->products_title }}
                                        </h3>

                                        <p class="mt-3 max-w-2xl text-sm leading-6 text-stone-600">
                                            {{ $content->products_description }}
                                        </p>
                                    </div>

                                    <span class="inline-flex w-fit rounded-full bg-brand-wine px-4 py-2.5 text-sm font-semibold text-white">
                                        {{ $content->products_button_label }}
                                    </span>
                                </div>

                                <div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                    @forelse ($activeProducts as $product)
                                        <x-web.product-card
                                            :image="$product->image_path"
                                            :alt="$product->image_alt"
                                            :title="$product->title"
                                            :description="$product->description"
                                        />
                                    @empty
                                        <p class="rounded-xl border border-dashed border-stone-300 p-6 text-sm text-stone-600 sm:col-span-2 lg:col-span-3">
                                            Belum ada kartu produk aktif untuk ditampilkan.
                                        </p>
                                    @endforelse
                                </div>
                            </div>
                        </section>

                    @elseif ($section === 'layanan')
                        <section class="bg-brand-cream text-stone-900">
                            <div class="mx-auto max-w-7xl px-5 py-10 sm:px-8 sm:py-14">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-brand-red sm:text-sm">
                                            {{ $content->services_eyebrow }}
                                        </p>

                                        <h3 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">
                                            {{ $content->services_title }}
                                        </h3>

                                        <p class="mt-3 max-w-2xl text-sm leading-6 text-stone-600">
                                            {{ $content->services_description }}
                                        </p>
                                    </div>

                                    <span class="inline-flex w-fit rounded-full bg-brand-wine px-4 py-2.5 text-sm font-semibold text-white">
                                        {{ $content->services_button_label }}
                                    </span>
                                </div>

                                <div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                    @forelse ($activeServiceCards as $service)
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
                                        <p class="col-span-full rounded-xl border border-dashed border-stone-300 p-6 text-sm text-stone-600">
                                            Belum ada kartu layanan aktif untuk ditampilkan.
                                        </p>
                                    @endforelse
                                </div>
                            </div>
                        </section>

                    @elseif ($section === 'galeri')
                        <section class="bg-brand-black text-white">
                            <div class="mx-auto max-w-7xl px-5 py-10 sm:px-8 sm:py-14">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-brand-red sm:text-sm">
                                            Galeri
                                        </p>

                                        <h3 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">
                                            Dokumentasi Kegiatan &amp; Produk
                                        </h3>
                                    </div>

                                    <p class="max-w-md text-sm leading-6 text-white/75">
                                        Lihat dokumentasi produk, pekerjaan, dan kegiatan PT. Lingga Saka Gumi.
                                    </p>
                                </div>

                                <x-web.gallery-carousel :items="$galleryItems" />
                            </div>
                        </section>
                    @endif
                </div>
            </aside>

            {{-- Form untuk section yang dipilih --}}
            <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
                @if ($section === 'hero')
                    <div class="mb-6 border-b border-stone-100 pb-4">
                        <h2 class="text-xl font-bold text-brand-wine">Konten Hero</h2>
                        <p class="mt-1 text-sm text-stone-600">
                            Bagian pembuka yang tampil paling atas di Beranda.
                        </p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-ui.input
                            label="Label kecil"
                            name="hero_eyebrow"
                            :value="old('hero_eyebrow', $content->hero_eyebrow)"
                            required
                        />

                        <x-ui.input
                            label="Teks tombol utama"
                            name="hero_primary_label"
                            :value="old('hero_primary_label', $content->hero_primary_label)"
                            required
                        />

                        <x-ui.input
                            label="Judul baris pertama"
                            name="hero_title_first"
                            :value="old('hero_title_first', $content->hero_title_first)"
                            required
                        />

                        <x-ui.input
                            label="Judul baris kedua"
                            name="hero_title_second"
                            :value="old('hero_title_second', $content->hero_title_second)"
                            required
                        />

                        <div class="sm:col-span-2">
                            <x-ui.textarea
                                label="Deskripsi"
                                name="hero_description"
                                rows="4"
                                required
                            >{{ old('hero_description', $content->hero_description) }}</x-ui.textarea>
                        </div>

                        <x-ui.input
                            label="Teks tombol kedua"
                            name="hero_secondary_label"
                            :value="old('hero_secondary_label', $content->hero_secondary_label)"
                            required
                        />

                        <x-ui.input
                            label="Teks alternatif foto"
                            name="hero_image_alt"
                            :value="old('hero_image_alt', $content->hero_image_alt)"
                            hint="Jelaskan isi foto secara singkat."
                            required
                        />

                        <div class="sm:col-span-2">
                            <x-ui.file-upload
                                label="Foto Hero"
                                name="hero_image"
                                :current="$content->hero_image"
                                :alt="$content->hero_image_alt"
                            />
                        </div>
                    </div>

                @elseif ($section === 'komitmen')
                    <div class="mb-6 border-b border-stone-100 pb-4">
                        <h2 class="text-xl font-bold text-brand-wine">Teks Komitmen Kami</h2>
                        <p class="mt-1 text-sm text-stone-600">
                            Ubah teks yang tampil pada baris komitmen di Beranda.
                        </p>
                    </div>

                    <div class="grid gap-5">
                        <x-ui.input
                            label="Judul bagian"
                            name="commitment_heading"
                            :value="old('commitment_heading', $content->commitment_heading)"
                            required
                        />

                        <x-ui.input
                            label="Nilai pertama"
                            name="commitment_item_one"
                            :value="old('commitment_item_one', $content->commitment_item_one)"
                            required
                        />

                        <x-ui.input
                            label="Nilai kedua"
                            name="commitment_item_two"
                            :value="old('commitment_item_two', $content->commitment_item_two)"
                            required
                        />

                        <x-ui.input
                            label="Nilai ketiga"
                            name="commitment_item_three"
                            :value="old('commitment_item_three', $content->commitment_item_three)"
                            required
                        />
                    </div>

                @elseif ($section === 'tentang-kami')
                    <div class="mb-6 border-b border-stone-100 pb-4">
                        <h2 class="text-xl font-bold text-brand-wine">Tentang Kami di Beranda</h2>
                        <p class="mt-1 text-sm text-stone-600">
                            Bagian profil singkat perusahaan yang tampil di Beranda.
                        </p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-ui.input
                            label="Label kecil"
                            name="about_eyebrow"
                            :value="old('about_eyebrow', $content->about_eyebrow)"
                            required
                        />

                        <x-ui.input
                            label="Judul"
                            name="about_title"
                            :value="old('about_title', $content->about_title)"
                            required
                        />

                        <div class="sm:col-span-2">
                            <x-ui.textarea
                                label="Deskripsi"
                                name="about_description"
                                rows="5"
                                required
                            >{{ old('about_description', $content->about_description) }}</x-ui.textarea>
                        </div>

                        <x-ui.input
                            label="Lokasi yang ditampilkan"
                            name="about_location"
                            :value="old('about_location', $content->about_location)"
                            required
                        />

                        <x-ui.input
                            label="Teks tombol"
                            name="about_button_label"
                            :value="old('about_button_label', $content->about_button_label)"
                            required
                        />

                        <x-ui.input
                            label="Teks alternatif foto"
                            name="about_image_alt"
                            :value="old('about_image_alt', $content->about_image_alt)"
                            required
                        />

                        <div class="sm:col-span-2">
                            <x-ui.file-upload
                                label="Foto Tentang Kami"
                                name="about_image"
                                :current="$content->about_image"
                                :alt="$content->about_image_alt"
                            />
                        </div>
                    </div>

                @elseif ($section === 'produk')
                    <div class="mb-6 border-b border-stone-100 pb-4">
                        <h2 class="text-xl font-bold text-brand-wine">Pengantar Produk</h2>
                        <p class="mt-1 text-sm text-stone-600">
                            Atur label, judul, deskripsi, dan tombol yang tampil di atas kartu produk.
                        </p>
                    </div>

                    <div class="grid gap-5">
                        <x-ui.input
                            label="Label kecil"
                            name="products_eyebrow"
                            :value="old('products_eyebrow', $content->products_eyebrow)"
                            required
                        />

                        <x-ui.input
                            label="Judul"
                            name="products_title"
                            :value="old('products_title', $content->products_title)"
                            required
                        />

                        <x-ui.textarea
                            label="Deskripsi"
                            name="products_description"
                            rows="3"
                            required
                        >{{ old('products_description', $content->products_description) }}</x-ui.textarea>

                        <x-ui.input
                            label="Teks tombol"
                            name="products_button_label"
                            :value="old('products_button_label', $content->products_button_label)"
                            required
                        />
                    </div>

                @elseif ($section === 'layanan')
                    <div class="mb-6 border-b border-stone-100 pb-4">
                        <h2 class="text-xl font-bold text-brand-wine">Pengantar Layanan</h2>
                        <p class="mt-1 text-sm text-stone-600">
                            Atur teks pengantar dan tombol bagian Layanan di Beranda.
                        </p>
                    </div>

                    <div class="grid gap-5">
                        <x-ui.input
                            label="Label kecil"
                            name="services_eyebrow"
                            :value="old('services_eyebrow', $content->services_eyebrow)"
                            required
                        />

                        <x-ui.input
                            label="Judul"
                            name="services_title"
                            :value="old('services_title', $content->services_title)"
                            required
                        />

                        <x-ui.textarea
                            label="Deskripsi"
                            name="services_description"
                            rows="3"
                            required
                        >{{ old('services_description', $content->services_description) }}</x-ui.textarea>

                        <x-ui.input
                            label="Teks tombol"
                            name="services_button_label"
                            :value="old('services_button_label', $content->services_button_label)"
                            required
                        />
                    </div>

                @elseif ($section === 'galeri')
                    <div class="mb-6 border-b border-stone-100 pb-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="text-xl font-bold text-brand-wine">Sumber Foto Galeri</h2>
                        <x-ui.badge variant="success">Terhubung otomatis</x-ui.badge>
                    </div>

                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        Foto carousel Beranda dan halaman Galeri mengikuti kartu Produk dan Layanan yang aktif.
                        Tambahkan atau ubah foto dari submenu terkait agar kedua halaman tetap menampilkan data yang sama.
                    </p>
                </div>

                <div class="mb-5 rounded-xl bg-stone-50 p-4">
                    <p class="text-sm text-stone-600">Jumlah foto yang tampil</p>
                    <p class="mt-1 text-2xl font-bold text-brand-wine">
                        {{ count($galleryItems) }}
                    </p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <a
                        href="{{ route('admin.beranda.sections.edit', ['section' => 'produk']) }}"
                        class="inline-flex items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-50"
                    >
                        Kelola kartu Produk
                    </a>

                    <a
                        href="{{ route('admin.beranda.sections.edit', ['section' => 'layanan']) }}"
                        class="inline-flex items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-50"
                    >
                        Kelola kartu Layanan
                    </a>
                </div>
                @endif

                @if ($section !== 'galeri')
                    <div class="mt-7 flex flex-col-reverse gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:justify-end">
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                        >
                            Kembali
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-brand-wine px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-wine focus-visible:ring-offset-2"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                @endif
            </section>
        </form>

        @if ($section === 'produk')
            @include('admin.beranda.produk._manager', [
                'products' => $products,
                'newProduct' => $newProduct,
            ])
        @endif

        @if ($section === 'layanan')
            @include('admin.beranda.layanan._manager', [
                'serviceCards' => $serviceCards,
                'newService' => $newService,
            ])
        @endif
    </div>
@endsection