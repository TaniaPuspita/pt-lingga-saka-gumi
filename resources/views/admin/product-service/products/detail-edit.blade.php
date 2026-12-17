@extends('layouts.app')

@section('breadcrumb', 'Produk & Layanan / Detail Produk / '.$product->title.' / '.$sectionTitle)

@section('content')
    <div class="space-y-6">
        <x-admin.page-header
            :title="$product->title"
            :description="'Kelola '.$sectionTitle.' yang tampil pada halaman detail produk.'"
        />


        @if ($errors->any())
            <div
                class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"
                role="alert"
            >
                Periksa kembali isian yang ditandai, lalu simpan ulang.
            </div>
        @endif

        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-5 border-b border-stone-100 pb-4">
                <h2 class="text-lg font-bold text-brand-wine">Bagian Detail Produk</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Pilih bagian detail produk yang ingin dikelola.
                </p>
            </div>

            <nav aria-label="Bagian detail produk" class="grid gap-2 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ([
                    'hero' => 'Hero',
                    'ringkasan' => 'Ringkasan',
                    'tentang-kategori' => 'Tentang Kategori',
                    'keunggulan' => 'Keunggulan',
                    'informasi-produk' => 'Informasi Produk',
                ] as $sectionKey => $label)
                    <a
                        href="{{ route('admin.product-service.products.details.edit', [
                            'slug' => $product->slug,
                            'section' => $sectionKey,
                        ]) }}"
                        @if ($section === $sectionKey) aria-current="page" @endif
                        @class([
                            'rounded-xl border px-4 py-3 text-center text-sm font-semibold transition',
                            'border-brand-wine bg-brand-wine text-white' => $section === $sectionKey,
                            'border-stone-200 text-stone-700 hover:bg-stone-50' => $section !== $sectionKey,
                        ])
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </section>

        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-5 border-b border-stone-100 pb-4">
                <h2 class="text-lg font-bold text-brand-wine">Pratinjau</h2>
                <p class="mt-1 text-sm text-stone-500">
                    Menampilkan konten produk yang sudah tersimpan.
                </p>
            </div>

            <div class="overflow-hidden rounded-xl border border-stone-200">
                @if ($section === 'hero')
                    <div class="relative min-h-[360px] bg-stone-900 text-white sm:min-h-[430px]">
                        <img
                            src="{{ $product->image_url }}"
                            alt="{{ $product->image_alt }}"
                            class="absolute inset-0 size-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-r from-black/85 via-black/55 to-black/10"></div>

                        <div class="relative z-10 flex min-h-[360px] max-w-3xl flex-col justify-end px-6 py-10 sm:min-h-[430px] sm:px-10">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/80 sm:text-sm">
                                {{ $product->eyebrow }}
                            </p>

                            <h3 class="mt-4 text-3xl font-bold leading-tight sm:text-5xl">
                                {{ $product->title_first }}

                                @if ($product->title_second)
                                    <span class="block">{{ $product->title_second }}</span>
                                @endif
                            </h3>

                            <p class="mt-4 text-sm leading-6 text-white/85 sm:text-base">
                                {{ $product->description }}
                            </p>
                        </div>
                    </div>

                @elseif ($section === 'ringkasan')
                    <div class="bg-stone-100 px-2 py-8 sm:px-4">
                        <x-web.product-highlights :items="$highlights" />
                    </div>

                @elseif ($section === 'tentang-kategori')
                    <div class="grid bg-brand-cream text-stone-900 md:grid-cols-2">
                        <img
                            src="{{ $product->detail_image_url }}"
                            alt="{{ $product->detail_image_alt ?: $product->image_alt }}"
                            class="h-full min-h-64 w-full object-cover sm:min-h-80"
                        >

                        <div class="p-6 sm:p-9">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-red">
                                Tentang Kategori Ini
                            </p>

                            <h3 class="mt-3 text-2xl font-bold leading-tight text-brand-wine sm:text-3xl">
                                {{ $product->detail_heading }}
                            </h3>

                            <p class="mt-4 text-sm leading-6 text-stone-600 sm:text-base sm:leading-7">
                                {{ $product->detail_description }}
                            </p>
                        </div>
                    </div>

                @elseif ($section === 'keunggulan')
                    <div class="bg-brand-cream p-6 text-stone-900 sm:p-9">
                        <h3 class="text-2xl font-bold text-brand-wine">Keunggulan</h3>

                        <ul class="mt-5 grid gap-4 sm:grid-cols-2">
                            @forelse ($product->benefits ?? [] as $benefit)
                                <li class="rounded-xl border-l-2 border-brand-red bg-white p-4">
                                    <p class="font-semibold">
                                        {{ data_get($benefit, 'title') }}
                                    </p>

                                    <p class="mt-1 text-sm leading-6 text-stone-600">
                                        {{ data_get($benefit, 'description') }}
                                    </p>
                                </li>
                            @empty
                                <li class="text-sm text-stone-500">
                                    Belum ada keunggulan produk.
                                </li>
                            @endforelse
                        </ul>
                    </div>

                @elseif ($section === 'informasi-produk')
                    <section class="bg-white p-6 sm:p-9">
                        <div class="max-w-2xl">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-red sm:text-sm">
                                {{ data_get($productInformation, 'eyebrow') }}
                            </p>

                            <h3 class="mt-2 text-2xl font-bold tracking-tight text-brand-wine sm:text-3xl">
                                {{ data_get($productInformation, 'heading') }}
                            </h3>

                            <p class="mt-3 text-sm leading-6 text-stone-600 sm:text-base">
                                {{ data_get($productInformation, 'description') }}
                            </p>
                        </div>

                        <ol class="mt-7 grid gap-4 border-t border-stone-300 pt-5 md:grid-cols-3 md:gap-6">
                            @foreach (data_get($productInformation, 'steps', []) as $step)
                                <li class="flex items-start gap-3 rounded-xl border border-brand-wine/20 bg-white p-4 shadow-sm">
                                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand-wine text-xs font-bold text-white">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>

                                    <div>
                                        <h4 class="text-sm font-bold text-stone-900">
                                            {{ data_get($step, 'title') }}
                                        </h4>

                                        <p class="mt-1 text-sm leading-5 text-stone-600">
                                            {{ data_get($step, 'description') }}
                                        </p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </section>
                @endif
            </div>
        </section>

        <form
            action="{{ route('admin.product-service.products.details.update', [
                'slug' => $product->slug,
                'section' => $section,
            ]) }}"
            method="POST"
            enctype="multipart/form-data"
            class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7"
        >
            @csrf
            @method('PUT')

            <div class="mb-6 border-b border-stone-100 pb-4">
                <h2 class="text-xl font-bold text-brand-wine">Form {{ $sectionTitle }}</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Simpan perubahan untuk bagian ini.
                </p>
            </div>

            @if ($section === 'hero')
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input
                        label="Label kecil"
                        name="eyebrow"
                        :value="old('eyebrow', $product->eyebrow)"
                        required
                    />

                    <x-ui.input
                        label="Judul baris pertama"
                        name="title_first"
                        :value="old('title_first', $product->title_first)"
                        required
                    />

                    <x-ui.input
                        label="Judul baris kedua"
                        name="title_second"
                        :value="old('title_second', $product->title_second)"
                    />

                    <div class="sm:col-span-2">
                        <x-ui.textarea
                            label="Deskripsi"
                            name="description"
                            rows="4"
                            required
                        >{{ old('description', $product->description) }}</x-ui.textarea>
                    </div>
                </div>

            @elseif ($section === 'ringkasan')
                <section>
                    <h3 class="mb-2 font-semibold text-stone-900">
                        Ringkasan kartu di bawah Hero
                    </h3>
                    <p class="mb-4 text-sm text-stone-600">
                        Empat kartu ini tampil di bawah Hero pada halaman detail produk.
                    </p>

                    <div class="space-y-4">
                        @foreach (range(0, 3) as $index)
                            <div class="grid gap-4 rounded-xl border border-stone-200 p-4 sm:grid-cols-2">
                                <x-ui.input
                                    label="Judul ringkasan {{ $index + 1 }}"
                                    name="highlights[{{ $index }}][title]"
                                    :value="data_get(old('highlights', $highlights), $index.'.title')"
                                    required
                                />

                                <x-ui.input
                                    label="Deskripsi ringkasan {{ $index + 1 }}"
                                    name="highlights[{{ $index }}][description]"
                                    :value="data_get(old('highlights', $highlights), $index.'.description')"
                                    required
                                />
                            </div>
                        @endforeach
                    </div>
                </section>

            @elseif ($section === 'tentang-kategori')
                <div class="grid gap-5">
                    <x-ui.input
                        label="Judul bagian"
                        name="detail_heading"
                        :value="old('detail_heading', $product->detail_heading)"
                        required
                    />

                    <x-ui.textarea
                        label="Deskripsi kategori"
                        name="detail_description"
                        rows="5"
                        required
                    >{{ old('detail_description', $product->detail_description) }}</x-ui.textarea>

                    <x-ui.input
                        label="Teks alternatif foto detail"
                        name="detail_image_alt"
                        :value="old('detail_image_alt', $product->detail_image_alt ?: $product->image_alt)"
                        required
                    />

                    <x-ui.file-upload
                        label="Foto detail kategori"
                        name="detail_image_upload"
                        hint="Kosongkan jika ingin memakai foto utama produk. Format JPG, PNG, atau WebP. Maksimal 5 MB."
                    />
                </div>

            @elseif ($section === 'keunggulan')
                <section>
                    <h3 class="mb-2 font-semibold text-stone-900">
                        Daftar keunggulan produk
                    </h3>
                    <p class="mb-4 text-sm text-stone-600">
                        Daftar ini tampil pada bagian Tentang Kategori.
                    </p>

                    <div class="space-y-4">
                        @foreach (old('benefits', $product->benefits ?? []) as $index => $benefit)
                            <div class="grid gap-4 rounded-xl border border-stone-200 p-4 sm:grid-cols-2">
                                <x-ui.input
                                    label="Judul keunggulan {{ $index + 1 }}"
                                    name="benefits[{{ $index }}][title]"
                                    :value="data_get(old('benefits', $product->benefits), $index.'.title')"
                                    required
                                />

                                <x-ui.input
                                    label="Deskripsi keunggulan {{ $index + 1 }}"
                                    name="benefits[{{ $index }}][description]"
                                    :value="data_get(old('benefits', $product->benefits), $index.'.description')"
                                    required
                                />
                            </div>
                        @endforeach
                    </div>
                </section>

            @elseif ($section === 'informasi-produk')
                <div class="space-y-6">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-ui.input
                            label="Label kecil"
                            name="product_information[eyebrow]"
                            :value="old('product_information.eyebrow', data_get($productInformation, 'eyebrow'))"
                            required
                        />

                        <x-ui.input
                            label="Judul"
                            name="product_information[heading]"
                            :value="old('product_information.heading', data_get($productInformation, 'heading'))"
                            required
                        />

                        <div class="sm:col-span-2">
                            <x-ui.textarea
                                label="Deskripsi"
                                name="product_information[description]"
                                rows="4"
                                required
                            >{{ old('product_information.description', data_get($productInformation, 'description')) }}</x-ui.textarea>
                        </div>
                    </div>

                    <section>
                        <h3 class="mb-2 font-semibold text-stone-900">
                            Tahapan konsultasi
                        </h3>

                        <div class="space-y-4">
                            @foreach (range(0, 2) as $index)
                                <div class="grid gap-4 rounded-xl border border-stone-200 p-4 sm:grid-cols-2">
                                    <x-ui.input
                                        label="Judul langkah {{ $index + 1 }}"
                                        name="product_information[steps][{{ $index }}][title]"
                                        :value="old(
                                            'product_information.steps.'.$index.'.title',
                                            data_get($productInformation, 'steps.'.$index.'.title')
                                        )"
                                        required
                                    />

                                    <x-ui.input
                                        label="Deskripsi langkah {{ $index + 1 }}"
                                        name="product_information[steps][{{ $index }}][description]"
                                        :value="old(
                                            'product_information.steps.'.$index.'.description',
                                            data_get($productInformation, 'steps.'.$index.'.description')
                                        )"
                                        required
                                    />
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>
            @endif

            <div class="mt-7 flex flex-col-reverse gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('admin.product-service.products.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                >
                    Kembali ke Kategori Produk
                </a>

                <x-ui.button type="submit">
                    Simpan Perubahan
                </x-ui.button>
            </div>
        </form>
    </div>
@endsection