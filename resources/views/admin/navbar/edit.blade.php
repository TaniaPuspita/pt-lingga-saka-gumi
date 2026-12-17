@extends('layouts.app')

@section('breadcrumb', 'Komponen Bersama / Navbar')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">
        <header>
            <p class="text-sm font-semibold uppercase tracking-wider text-brand-red">
                Komponen Bersama
            </p>

            <h1 class="mt-2 text-2xl font-bold text-brand-wine sm:text-3xl">
                Pengaturan Navbar
            </h1>

            <p class="mt-2 max-w-3xl text-sm leading-6 text-stone-600 sm:text-base">
                Atur logo, nama perusahaan, baris pengumuman, dan teks navigasi yang tampil di bagian atas website.
            </p>
        </header>

        {{-- Pratinjau Navbar --}}
        <section class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            <div class="border-b border-stone-200 px-5 py-4 sm:px-6">
                <h2 class="font-bold text-brand-wine">Pratinjau Navbar</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Pratinjau berubah saat isian di bawah diedit. Simpan perubahan agar tampil di website.
                </p>
            </div>

            <div class="bg-stone-100 p-4 sm:p-6">
                <div
                    id="preview-announcement"
                    @class([
                        'bg-[#6B1F1B] px-4 py-3 text-center text-xs font-semibold uppercase tracking-[0.16em] text-white sm:text-sm',
                        'hidden' => ! old('announcement_enabled', $content->announcement_enabled),
                    ])
                >
                    <span id="preview-announcement-text">
                        {{ old('announcement_text', $content->announcement_text) }}
                    </span>
                </div>

                <div class="flex flex-col gap-4 bg-white px-5 py-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-white">
                            @if ($content->logo_path)
                                <img
                                    id="preview-logo"
                                    src="{{ asset('storage/'.$content->logo_path) }}"
                                    alt="{{ old('logo_alt', $content->logo_alt) }}"
                                    class="size-full object-contain"
                                >
                                <div id="preview-logo-fallback" class="hidden">
                                    <x-ui.logo
                                        alt="Logo PT. Lingga Saka Gumi"
                                        class="size-12 rounded-lg bg-white p-1"
                                    />
                                </div>
                            @else
                                <img
                                    id="preview-logo"
                                    src=""
                                    alt="{{ old('logo_alt', $content->logo_alt) }}"
                                    class="hidden size-full object-contain"
                                >
                                <div id="preview-logo-fallback">
                                    <x-ui.logo
                                        alt="Logo PT. Lingga Saka Gumi"
                                        class="size-12 rounded-lg bg-white p-1"
                                    />
                                </div>
                            @endif
                        </div>

                        <span id="preview-company-name" class="font-bold text-stone-900">
                            {{ old('company_name', $content->company_name) }}
                        </span>
                    </div>

                    <nav
                        class="hidden items-center gap-5 text-sm font-medium text-stone-600 lg:flex"
                        aria-label="Pratinjau navigasi"
                    >
                        <span id="preview-home-label">{{ old('home_label', $content->home_label) }}</span>
                        <span id="preview-about-label">{{ old('about_label', $content->about_label) }}</span>
                        <span id="preview-products-label">{{ old('products_label', $content->products_label) }}</span>
                        <span id="preview-gallery-label">{{ old('gallery_label', $content->gallery_label) }}</span>
                        <span id="preview-contact-label">{{ old('contact_label', $content->contact_label) }}</span>
                    </nav>

                    <span
                        id="preview-contact-button"
                        class="inline-flex items-center justify-center rounded-full bg-[#B91C24] px-5 py-3 text-sm font-semibold text-white"
                    >
                        {{ old('contact_button_label', $content->contact_button_label) }}
                    </span>
                </div>
            </div>
        </section>

        <form
            method="POST"
            action="{{ route('admin.navbar.update') }}"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            {{-- Baris pengumuman --}}
            <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="border-b border-stone-200 pb-4">
                    <h2 class="text-lg font-bold text-brand-wine">Baris Pengumuman</h2>
                    <p class="mt-1 text-sm text-stone-600">
                        Baris ini tampil di atas Navbar website.
                    </p>
                </div>

                <div class="mt-5 space-y-4">
                    <label class="flex items-start gap-3">
                        <input
                            id="announcement-enabled"
                            name="announcement_enabled"
                            type="checkbox"
                            value="1"
                            @checked(old('announcement_enabled', $content->announcement_enabled))
                            class="mt-1 size-4 rounded border-stone-300 text-brand-red focus:ring-brand-red"
                        >
                        <span>
                            <span class="block text-sm font-semibold text-stone-800">
                                Tampilkan baris pengumuman
                            </span>
                            <span class="mt-1 block text-sm text-stone-500">
                                Hilangkan centang jika baris ini tidak ingin ditampilkan.
                            </span>
                        </span>
                    </label>

                    <div>
                        <label for="announcement-text" class="mb-2 block text-sm font-semibold text-stone-800">
                            Teks pengumuman <span class="text-brand-red">*</span>
                        </label>
                        <input
                            id="announcement-text"
                            name="announcement_text"
                            type="text"
                            required
                            maxlength="255"
                            value="{{ old('announcement_text', $content->announcement_text) }}"
                            class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                        >
                        @error('announcement_text')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- Identitas Navbar --}}
            <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="border-b border-stone-200 pb-4">
                    <h2 class="text-lg font-bold text-brand-wine">Identitas Navbar</h2>
                    <p class="mt-1 text-sm text-stone-600">
                        Logo Navbar dikelola terpisah dari logo Footer.
                    </p>
                </div>

                <div class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,1fr)_220px]">
                    <div class="space-y-5">
                        <div>
                            <label for="logo" class="mb-2 block text-sm font-semibold text-stone-800">
                                Logo Navbar
                            </label>
                            <input
                                id="logo"
                                name="logo"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="block w-full rounded-xl border border-stone-300 text-sm text-stone-700 file:mr-4 file:border-0 file:bg-[#FFF3EF] file:px-4 file:py-3 file:font-semibold file:text-brand-wine hover:file:bg-[#FBE9E5]"
                            >
                            <p class="mt-2 text-xs leading-5 text-stone-500">
                                Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB. Kosongkan jika tidak ingin mengganti logo.
                            </p>
                            @error('logo')
                                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="logo-alt" class="mb-2 block text-sm font-semibold text-stone-800">
                                Teks alternatif logo <span class="text-brand-red">*</span>
                            </label>
                            <input
                                id="logo-alt"
                                name="logo_alt"
                                type="text"
                                required
                                maxlength="150"
                                value="{{ old('logo_alt', $content->logo_alt) }}"
                                class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                            >
                            @error('logo_alt')
                                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="company-name" class="mb-2 block text-sm font-semibold text-stone-800">
                                Nama perusahaan <span class="text-brand-red">*</span>
                            </label>
                            <input
                                id="company-name"
                                name="company_name"
                                type="text"
                                required
                                maxlength="150"
                                value="{{ old('company_name', $content->company_name) }}"
                                class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                            >
                            @error('company_name')
                                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="rounded-xl border border-dashed border-stone-300 bg-stone-50 p-4">
                        <p class="mb-3 text-sm font-semibold text-stone-700">
                            Pratinjau logo
                        </p>

                        <div class="flex min-h-40 items-center justify-center rounded-lg bg-white p-4">
                            <img
                                id="logo-preview-card"
                                @if ($content->logo_path)
                                    src="{{ asset('storage/'.$content->logo_path) }}"
                                @endif
                                alt="{{ old('logo_alt', $content->logo_alt) }}"
                                @class([
                                    'max-h-32 max-w-full object-contain',
                                    'hidden' => ! $content->logo_path,
                                ])
                            >

                            <div
                                id="logo-preview-card-fallback"
                                @class([
                                    'text-center text-sm text-stone-500',
                                    'hidden' => $content->logo_path,
                                ])
                            >
                                Pilih file logo untuk melihat pratinjau.
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Label menu dan tombol Navbar --}}
            <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="border-b border-stone-200 pb-4">
                    <h2 class="text-lg font-bold text-brand-wine">Label Menu Navigasi</h2>
                    <p class="mt-1 text-sm text-stone-600">
                        Ubah teks menu sesuai kebutuhan. Tautan tetap menuju halaman website yang sesuai.
                    </p>
                </div>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="home-label" class="mb-2 block text-sm font-semibold text-stone-800">
                            Menu Beranda <span class="text-brand-red">*</span>
                        </label>
                        <input
                            id="home-label"
                            name="home_label"
                            type="text"
                            required
                            maxlength="80"
                            value="{{ old('home_label', $content->home_label) }}"
                            class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                        >
                        @error('home_label')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="about-label" class="mb-2 block text-sm font-semibold text-stone-800">
                            Menu Tentang Kami <span class="text-brand-red">*</span>
                        </label>
                        <input
                            id="about-label"
                            name="about_label"
                            type="text"
                            required
                            maxlength="80"
                            value="{{ old('about_label', $content->about_label) }}"
                            class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                        >
                        @error('about_label')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="products-label" class="mb-2 block text-sm font-semibold text-stone-800">
                            Menu Produk &amp; Layanan <span class="text-brand-red">*</span>
                        </label>
                        <input
                            id="products-label"
                            name="products_label"
                            type="text"
                            required
                            maxlength="80"
                            value="{{ old('products_label', $content->products_label) }}"
                            class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                        >
                        @error('products_label')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gallery-label" class="mb-2 block text-sm font-semibold text-stone-800">
                            Menu Galeri <span class="text-brand-red">*</span>
                        </label>
                        <input
                            id="gallery-label"
                            name="gallery_label"
                            type="text"
                            required
                            maxlength="80"
                            value="{{ old('gallery_label', $content->gallery_label) }}"
                            class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                        >
                        @error('gallery_label')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact-label" class="mb-2 block text-sm font-semibold text-stone-800">
                            Menu Kontak <span class="text-brand-red">*</span>
                        </label>
                        <input
                            id="contact-label"
                            name="contact_label"
                            type="text"
                            required
                            maxlength="80"
                            value="{{ old('contact_label', $content->contact_label) }}"
                            class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                        >
                        @error('contact_label')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact-button-label" class="mb-2 block text-sm font-semibold text-stone-800">
                            Teks tombol WhatsApp <span class="text-brand-red">*</span>
                        </label>
                        <input
                            id="contact-button-label"
                            name="contact_button_label"
                            type="text"
                            required
                            maxlength="80"
                            value="{{ old('contact_button_label', $content->contact_button_label) }}"
                            class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                        >
                        @error('contact_button_label')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-brand-red px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-wine focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const announcementEnabled = document.getElementById('announcement-enabled');
            const announcementText = document.getElementById('announcement-text');
            const announcementPreview = document.getElementById('preview-announcement');
            const announcementPreviewText = document.getElementById('preview-announcement-text');

            const companyName = document.getElementById('company-name');
            const companyNamePreview = document.getElementById('preview-company-name');

            const buttonLabel = document.getElementById('contact-button-label');
            const buttonPreview = document.getElementById('preview-contact-button');

            const logoInput = document.getElementById('logo');
            const logoAlt = document.getElementById('logo-alt');
            const logoPreview = document.getElementById('preview-logo');
            const logoFallback = document.getElementById('preview-logo-fallback');
            const logoCardPreview = document.getElementById('logo-preview-card');
            const logoCardFallback = document.getElementById('logo-preview-card-fallback');

            const menuLabelInputs = [
                ['home-label', 'preview-home-label'],
                ['about-label', 'preview-about-label'],
                ['products-label', 'preview-products-label'],
                ['gallery-label', 'preview-gallery-label'],
                ['contact-label', 'preview-contact-label'],
            ];

            announcementEnabled.addEventListener('change', () => {
                announcementPreview.classList.toggle('hidden', !announcementEnabled.checked);
            });

            announcementText.addEventListener('input', () => {
                announcementPreviewText.textContent = announcementText.value;
            });

            companyName.addEventListener('input', () => {
                companyNamePreview.textContent = companyName.value;
            });

            buttonLabel.addEventListener('input', () => {
                buttonPreview.textContent = buttonLabel.value;
            });

            menuLabelInputs.forEach(([inputId, previewId]) => {
                const input = document.getElementById(inputId);
                const preview = document.getElementById(previewId);

                input.addEventListener('input', () => {
                    preview.textContent = input.value;
                });
            });

            logoAlt.addEventListener('input', () => {
                logoPreview.alt = logoAlt.value;
                logoCardPreview.alt = logoAlt.value;
            });

            logoInput.addEventListener('change', (event) => {
                const file = event.target.files?.[0];

                if (!file) {
                    return;
                }

                const previewUrl = URL.createObjectURL(file);

                logoPreview.src = previewUrl;
                logoPreview.classList.remove('hidden');
                logoFallback.classList.add('hidden');

                logoCardPreview.src = previewUrl;
                logoCardPreview.classList.remove('hidden');
                logoCardFallback.classList.add('hidden');
            });
        });
    </script>
@endsection