@extends('layouts.app')

@section('breadcrumb', 'Kontak / '.$sectionTitle)

@section('content')
    @php
    $heroImage = $content->hero_image
        ? asset($content->hero_image)
        : asset('images/tentang_kami/hero_tentangkami.jpg');

    $heroImageAlt = $content->hero_image_alt
        ?: 'Tim perusahaan sedang berdiskusi dengan pelanggan';

    $contactPhone = old('contact_phone', $content->contact_phone ?? $company['phone']);
    $contactWhatsapp = old('contact_whatsapp', $content->contact_whatsapp ?? $company['whatsapp']);
    $contactEmail = old('contact_email', $content->contact_email ?? $company['email']);
    $contactAddress = old('contact_address', $content->contact_address ?? $company['address']);

    $phoneLabel = old('contact_phone_label', $content->contact_phone_label ?? 'Telepon / WhatsApp');
    $emailLabel = old('contact_email_label', $content->contact_email_label ?? 'Email');
    $addressLabel = old('location_address_label', $content->location_address_label ?? 'Alamat Kantor');
    $locationCompanyName = old('location_company_name', $content->location_company_name ?? $company['name']);
    $locationMapsLabel = old('location_maps_label', $content->location_maps_label ?? 'Buka Google Maps');

    $nameLabel = old('form_name_label', $content->form_name_label ?? 'Nama Lengkap');
    $emailFieldLabel = old('form_email_label', $content->form_email_label ?? 'Email');
    $phoneFieldLabel = old('form_phone_label', $content->form_phone_label ?? 'Nomor Telepon');
    $subjectLabel = old('form_subject_label', $content->form_subject_label ?? 'Kategori / Subjek');
    $messageLabel = old('form_message_label', $content->form_message_label ?? 'Pesan / Rincian Kebutuhan');

    $namePlaceholder = old('form_name_placeholder', $content->form_name_placeholder ?? 'Masukkan nama lengkap Anda');
    $emailPlaceholder = old('form_email_placeholder', $content->form_email_placeholder ?? 'Masukkan email Anda');
    $phonePlaceholder = old('form_phone_placeholder', $content->form_phone_placeholder ?? 'Contoh: 08123456789');
    $subjectPlaceholder = old('form_subject_placeholder', $content->form_subject_placeholder ?? 'Pilih subjek pesan');
    $messagePlaceholder = old('form_message_placeholder', $content->form_message_placeholder ?? 'Tuliskan pesan atau kebutuhan Anda...');

    $subjectOptionsText = old(
        'form_subject_options',
        $content->form_subject_options
            ?? "Pertanyaan produk\nPertanyaan layanan\nPermintaan penawaran\nKonsultasi\nLainnya"
    );

    $subjectOptions = preg_split('/\r\n|\r|\n/', trim($subjectOptionsText)) ?: [];

    $locationMapsUrl = old(
        'location_maps_url',
        $content->location_maps_url
            ?? 'https://www.google.com/maps/search/?api=1&query='.urlencode($contactAddress)
    );
