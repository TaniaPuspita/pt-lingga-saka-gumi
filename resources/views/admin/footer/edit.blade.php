@extends('layouts.app')

@section('breadcrumb', 'Komponen Bersama / Footer')

@section('content')
    @php
        $companyName = $contactContent->location_company_name ?? $company['name'];
        $phone = $contactContent->contact_phone ?? $company['phone'];
        $email = $contactContent->contact_email ?? $company['email'];
        $address = $contactContent->contact_address ?? $company['address'];
        $whatsapp = $contactContent->contact_whatsapp ?? $company['whatsapp'];

        $footerLogoUrl = $content->logo_path
            ? asset('storage/'.$content->logo_path)
            : asset('images/logo/lingga saka gumi.jpg');

        $footerLogoAlt = $content->logo_alt ?: $companyName;
    @endphp

    <div class="space-y-6">
        <x-admin.page-header
            title="Footer"
            description="Kelola setiap blok Footer. Nama perusahaan dan informasi kontak mengikuti data pada CMS Kontak."
        />


        @if ($errors->any())
            <div
                class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"
                role="alert"
            >
                Periksa kembali isian yang ditandai, lalu simpan ulang.
            </div>
        @endif

        {{-- Pratinjau Footer --}}
        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-5 border-b border-stone-100 pb-4">
                <h2 class="text-lg font-bold text-brand-wine">Pratinjau Footer</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Data nama dan kontak mengikuti CMS Kontak. Tautan navigasi mengikuti halaman website.
                </p>
            </div>

            <footer class="overflow-hidden rounded-xl bg-brand-dark text-white">
                <div class="grid grid-cols-1 gap-x-8 gap-y-8 px-5 py-8 sm:grid-cols-2 sm:px-8 lg:grid-cols-12">
                    {{-- Blok identitas --}}
                    <div class="lg:col-span-3">
                        <div class="inline-flex items-center gap-3 font-bold">
                            <img
                                src="{{ $footerLogoUrl }}"
                                alt="{{ $footerLogoAlt }}"
                                class="size-10 shrink-0 object-contain"
                            >
                            <span class="text-sm leading-5">{{ $companyName }}</span>
                        </div>

                        <p class="mt-4 max-w-xs text-sm leading-6 text-white/75">
                            {{ $content->company_description }}
                        </p>
                    </div>

                    {{-- Blok navigasi --}}
                    <div class="lg:col-span-2">
                        <h3 class="font-bold">{{ $content->navigation_heading }}</h3>
                        <ul class="mt-4 space-y-2 text-sm text-white/75">
                            <li>Beranda</li>
                            <li>Tentang Kami</li>
                            <li>Produk &amp; Layanan</li>
                            <li>Galeri</li>
                            <li>Kontak</li>
                        </ul>
                    </div>

                    {{-- Blok informasi kontak --}}
                    <div class="lg:col-span-4">
                        <h3 class="font-bold">{{ $content->contact_heading }}</h3>
                        <ul class="mt-4 space-y-3 break-words text-sm leading-6 text-white/75">
                            <li>{{ $content->contact_phone_label }}: {{ $phone }}</li>
                            <li>{{ $content->contact_email_label }}: {{ $email }}</li>
                            <li>{{ $address }}</li>
                        </ul>
                    </div>

                    {{-- Blok ajakan WhatsApp --}}
                    <div class="lg:col-span-3">
                        <h3 class="font-bold">{{ $content->action_heading }}</h3>
                        <p class="mt-4 text-sm leading-6 text-white/75">
                            {{ $content->action_description }}
                        </p>
                        <span class="mt-4 inline-flex rounded-full bg-white px-4 py-2.5 text-sm font-bold text-brand-dark">
                            {{ $content->action_button_label }}
                        </span>
                    </div>
                </div>

                {{-- Hak cipta --}}
                <div class="border-t border-white/20 px-5 py-4 text-center text-xs text-white/70">
                    © {{ now()->year }} {{ $companyName }}. {{ $content->copyright_text }}
                </div>
            </footer>
        </section>

        {{-- Form edit Footer --}}
        <form
            action="{{ route('admin.footer.update') }}"
            method="POST"
            enctype="multipart/form-data"
            class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7"
        >
            @csrf
            @method('PUT')

            <div class="mb-6 border-b border-stone-100 pb-4">
                <h2 class="text-xl font-bold text-brand-wine">Form Konten Footer</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Setiap kelompok isian mengikuti blok yang tampil pada pratinjau Footer.
                </p>
            </div>

            <div class="space-y-6">
                {{-- Form blok identitas --}}
                <fieldset class="space-y-5 rounded-2xl border border-stone-200 bg-stone-50/60 p-4 sm:p-6">
                    <legend class="px-2 text-base font-bold text-brand-wine">
                        Identitas perusahaan
                    </legend>

                    <div>
                        <p class="mb-2 text-sm font-semibold text-stone-800">Logo Footer saat ini</p>
                        <div class="flex min-h-24 items-center rounded-xl border border-stone-200 bg-white p-4">
                            <img
                                src="{{ $footerLogoUrl }}"
                                alt="{{ $footerLogoAlt }}"
                                class="max-h-20 max-w-48 object-contain"
                            >
                        </div>
                    </div>

                    <x-ui.file-upload
                        label="Ganti logo Footer"
                        name="logo"
                        hint="Opsional. Format JPG, PNG, atau WebP. Maksimal 5 MB. Logo ini hanya digunakan di Footer."
                    />

                    <x-ui.input
                        label="Teks alternatif logo"
                        name="logo_alt"
                        :value="old('logo_alt', $content->logo_alt ?? $companyName)"
                        hint="Jelaskan logo secara singkat. Wajib diisi jika mengunggah logo baru."
                    />

                    <p class="rounded-xl border border-stone-200 bg-white p-4 text-sm leading-6 text-stone-600">
                        Nama perusahaan pada Footer mengikuti data di CMS Kontak dan tidak perlu diisi ulang di sini.
                    </p>

                    <x-ui.textarea
                        label="Deskripsi perusahaan"
                        name="company_description"
                        rows="3"
                        hint="Teks yang tampil di bawah logo dan nama perusahaan."
                        required
                    >{{ old('company_description', $content->company_description) }}</x-ui.textarea>
                </fieldset>

                {{-- Form blok navigasi --}}
                <fieldset class="space-y-5 rounded-2xl border border-stone-200 bg-stone-50/60 p-4 sm:p-6">
                    <legend class="px-2 text-base font-bold text-brand-wine">
                        Navigasi
                    </legend>

                    <x-ui.input
                        label="Judul blok navigasi"
                        name="navigation_heading"
                        :value="old('navigation_heading', $content->navigation_heading)"
                        required
                    />

                    <div class="rounded-xl border border-stone-200 bg-white p-4">
                        <p class="text-sm font-semibold text-stone-800">Tautan navigasi</p>
                        <p class="mt-1 text-sm leading-6 text-stone-600">
                            Beranda, Tentang Kami, Produk &amp; Layanan, Galeri, dan Kontak mengikuti struktur website.
                        </p>
                    </div>
                </fieldset>

                {{-- Form blok kontak --}}
                <fieldset class="space-y-5 rounded-2xl border border-stone-200 bg-stone-50/60 p-4 sm:p-6">
                    <legend class="px-2 text-base font-bold text-brand-wine">
                        Informasi kontak
                    </legend>

                    <p class="text-sm leading-6 text-stone-600">
                        Nomor telepon, email, dan alamat mengikuti CMS Kontak. Atur datanya di bagian Kontak agar nilainya tetap konsisten.
                    </p>

                    <x-ui.input
                        label="Judul blok kontak"
                        name="contact_heading"
                        :value="old('contact_heading', $content->contact_heading)"
                        required
                    />

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-ui.input
                            label="Label nomor telepon"
                            name="contact_phone_label"
                            :value="old('contact_phone_label', $content->contact_phone_label)"
                            required
                        />

                        <x-ui.input
                            label="Label email"
                            name="contact_email_label"
                            :value="old('contact_email_label', $content->contact_email_label)"
                            required
                        />
                    </div>
                </fieldset>

                {{-- Form blok ajakan WhatsApp --}}
                <fieldset class="space-y-5 rounded-2xl border border-stone-200 bg-stone-50/60 p-4 sm:p-6">
                    <legend class="px-2 text-base font-bold text-brand-wine">
                        Ajakan WhatsApp
                    </legend>

                    <x-ui.input
                        label="Judul blok ajakan"
                        name="action_heading"
                        :value="old('action_heading', $content->action_heading)"
                        required
                    />

                    <x-ui.textarea
                        label="Deskripsi ajakan"
                        name="action_description"
                        rows="3"
                        required
                    >{{ old('action_description', $content->action_description) }}</x-ui.textarea>

                    <x-ui.input
                        label="Teks tombol WhatsApp"
                        name="action_button_label"
                        :value="old('action_button_label', $content->action_button_label)"
                        required
                    />

                    <p class="rounded-xl border border-stone-200 bg-white p-4 text-sm leading-6 text-stone-600">
                        Tombol menggunakan nomor WhatsApp yang dikelola di CMS Kontak.
                    </p>
                </fieldset>

                {{-- Form hak cipta --}}
                <fieldset class="space-y-5 rounded-2xl border border-stone-200 bg-stone-50/60 p-4 sm:p-6">
                    <legend class="px-2 text-base font-bold text-brand-wine">
                        Hak cipta
                    </legend>

                    <x-ui.input
                        label="Teks hak cipta"
                        name="copyright_text"
                        :value="old('copyright_text', $content->copyright_text)"
                        hint="Contoh: Hak cipta dilindungi."
                        required
                    />
                </fieldset>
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