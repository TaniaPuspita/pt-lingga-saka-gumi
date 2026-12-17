@extends('layouts.app')

@section('breadcrumb', 'Galeri / Foto Galeri / Tambah Foto')

@section('content')
    <div class="space-y-6">
        <x-admin.page-header
            title="Tambah Foto Galeri"
            description="Tambahkan foto khusus untuk Galeri Produk atau Galeri Layanan."
        />

        @if ($errors->any())
            <div
                class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"
                role="alert"
            >
                Periksa kembali isian yang ditandai, lalu simpan ulang.
            </div>
        @endif

        <form
            action="{{ route('admin.gallery.photos.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7"
        >
            @csrf

            <div class="mb-6 border-b border-stone-100 pb-4">
                <h2 class="text-xl font-bold text-brand-wine">
                    Form Foto Galeri
                </h2>
                <p class="mt-1 text-sm text-stone-600">
                    Isi informasi foto yang akan ditampilkan di halaman publik Galeri.
                </p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="type" class="mb-1.5 block text-sm font-medium text-stone-700">
                        Jenis galeri
                    </label>

                    <select
                        id="type"
                        name="type"
                        required
                        class="w-full rounded-xl border border-stone-300 bg-white px-3 py-2.5 text-sm text-stone-800 shadow-sm focus:border-brand-wine focus:outline-none focus:ring-2 focus:ring-brand-wine/20"
                    >
                        <option value="produk" @selected(old('type', $type) === 'produk')>
                            Galeri Produk
                        </option>
                        <option value="layanan" @selected(old('type', $type) === 'layanan')>
                            Galeri Layanan
                        </option>
                    </select>

                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <x-ui.input
                    label="Urutan tampil"
                    name="sort_order"
                    type="number"
                    min="0"
                    :value="old('sort_order', 0)"
                    hint="Foto dengan urutan lebih kecil tampil lebih dahulu."
                />

                <div class="sm:col-span-2">
                    <x-ui.input
                        label="Judul foto"
                        name="title"
                        :value="old('title')"
                        required
                    />
                </div>

                <div class="sm:col-span-2">
                    <x-ui.textarea
                        label="Deskripsi"
                        name="description"
                        rows="4"
                    >{{ old('description') }}</x-ui.textarea>
                </div>

                <div class="sm:col-span-2">
                    <x-ui.file-upload
                        label="Foto Galeri"
                        name="image"
                        required
                        hint="Format JPG, PNG, atau WebP. Maksimal 5 MB."
                    />
                </div>

                <div class="sm:col-span-2">
                    <x-ui.input
                        label="Teks alternatif foto"
                        name="image_alt"
                        :value="old('image_alt')"
                        hint="Jelaskan isi foto secara singkat."
                        required
                    />
                </div>

                <div class="sm:col-span-2">
                    <input type="hidden" name="is_active" value="0">

                    <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', true))
                            class="rounded border-stone-300 text-brand-wine focus:ring-brand-wine"
                        >
                        Tampilkan foto di website
                    </label>
                </div>
            </div>

            <div class="mt-7 flex flex-col-reverse gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('admin.gallery.photos.index', ['type' => $type]) }}"
                    class="inline-flex items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                >
                    Kembali
                </a>

                <x-ui.button type="submit">
                    Tambah Foto
                </x-ui.button>
            </div>
        </form>
    </div>
@endsection