@endphp

    <div class="space-y-6">
        <x-admin.page-header
            :title="$sectionTitle"
            description="Kelola bagian ini dan lihat pratinjau konten yang sudah tersimpan."
        />


        @if ($errors->any())
            <div
                class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"
                role="alert"
            >
                Periksa kembali isian yang ditandai, lalu simpan ulang.
            </div>
        @endif

        {{-- Pratinjau section --}}
        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-5 border-b border-stone-100 pb-4">
                <h2 class="text-lg font-bold text-brand-wine">Pratinjau {{ $sectionTitle }}</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Menampilkan konten yang saat ini tersimpan pada website publik.
                </p>
            </div>

            <div class="overflow-hidden rounded-xl border border-stone-200">
                @if ($section === 'hero')
                    <x-web.hero
                        :company="$company"
                        content-position="top"
                        id="preview-hero-kontak"
                        :image="$heroImage"
                        :image-alt="$heroImageAlt"
                        :eyebrow="$content->hero_eyebrow"
                        :title-first="$content->hero_title_first"
                        :title-second="$content->hero_title_second"
                        :description="$content->hero_description"
                        :primary-label="$content->hero_primary_label"
                        :show-secondary="false"
                    />
                @elseif ($section === 'informasi-kontak')
                    <div class="bg-brand-cream p-5 text-stone-900 sm:p-8">
                        <div class="grid gap-6 lg:grid-cols-[0.85fr_1.15fr]">
                            <div>
                                <p class="text-sm font-bold uppercase tracking-widest text-brand-red">
                                    {{ $content->contact_eyebrow }}
                                </p>

                                <h3 class="mt-3 text-2xl font-bold text-brand-wine sm:text-3xl">
                                    {{ $content->contact_heading }}
                                </h3>

                                <p class="mt-3 leading-7 text-stone-600">
                                    {{ $content->contact_description }}
                                </p>

                                <div class="mt-5 space-y-3">
                                    <div class="rounded-xl border border-stone-200 bg-white p-4">
                                        <p class="font-semibold text-brand-wine">{{ $phoneLabel }}</p>
                                        <p class="mt-1 text-sm text-stone-600">{{ $contactPhone }}</p>
                                    </div>

                                    <div class="rounded-xl border border-stone-200 bg-white p-4">
                                        <p class="font-semibold text-brand-wine">{{ $emailLabel }}</p>
                                        <p class="mt-1 break-all text-sm text-stone-600">{{ $contactEmail }}</p>
                                    </div>

                                    <div class="rounded-xl border border-stone-200 bg-white p-4">
                                        <p class="font-semibold text-brand-wine">{{ $addressLabel }}</p>
                                        <p class="mt-1 text-sm leading-6 text-stone-600">{{ $contactAddress }}</p>
                                        <p class="mt-2 text-xs text-stone-500">
                                            Alamat dikelola pada bagian Maps.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-stone-200 bg-white p-5 sm:p-7">
                                <span class="inline-flex rounded-full bg-brand-wine/10 px-4 py-2 text-sm font-semibold text-brand-wine">
                                    {{ $content->form_badge }}
                                </span>

                                <h3 class="mt-4 text-2xl font-bold text-slate-800">
                                    {{ $content->form_heading }}
                                </h3>

                                <p class="mt-2 leading-6 text-stone-600">
                                    {{ $content->form_description }}
                                </p>

                                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                    <div class="rounded-lg border border-stone-200 p-3">
                                        <span class="block text-sm font-medium text-stone-700">{{ $nameLabel }}</span>
                                        <span class="mt-1 block text-xs text-stone-400">{{ $namePlaceholder }}</span>
                                    </div>

                                    <div class="rounded-lg border border-stone-200 p-3">
                                        <span class="block text-sm font-medium text-stone-700">{{ $emailFieldLabel }}</span>
                                        <span class="mt-1 block text-xs text-stone-400">{{ $emailPlaceholder }}</span>
                                    </div>

                                    <div class="rounded-lg border border-stone-200 p-3">
                                        <span class="block text-sm font-medium text-stone-700">{{ $phoneFieldLabel }}</span>
                                        <span class="mt-1 block text-xs text-stone-400">{{ $phonePlaceholder }}</span>
                                    </div>

                                    <div>
                                        <span class="mb-1 block text-sm font-medium text-stone-700">{{ $subjectLabel }}</span>
                                        <select
                                            disabled
                                            class="w-full rounded-lg border border-stone-200 bg-white px-3 py-2.5 text-sm text-stone-500"
                                        >
                                            <option selected>{{ $subjectPlaceholder }}</option>
                                            @foreach ($subjectOptions as $option)
                                                @if (trim($option) !== '')
                                                    <option>{{ trim($option) }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="mt-3 rounded-lg border border-stone-200 p-3">
                                    <span class="block text-sm font-medium text-stone-700">{{ $messageLabel }}</span>
                                    <span class="mt-1 block text-xs text-stone-400">{{ $messagePlaceholder }}</span>
                                </div>

                                <div class="mt-4 rounded-xl bg-brand-dark px-4 py-3 text-center text-sm font-semibold text-white">
                                    {{ $content->form_submit_label }}
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif ($section === 'maps')
                    <div class="bg-white p-5 sm:p-8">
                        <div class="mb-5">
                            <p class="text-sm font-bold uppercase tracking-widest text-brand-red">
                                {{ $content->location_eyebrow }}
                            </p>

                            <h3 class="mt-2 text-2xl font-bold text-brand-wine sm:text-3xl">
                                {{ $content->location_heading }}
                            </h3>

                            <p class="mt-3 leading-7 text-stone-600">
                                {{ $content->location_description }}
                            </p>
                        </div>

                        <div class="grid gap-4 lg:grid-cols-[1.4fr_0.8fr]">
                            <iframe
                                title="Pratinjau peta lokasi {{ $locationCompanyName }}"
                                src="https://maps.google.com/maps?q={{ urlencode($contactAddress) }}&output=embed"
                                class="h-64 w-full rounded-xl border border-stone-200 sm:h-80"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                            ></iframe>

                            <div class="flex flex-col justify-between rounded-xl bg-brand-cream p-5">
                                <div>
                                    <p class="text-sm font-semibold uppercase tracking-wider text-brand-red">
                                        {{ $addressLabel }}
                                    </p>

                                    <h4 class="mt-3 text-xl font-bold text-brand-wine">
                                        {{ $locationCompanyName }}
                                    </h4>

                                    <p class="mt-3 leading-6 text-stone-700">
                                        {{ $contactAddress }}
                                    </p>
                                </div>

                                <a
                                    href="{{ $locationMapsUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-5 rounded-full border-2 border-brand-red px-4 py-3 text-center text-sm font-semibold text-brand-red"
                                >
                                    {{ $locationMapsLabel }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- Form sesuai section yang dipilih --}}
        <form
            action="{{ route('admin.contact.sections.update', ['section' => $section]) }}"
            method="POST"
            enctype="multipart/form-data"
            class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7"
        >
            @csrf
            @method('PUT')

            <div class="mb-6 border-b border-stone-100 pb-4">
                <h2 class="text-xl font-bold text-brand-wine">Form {{ $sectionTitle }}</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Isi atau perbarui informasi, lalu simpan perubahan.
                </p>
            </div>

            @if ($section === 'hero')
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input
                        label="Label kecil"
                        name="hero_eyebrow"
                        :value="old('hero_eyebrow', $content->hero_eyebrow)"
                        required
                    />

                    <x-ui.input
                        label="Teks tombol"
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
                    />

                    <div class="sm:col-span-2">
                        <x-ui.textarea
                            label="Deskripsi Hero"
                            name="hero_description"
                            rows="4"
                            required
                        >{{ old('hero_description', $content->hero_description) }}</x-ui.textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="mb-2 text-sm font-semibold text-stone-800">Foto Hero saat ini</p>
                        <img
                            src="{{ $heroImage }}"
                            alt="{{ $heroImageAlt }}"
                            class="h-52 w-full rounded-xl border border-stone-200 object-cover sm:max-w-2xl"
                        >
                    </div>

                    <div class="sm:col-span-2">
                        <x-ui.file-upload
                            label="Ganti foto Hero"
                            name="hero_image"
                            hint="Kosongkan jika foto tidak ingin diganti. Format JPG, PNG, atau WebP. Maksimal 5 MB."
                        />
                    </div>

                    <div class="sm:col-span-2">
                        <x-ui.input
                            label="Teks alternatif foto"
                            name="hero_image_alt"
                            :value="old('hero_image_alt', $content->hero_image_alt)"
                            hint="Jelaskan isi foto secara singkat."
                            required
                        />
                    </div>
                </div>
            @elseif ($section === 'informasi-kontak')
                <div class="space-y-6">
                    <fieldset class="space-y-5 rounded-2xl border border-stone-200 bg-stone-50/60 p-4 sm:p-6">
                        <legend class="px-2 text-base font-bold text-brand-wine">
                            Pengantar informasi kontak
                        </legend>

                        <x-ui.input
                            label="Label kecil"
                            name="contact_eyebrow"
                            :value="old('contact_eyebrow', $content->contact_eyebrow)"
                            required
                        />

                        <x-ui.input
                            label="Judul informasi kontak"
                            name="contact_heading"
                            :value="old('contact_heading', $content->contact_heading)"
                            required
                        />

                        <x-ui.textarea
                            label="Deskripsi informasi kontak"
                            name="contact_description"
                            rows="3"
                            required
                        >{{ old('contact_description', $content->contact_description) }}</x-ui.textarea>
                    </fieldset>

                    <fieldset class="space-y-5 rounded-2xl border border-stone-200 bg-stone-50/60 p-4 sm:p-6">
                        <legend class="px-2 text-base font-bold text-brand-wine">
                            Telepon dan email
                        </legend>

                        <x-ui.input
                            label="Nomor telepon yang ditampilkan"
                            name="contact_phone"
                            :value="old('contact_phone', $content->contact_phone ?? $company['phone'])"
                            required
                        />

                        <x-ui.input
                            label="Nomor WhatsApp untuk tautan pesan"
                            name="contact_whatsapp"
                            :value="old('contact_whatsapp', $content->contact_whatsapp ?? $company['whatsapp'])"
                            hint="Gunakan angka saja dengan kode negara, tanpa tanda + atau spasi. Contoh: 628123456789."
                            required
                        />

                        <x-ui.input
                            label="Email"
                            name="contact_email"
                            type="email"
                            :value="old('contact_email', $content->contact_email ?? $company['email'])"
                            required
                        />

                        <div class="grid gap-5 border-t border-stone-200 pt-5 sm:grid-cols-2">
                            <x-ui.input
                                label="Judul kartu telepon"
                                name="contact_phone_label"
                                :value="old('contact_phone_label', $content->contact_phone_label ?? 'Telepon / WhatsApp')"
                                required
                            />

                            <x-ui.input
                                label="Judul kartu email"
                                name="contact_email_label"
                                :value="old('contact_email_label', $content->contact_email_label ?? 'Email')"
                                required
                            />
                        </div>
                    </fieldset>

                    <fieldset class="space-y-5 rounded-2xl border border-stone-200 bg-stone-50/60 p-4 sm:p-6">
                        <legend class="px-2 text-base font-bold text-brand-wine">
                            Teks dan kolom formulir WhatsApp
                        </legend>

                        <x-ui.input
                            label="Label kecil formulir"
                            name="form_badge"
                            :value="old('form_badge', $content->form_badge)"
                            required
                        />

                        <x-ui.input
                            label="Judul formulir"
                            name="form_heading"
                            :value="old('form_heading', $content->form_heading)"
                            required
                        />

                        <x-ui.textarea
                            label="Deskripsi formulir"
                            name="form_description"
                            rows="3"
                            required
                        >{{ old('form_description', $content->form_description) }}</x-ui.textarea>

                        <div class="grid gap-5 border-t border-stone-200 pt-5 sm:grid-cols-2">
                            <x-ui.input
                                label="Label kolom nama"
                                name="form_name_label"
                                :value="old('form_name_label', $content->form_name_label ?? 'Nama Lengkap')"
                                required
                            />

                            <x-ui.input
                                label="Placeholder kolom nama"
                                name="form_name_placeholder"
                                :value="old('form_name_placeholder', $content->form_name_placeholder ?? 'Masukkan nama lengkap Anda')"
                                required
                            />

                            <x-ui.input
                                label="Label kolom email"
                                name="form_email_label"
                                :value="old('form_email_label', $content->form_email_label ?? 'Email')"
                                required
                            />

                            <x-ui.input
                                label="Placeholder kolom email"
                                name="form_email_placeholder"
                                :value="old('form_email_placeholder', $content->form_email_placeholder ?? 'Masukkan email Anda')"
                                required
                            />

                            <x-ui.input
                                label="Label kolom telepon"
                                name="form_phone_label"
                                :value="old('form_phone_label', $content->form_phone_label ?? 'Nomor Telepon')"
                                required
                            />

                            <x-ui.input
                                label="Placeholder kolom telepon"
                                name="form_phone_placeholder"
                                :value="old('form_phone_placeholder', $content->form_phone_placeholder ?? 'Contoh: 08123456789')"
                                required
                            />

                            <x-ui.input
                                label="Label kategori/subjek"
                                name="form_subject_label"
                                :value="old('form_subject_label', $content->form_subject_label ?? 'Kategori / Subjek')"
                                required
                            />

                            <x-ui.input
                                label="Placeholder kategori/subjek"
                                name="form_subject_placeholder"
                                :value="old('form_subject_placeholder', $content->form_subject_placeholder ?? 'Pilih subjek pesan')"
                                required
                            />
                        </div>

                        <x-ui.textarea
                            label="Pilihan kategori/subjek"
                            name="form_subject_options"
                            rows="5"
                            hint="Tulis satu pilihan per baris. Pilihan ini akan muncul di dropdown pada halaman publik."
                            required
                        >{{ old('form_subject_options', $content->form_subject_options ?? "Pertanyaan produk\nPertanyaan layanan\nPermintaan penawaran\nKonsultasi\nLainnya") }}</x-ui.textarea>

                        <x-ui.input
                            label="Label kolom pesan"
                            name="form_message_label"
                            :value="old('form_message_label', $content->form_message_label ?? 'Pesan / Rincian Kebutuhan')"
                            required
                        />

                        <x-ui.input
                            label="Placeholder kolom pesan"
                            name="form_message_placeholder"
                            :value="old('form_message_placeholder', $content->form_message_placeholder ?? 'Tuliskan pesan atau kebutuhan Anda...')"
                            required
                        />

                        <div class="border-t border-stone-200 pt-5">
                            <x-ui.input
                                label="Teks tombol kirim"
                                name="form_submit_label"
                                :value="old('form_submit_label', $content->form_submit_label)"
                                required
                            />
                        </div>
                    </fieldset>
                </div>
            @elseif ($section === 'maps')
                <div class="space-y-6">
                    <fieldset class="space-y-5 rounded-2xl border border-stone-200 bg-stone-50/60 p-4 sm:p-6">
                        <legend class="px-2 text-base font-bold text-brand-wine">
                            Pengantar lokasi
                        </legend>

                        <x-ui.input
                            label="Label kecil"
                            name="location_eyebrow"
                            :value="old('location_eyebrow', $content->location_eyebrow)"
                            required
                        />

                        <x-ui.input
                            label="Judul lokasi"
                            name="location_heading"
                            :value="old('location_heading', $content->location_heading)"
                            required
                        />

                        <x-ui.textarea
                            label="Deskripsi lokasi"
                            name="location_description"
                            rows="3"
                            required
                        >{{ old('location_description', $content->location_description) }}</x-ui.textarea>
                    </fieldset>

                    <fieldset class="space-y-5 rounded-2xl border border-stone-200 bg-stone-50/60 p-4 sm:p-6">
                        <legend class="px-2 text-base font-bold text-brand-wine">
                            Informasi kartu lokasi dan peta
                        </legend>

                        <p class="text-sm leading-6 text-stone-600">
                            Informasi di sini juga digunakan pada kartu alamat di bagian Informasi Kontak.
                        </p>

                        <x-ui.input
                            label="Nama perusahaan pada kartu lokasi"
                            name="location_company_name"
                            :value="old('location_company_name', $content->location_company_name ?? $company['name'])"
                            required
                        />

                        <x-ui.input
                            label="Label alamat"
                            name="location_address_label"
                            :value="old('location_address_label', $content->location_address_label ?? 'Alamat Kantor')"
                            required
                        />

                        <x-ui.textarea
                            label="Alamat kantor"
                            name="contact_address"
                            rows="3"
                            required
                        >{{ old('contact_address', $content->contact_address ?? $company['address']) }}</x-ui.textarea>

                        <x-ui.input
                            label="Teks tombol Google Maps"
                            name="location_maps_label"
                            :value="old('location_maps_label', $content->location_maps_label ?? 'Buka Google Maps')"
                            required
                        />

                        <x-ui.input
                            label="Tautan Google Maps"
                            name="location_maps_url"
                            type="url"
                            :value="old('location_maps_url', $content->location_maps_url ?? 'https://www.google.com/maps/search/?api=1&query='.urlencode($contactAddress))"
                            hint="Opsional. Jika dikosongkan, tautan dibuat berdasarkan alamat kantor."
                        />
                    </fieldset>
                </div>
            @endif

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