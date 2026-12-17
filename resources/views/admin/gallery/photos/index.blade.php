@extends('layouts.app')

@section('breadcrumb', 'Galeri / Foto Galeri')

@section('content')
    @php
        $currentType = $selectedType ?? 'produk';
        $catalogItems = $currentType === 'produk' ? $products : $services;
        $catalogRoute = $currentType === 'produk'
            ? route('admin.product-service.products.index')
            : route('admin.product-service.services.index');
        $typeLabel = $currentType === 'produk' ? 'Produk' : 'Layanan';
    @endphp

    <div class="space-y-6">
        <x-admin.page-header
            title="Foto Galeri"
            description="Kelola teks dan foto yang tampil pada Galeri Produk dan Galeri Layanan."
        />

        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-5 border-b border-stone-100 pb-4">
                <h2 class="text-lg font-bold text-brand-wine">Foto Galeri</h2>
                <p class="mt-1 text-sm leading-6 text-stone-600">
                    Foto katalog mengikuti data produk dan layanan. Untuk mengubahnya, buka daftar katalog.
                    Foto tambahan dikelola di halaman ini dan tidak mengubah data katalog.
                </p>
            </div>

            {{-- Pilihan jenis galeri --}}
            <div class="mb-6 flex flex-wrap gap-3">
                <a
                    href="{{ route('admin.gallery.photos.index', ['type' => 'produk']) }}"
                    @class([
                        'rounded-xl border px-5 py-3 text-sm font-semibold transition',
                        'border-brand-wine bg-brand-wine text-white' => $currentType === 'produk',
                        'border-stone-300 bg-white text-stone-700 hover:bg-stone-50' => $currentType !== 'produk',
                    ])
                    @if ($currentType === 'produk') aria-current="page" @endif
                >
                    Galeri Produk
                </a>

                <a
                    href="{{ route('admin.gallery.photos.index', ['type' => 'layanan']) }}"
                    @class([
                        'rounded-xl border px-5 py-3 text-sm font-semibold transition',
                        'border-brand-wine bg-brand-wine text-white' => $currentType === 'layanan',
                        'border-stone-300 bg-white text-stone-700 hover:bg-stone-50' => $currentType !== 'layanan',
                    ])
                    @if ($currentType === 'layanan') aria-current="page" @endif
                >
                    Galeri Layanan
                </a>
            </div>

            {{-- Pengaturan teks galeri sesuai tab yang dipilih --}}
            <section class="mb-8 rounded-xl border border-stone-200 bg-stone-50 p-4 sm:p-6">
                <div class="mb-5">
                    <h3 class="font-semibold text-stone-900">
                        Judul dan Deskripsi Galeri {{ $typeLabel }}
                    </h3>
                    <p class="mt-1 text-sm leading-6 text-stone-600">
                        Teks ini tampil di samping foto pada website. Perubahan di sini tidak mengubah foto atau data katalog.
                    </p>
                </div>

                <form
                    action="{{ route('admin.gallery.text.update', ['type' => $currentType]) }}"
                    method="POST"
                    class="space-y-6"
                >
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div
                            class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"
                            role="alert"
                        >
                            Periksa kembali isian yang ditandai, lalu simpan ulang.
                        </div>
                    @endif

                    @if ($currentType === 'produk')
                        <div class="space-y-4 rounded-xl border border-stone-200 bg-white p-4">
                            <h4 class="font-semibold text-brand-wine">Teks Galeri Produk</h4>

                            <x-ui.input
                                label="Judul Galeri Produk"
                                name="products_title"
                                :value="old('products_title', $galleryContent->products_title)"
                                required
                            />

                            <x-ui.textarea
                                label="Deskripsi Galeri Produk"
                                name="products_description"
                                rows="4"
                                required
                            >{{ old('products_description', $galleryContent->products_description) }}</x-ui.textarea>
                        </div>
                    @else
                        <div class="space-y-4 rounded-xl border border-stone-200 bg-white p-4">
                            <h4 class="font-semibold text-brand-wine">Teks Galeri Layanan</h4>

                            <x-ui.input
                                label="Judul Galeri Layanan"
                                name="services_title"
                                :value="old('services_title', $galleryContent->services_title)"
                                required
                            />

                            <x-ui.textarea
                                label="Deskripsi Galeri Layanan"
                                name="services_description"
                                rows="4"
                                required
                            >{{ old('services_description', $galleryContent->services_description) }}</x-ui.textarea>
                        </div>
                    @endif

                    <div class="flex justify-end border-t border-stone-200 pt-4">
                        <x-ui.button type="submit">
                            Simpan Teks Galeri
                        </x-ui.button>
                    </div>
                </form>
            </section>

            {{-- Foto katalog --}}
            <section class="mb-8">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-semibold text-stone-900">
                            Foto {{ $typeLabel }} dari Katalog
                        </h3>
                        <p class="mt-1 text-sm text-stone-600">
                            Foto dan informasi di bagian ini mengikuti data katalog.
                            Untuk mengubahnya, buka daftar {{ strtolower($typeLabel) }}.
                        </p>
                    </div>

                    <a
                        href="{{ $catalogRoute }}"
                        class="inline-flex items-center justify-center rounded-xl border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                    >
                        Buka daftar {{ strtolower($typeLabel) }}
                    </a>
                </div>

                @if ($catalogItems->isNotEmpty())
                    <div class="overflow-x-auto rounded-xl border border-stone-200">
                        <table class="min-w-full divide-y divide-stone-200">
                            <thead class="bg-stone-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                                        Foto dan informasi
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                                        Sumber
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-stone-100 bg-white">
                                @foreach ($catalogItems as $item)
                                    <tr>
                                        <td class="px-4 py-4">
                                            <div class="flex min-w-64 items-center gap-3">
                                                <img
                                                    src="{{ $item->image_url }}"
                                                    alt="{{ $item->image_alt }}"
                                                    class="size-20 rounded-lg border border-stone-200 object-cover"
                                                    loading="lazy"
                                                >

                                                <div class="min-w-0">
                                                    <p class="font-semibold text-stone-900">
                                                        {{ $item->title }}
                                                    </p>
                                                    <p class="mt-1 line-clamp-2 text-sm text-stone-600">
                                                        {{ $item->description }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-4">
                                            <span class="inline-flex rounded-full bg-stone-100 px-3 py-1 text-xs font-medium text-stone-600">
                                                Katalog {{ strtolower($typeLabel) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-stone-300 p-8 text-center">
                        <p class="text-sm text-stone-600">
                            Belum ada {{ strtolower($typeLabel) }} aktif di katalog.
                        </p>
                    </div>
                @endif
            </section>

            {{-- Foto tambahan --}}
            <section class="border-t border-stone-100 pt-6">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-semibold text-stone-900">
                            Foto Tambahan Galeri {{ $typeLabel }}
                        </h3>
                        <p class="mt-1 text-sm text-stone-600">
                            Foto tambahan dikelola di sini dan tidak membuat kartu katalog.
                        </p>
                    </div>

                    <a
                        href="{{ route('admin.gallery.photos.create', ['type' => $currentType]) }}"
                        class="inline-flex items-center justify-center rounded-xl bg-brand-red px-4 py-2.5 text-sm font-semibold text-white transition hover:brightness-95"
                    >
                        Tambah Foto
                    </a>
                </div>

                @if ($photos->count())
                    <div class="overflow-x-auto rounded-xl border border-stone-200">
                        <table class="min-w-full divide-y divide-stone-200">
                            <thead class="bg-stone-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                                        Foto
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                                        Urutan
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                                        Status
                                    </th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-stone-600">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-stone-100 bg-white">
                                @foreach ($photos as $photo)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="flex min-w-64 items-center gap-3">
                                                <img
                                                    src="{{ $photo->image_url }}"
                                                    alt="{{ $photo->image_alt }}"
                                                    class="size-16 rounded-lg border border-stone-200 object-cover"
                                                    loading="lazy"
                                                >

                                                <div class="min-w-0">
                                                    <p class="truncate font-semibold text-stone-900">
                                                        {{ $photo->title }}
                                                    </p>
                                                    <p class="mt-1 line-clamp-2 text-sm text-stone-600">
                                                        {{ $photo->description }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-stone-700">
                                            {{ $photo->sort_order }}
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-3">
                                            @if ($photo->is_active)
                                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-600">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap px-4 py-3">
                                            <div class="flex justify-end gap-2">
                                                <a
                                                    href="{{ route('admin.gallery.photos.edit', $photo) }}"
                                                    class="rounded-lg border border-stone-300 px-3 py-2 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    action="{{ route('admin.gallery.photos.destroy', $photo) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Hapus foto ini dari Galeri?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-50"
                                                    >
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $photos->links() }}
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-stone-300 p-8 text-center">
                        <p class="text-sm text-stone-600">
                            Belum ada foto tambahan untuk Galeri {{ $typeLabel }}.
                        </p>
                        <a
                            href="{{ route('admin.gallery.photos.create', ['type' => $currentType]) }}"
                            class="mt-3 inline-flex text-sm font-semibold text-brand-wine underline-offset-4 hover:underline"
                        >
                            Tambahkan foto pertama
                        </a>
                    </div>
                @endif
            </section>
        </section>
    </div>
@endsection