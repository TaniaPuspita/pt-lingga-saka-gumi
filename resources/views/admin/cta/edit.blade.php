@extends('layouts.app')

@section('breadcrumb', 'Komponen Bersama / CTA')

@section('content')
    <div class="space-y-6">
        <x-admin.page-header
            title="Call to Action (CTA)"
            description="Kelola ajakan menghubungi perusahaan yang tampil di beberapa halaman website."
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
                <h2 class="text-lg font-bold text-brand-wine">Pratinjau CTA</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Pratinjau menunjukkan judul, deskripsi, dan teks tombol CTA yang tersimpan.
                </p>
            </div>

            <div class="rounded-2xl bg-stone-50 p-4 sm:p-6">
                <div class="mx-auto flex max-w-7xl flex-col gap-5 rounded-2xl bg-gradient-to-r from-brand-dark to-brand-red px-5 py-7 text-white sm:flex-row sm:items-center sm:justify-between sm:px-8 sm:py-8">
                    <div class="max-w-2xl">
                        <h3 class="text-xl font-bold sm:text-2xl">
                            {{ $content->heading }}
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-white/85">
                            {{ $content->description }}
                        </p>
                    </div>

                    <span class="inline-flex w-full shrink-0 items-center justify-center rounded-full bg-white px-5 py-3 text-sm font-bold text-brand-dark sm:w-auto">
                        {{ $content->button_label }}
                    </span>
                </div>
            </div>
        </section>

        <form
            action="{{ route('admin.cta.update') }}"
            method="POST"
            class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7"
        >
            @csrf
            @method('PUT')

            <div class="mb-6 border-b border-stone-100 pb-4">
                <h2 class="text-xl font-bold text-brand-wine">Form Konten CTA</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Tautan tombol menggunakan nomor WhatsApp yang dikelola di CMS Kontak.
                </p>
            </div>

            <div class="space-y-5">
                <x-ui.input
                    label="Judul CTA"
                    name="heading"
                    :value="old('heading', $content->heading)"
                    required
                />

                <x-ui.textarea
                    label="Deskripsi CTA"
                    name="description"
                    rows="3"
                    required
                >{{ old('description', $content->description) }}</x-ui.textarea>

                <x-ui.input
                    label="Teks tombol"
                    name="button_label"
                    :value="old('button_label', $content->button_label)"
                    required
                />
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