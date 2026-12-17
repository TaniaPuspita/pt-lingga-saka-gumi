@extends('layouts.app')

@section('breadcrumb', 'Galeri / Hero')

@section('content')
    <div class="space-y-6">
        <x-admin.page-header
            title="Hero Galeri"
            description="Kelola bagian pembuka yang tampil pada halaman publik Galeri."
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
                <h2 class="text-lg font-bold text-brand-wine">Pratinjau Hero</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Pratinjau konten Hero Galeri yang tersimpan saat ini.
                </p>
            </div>

            <div class="overflow-hidden rounded-xl border border-stone-200">
                <x-web.hero
                    :company="$company"
                    content-position="top"
                    id="preview-hero-galeri"
                    :image="$content->hero_image"
                    :image-alt="$content->hero_image_alt"
                    :eyebrow="$content->hero_eyebrow"
                    :title-first="$content->hero_title_first"
                    :title-second="$content->hero_title_second"
                    :description="$content->hero_description"
                    :primary-label="$content->hero_primary_label"
                    :secondary-label="$content->hero_secondary_label"
                    secondary-href="#preview-hero-galeri"
                />
            </div>
        </section>

        <form
            action="{{ route('admin.gallery.hero.update') }}"
            method="POST"
            enctype="multipart/form-data"
            class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7"
        >
            @csrf
            @method('PUT')

            <div class="mb-6 border-b border-stone-100 pb-4">
                <h2 class="text-xl font-bold text-brand-wine">
                    Form Hero Galeri
                </h2>
                <p class="mt-1 text-sm text-stone-600">
                    Isi informasi pembuka yang akan ditampilkan pada halaman publik Galeri.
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
                    label="Judul baris pertama"
                    name="hero_title_first"
                    :value="old('hero_title_first', $content->hero_title_first)"
                    required
                />

                <x-ui.input
                    label="Judul baris kedua"
                    name="hero_title_second"
                    :value="old('hero_title_second', $content->hero_title_second)"
                />

                <x-ui.input
                    label="Teks alternatif foto"
                    name="hero_image_alt"
                    :value="old('hero_image_alt', $content->hero_image_alt)"
                    hint="Jelaskan isi foto secara singkat."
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
                    label="Teks tombol utama"
                    name="hero_primary_label"
                    :value="old('hero_primary_label', $content->hero_primary_label)"
                    required
                />

                <x-ui.input
                    label="Teks tombol kedua"
                    name="hero_secondary_label"
                    :value="old('hero_secondary_label', $content->hero_secondary_label)"
                    required
                />

                <div class="sm:col-span-2">
                    <p class="mb-2 text-sm font-semibold text-stone-800">
                        Foto saat ini
                    </p>

                    <img
                        src="{{ str_starts_with($content->hero_image, 'images/')
                            ? asset($content->hero_image)
                            : asset('storage/'.$content->hero_image) }}"
                        alt="{{ $content->hero_image_alt }}"
                        class="h-48 w-full rounded-xl border border-stone-200 object-cover sm:max-w-md"
                    >
                </div>

                <div class="sm:col-span-2">
                    <x-ui.file-upload
                        label="Ganti foto Hero Galeri"
                        name="hero_image"
                        hint="Kosongkan jika foto tidak ingin diganti. Format JPG, PNG, atau WebP. Maksimal 5 MB."
                    />
                </div>
            </div>

            <div class="mt-7 flex flex-col-reverse gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                >
                    Kembali
                </a>

                <x-ui.button type="submit">
                    Simpan Perubahan
                </x-ui.button>
            </div>
        </form>
    </div>
@endsection