@extends('layouts.public')

@section('title', 'Kontak | PT. Lingga Saka Gumi')
@section('meta_description', $contactContent->hero_description)

@section('content')
    @php
        $contactPhone = $contactContent->contact_phone ?: $company['phone'];
        $contactWhatsapp = $contactContent->contact_whatsapp ?: $company['whatsapp'];
        $contactEmail = $contactContent->contact_email ?: $company['email'];
        $contactAddress = $contactContent->contact_address ?: $company['address'];

        $phoneLabel = $contactContent->contact_phone_label ?: 'Telepon / WhatsApp';
        $emailLabel = $contactContent->contact_email_label ?: 'Email';
        $addressLabel = $contactContent->location_address_label ?: 'Alamat Kantor';
        $locationCompanyName = $contactContent->location_company_name ?: $company['name'];
        $locationMapsLabel = $contactContent->location_maps_label ?: 'Buka Google Maps';

        $nameLabel = $contactContent->form_name_label ?: 'Nama Lengkap';
        $emailFieldLabel = $contactContent->form_email_label ?: 'Email';
        $phoneFieldLabel = $contactContent->form_phone_label ?: 'Nomor Telepon';
        $subjectLabel = $contactContent->form_subject_label ?: 'Kategori / Subjek';
        $messageLabel = $contactContent->form_message_label ?: 'Pesan / Rincian Kebutuhan';

        $namePlaceholder = $contactContent->form_name_placeholder ?: 'Masukkan nama lengkap Anda';
        $emailPlaceholder = $contactContent->form_email_placeholder ?: 'Masukkan email Anda';
        $phonePlaceholder = $contactContent->form_phone_placeholder ?: 'Contoh: 08123456789';
        $subjectPlaceholder = $contactContent->form_subject_placeholder ?: 'Pilih subjek pesan';
        $messagePlaceholder = $contactContent->form_message_placeholder ?: 'Tuliskan pesan atau kebutuhan Anda...';

        $subjectOptionsText = $contactContent->form_subject_options
            ?: "Pertanyaan produk\nPertanyaan layanan\nPermintaan penawaran\nKonsultasi\nLainnya";

        $subjectOptions = preg_split('/\r\n|\r|\n/', trim($subjectOptionsText)) ?: [];

        $locationMapsUrl = $contactContent->location_maps_url
            ?: 'https://www.google.com/maps/search/?api=1&query='.urlencode($contactAddress);
    @endphp

    <x-web.header :company="$company" current-page="contact" />

    <main>
        <x-web.hero
            :company="$company"
            content-position="top"
            id="hero-kontak"
            :image="$contactContent->hero_image
                ? asset($contactContent->hero_image)
                : asset('images/tentang_kami/hero_tentangkami.jpg')"
            :image-alt="$contactContent->hero_image_alt ?: 'Tim perusahaan sedang berdiskusi dengan pelanggan'"
            :eyebrow="$contactContent->hero_eyebrow"
            :title-first="$contactContent->hero_title_first"
            :title-second="$contactContent->hero_title_second"
            :description="$contactContent->hero_description"
            :primary-label="$contactContent->hero_primary_label"
            :show-secondary="false"
        />

        {{-- Informasi kontak dan formulir --}}
        <section class="bg-brand-cream text-stone-900">
            <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:px-8 sm:py-20 lg:grid-cols-[0.85fr_1.15fr] lg:gap-14">
                {{-- Informasi kontak --}}
                <div>
                    <p class="text-sm font-bold uppercase tracking-widest text-brand-red">
                        {{ $contactContent->contact_eyebrow }}
                    </p>

                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-brand-wine sm:text-4xl">
                        {{ $contactContent->contact_heading }}
                    </h2>

                    <p class="mt-4 max-w-lg text-base leading-7 text-stone-600">
                        {{ $contactContent->contact_description }}
                    </p>

                    <div class="mt-9 space-y-3">
                        <a
                            href="https://wa.me/{{ preg_replace('/\D+/', '', $contactWhatsapp) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group flex items-center gap-4 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-brand-wine/30 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red"
                        >
                            <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl border border-brand-wine/20 bg-brand-wine/10 text-brand-wine">
                                <svg class="size-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M6.6 10.8c1.2 2.4 3.2 4.4 5.6 5.6l1.9-1.9c.3-.3.7-.4 1.1-.2 1.2.4 2.4.6 3.7.6.6 0 1.1.5 1.1 1.1v3c0 .6-.5 1.1-1.1 1.1C10.1 21.1 2.9 13.9 2.9 5.1 2.9 4.5 3.4 4 4 4h3c.6 0 1.1.5 1.1 1.1 0 1.3.2 2.5.6 3.7.1.4 0 .8-.3 1.1l-1.8 1.9Z"/>
                                </svg>
                            </span>

                            <span class="min-w-0">
                                <span class="block font-semibold text-brand-wine">{{ $phoneLabel }}</span>
                                <span class="mt-1 block break-words text-sm text-stone-700 sm:text-base">{{ $contactPhone }}</span>
                            </span>
                        </a>

                        <a
                            href="mailto:{{ $contactEmail }}"
                            class="group flex items-center gap-4 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-brand-wine/30 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red"
                        >
                            <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl border border-brand-wine/20 bg-brand-wine/10 text-brand-wine">
                                <svg class="size-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M2.5 6.8A2.8 2.8 0 0 1 5.3 4h13.4a2.8 2.8 0 0 1 2.8 2.8v.4l-9.5 6.1-9.5-6.1v-.4Zm0 2.7 8.9 5.7a1.1 1.1 0 0 0 1.2 0l8.9-5.7v7.7a2.8 2.8 0 0 1-2.8 2.8H5.3a2.8 2.8 0 0 1-2.8-2.8V9.5Z"/>
                                </svg>
                            </span>

                            <span class="min-w-0">
                                <span class="block font-semibold text-brand-wine">{{ $emailLabel }}</span>
                                <span class="mt-1 block break-all text-sm text-stone-700 sm:text-base">{{ $contactEmail }}</span>
                            </span>
                        </a>

                        <div class="flex items-center gap-4 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm">
                            <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl border border-brand-wine/20 bg-brand-wine/10 text-brand-wine">
                                <svg class="size-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 2.5a7.5 7.5 0 0 0-7.5 7.5c0 5.5 7.5 11.5 7.5 11.5s7.5-6 7.5-11.5A7.5 7.5 0 0 0 12 2.5Zm0 10.2a2.7 2.7 0 1 1 0-5.4 2.7 2.7 0 0 1 0 5.4Z"/>
                                </svg>
                            </span>

                            <span class="min-w-0">
                                <span class="block font-semibold text-brand-wine">{{ $addressLabel }}</span>
                                <span class="mt-1 block text-sm leading-6 text-stone-700 sm:text-base">{{ $contactAddress }}</span>
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Formulir pesan --}}
                <div class="rounded-3xl border border-stone-200 bg-white p-5 shadow-xl shadow-stone-900/5 sm:p-8 lg:p-10">
                    <span class="inline-flex rounded-full bg-brand-wine/10 px-4 py-2 text-sm font-semibold text-brand-wine">
                        {{ $contactContent->form_badge }}
                    </span>

                    <h2 class="mt-5 text-2xl font-bold leading-tight text-slate-800 sm:text-3xl">
                        {{ $contactContent->form_heading }}
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-stone-600 sm:text-base">
                        {{ $contactContent->form_description }}
                    </p>

                    @if (session('success'))
                        <div class="mt-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                            <p class="font-semibold">Pesan belum terkirim. Periksa kembali isian berikut:</p>
                            <ul class="mt-2 list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        method="POST"
                        action="{{ route('contact.messages.store') }}"
                        id="form-pesan"
                        class="mt-8 space-y-5"
                    >
                        @csrf

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contact-name" class="mb-2 block text-sm font-semibold text-slate-800">
                                    {{ $nameLabel }} <span class="text-brand-red">*</span>
                                </label>
                                <input
                                    id="contact-name"
                                    name="name"
                                    type="text"
                                    autocomplete="name"
                                    value="{{ old('name') }}"
                                    required
                                    placeholder="{{ $namePlaceholder }}"
                                    class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                                >
                            </div>

                            <div>
                                <label for="contact-email" class="mb-2 block text-sm font-semibold text-slate-800">
                                    {{ $emailFieldLabel }} <span class="text-brand-red">*</span>
                                </label>
                                <input
                                    id="contact-email"
                                    name="email"
                                    type="email"
                                    autocomplete="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="{{ $emailPlaceholder }}"
                                    class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                                >
                            </div>

                            <div>
                                <label for="contact-phone" class="mb-2 block text-sm font-semibold text-slate-800">
                                    {{ $phoneFieldLabel }} <span class="text-brand-red">*</span>
                                </label>
                                <input
                                    id="contact-phone"
                                    name="phone"
                                    type="tel"
                                    autocomplete="tel"
                                    value="{{ old('phone') }}"
                                    required
                                    placeholder="{{ $phonePlaceholder }}"
                                    class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                                >
                            </div>

                            <div>
                                <label for="contact-subject" class="mb-2 block text-sm font-semibold text-slate-800">
                                    {{ $subjectLabel }} <span class="text-brand-red">*</span>
                                </label>
                                <select
                                    id="contact-subject"
                                    name="subject"
                                    required
                                    class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-700 shadow-sm outline-none transition focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                                >
                                    <option value="" disabled @selected(old('subject') === null)>
                                        {{ $subjectPlaceholder }}
                                    </option>

                                    @foreach ($subjectOptions as $option)
                                        @php($option = trim($option))
                                        @continue($option === '')

                                        <option value="{{ $option }}" @selected(old('subject') === $option)>
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="contact-message" class="mb-2 block text-sm font-semibold text-slate-800">
                                {{ $messageLabel }} <span class="text-brand-red">*</span>
                            </label>
                            <textarea
                                id="contact-message"
                                name="message"
                                rows="5"
                                required
                                placeholder="{{ $messagePlaceholder }}"
                                class="w-full resize-y rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                            >{{ old('message') }}</textarea>
                        </div>

                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center gap-3 rounded-xl bg-brand-dark px-5 py-4 font-semibold text-white shadow-sm transition hover:bg-brand-wine focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
                        >
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m22 2-7 20-4-9-9-4 20-7ZM22 2 11 13"/>
                            </svg>
                            {{ $contactContent->form_submit_label }}
                        </button>
                    </form>
                </div>
            </div>
        </section>

        {{-- Lokasi kantor --}}
        <section class="bg-white px-5 pb-14 sm:px-8 sm:pb-20">
            <div class="mx-auto max-w-7xl">
                <div class="mb-7">
                    <p class="text-sm font-bold uppercase tracking-widest text-brand-red">
                        {{ $contactContent->location_eyebrow }}
                    </p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-brand-wine sm:text-4xl">
                        {{ $contactContent->location_heading }}
                    </h2>
                    <p class="mt-3 max-w-3xl text-base leading-7 text-stone-600">
                        {{ $contactContent->location_description }}
                    </p>
                </div>

                <div class="grid gap-5 lg:grid-cols-[1.4fr_0.8fr]">
                    <div class="min-h-72 overflow-hidden rounded-3xl border border-stone-200 bg-brand-cream shadow-lg sm:min-h-96">
                        <iframe
                            title="Peta lokasi {{ $locationCompanyName }}"
                            src="https://maps.google.com/maps?q={{ urlencode($contactAddress) }}&output=embed"
                            class="h-72 w-full sm:h-96"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>

                    <div class="flex flex-col justify-between rounded-3xl border border-stone-200 bg-brand-cream p-6 shadow-lg sm:p-8">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wider text-brand-red">
                                {{ $addressLabel }}
                            </p>
                            <h3 class="mt-3 text-2xl font-bold text-brand-wine">
                                {{ $locationCompanyName }}
                            </h3>
                            <p class="mt-4 leading-7 text-stone-700">
                                {{ $contactAddress }}
                            </p>
                        </div>

                        <a
                            href="{{ $locationMapsUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-8 inline-flex w-full items-center justify-center rounded-full border-2 border-brand-red px-5 py-3 text-center font-semibold text-brand-red transition hover:bg-brand-red hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
                        >
                            {{ $locationMapsLabel }}
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <x-web.contact-cta :company="$company" />
    </main>

    <x-web.footer :company="$company" />
@endsection