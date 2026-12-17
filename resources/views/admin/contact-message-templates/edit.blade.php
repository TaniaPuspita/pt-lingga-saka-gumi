@extends('layouts.app')

@section('breadcrumb', 'Komunikasi / Template Balasan WhatsApp')

@section('content')
    @php
        $openBrace = chr(123).chr(123);
        $closeBrace = chr(125).chr(125);

        $placeholders = [
            $openBrace.'nama'.$closeBrace => 'Nama pengirim',
            $openBrace.'email'.$closeBrace => 'Email pengirim',
            $openBrace.'telepon'.$closeBrace => 'Nomor telepon',
            $openBrace.'subjek'.$closeBrace => 'Subjek pesan',
            $openBrace.'pesan'.$closeBrace => 'Isi pesan',
        ];
    @endphp

    <div class="mx-auto max-w-7xl space-y-7">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-brand-red">
                Komunikasi
            </p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-brand-wine sm:text-4xl">
                Template Balasan WhatsApp
            </h1>
            <p class="mt-3 max-w-3xl text-base leading-7 text-stone-600">
                Atur satu template yang akan otomatis digunakan sebagai draf balasan untuk pesan masuk.
                Admin tetap dapat mengubah balasan sebelum mengirimnya.
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('admin.contact-message-templates.update') }}"
            class="grid gap-6 lg:grid-cols-[minmax(0,1.5fr)_minmax(280px,0.7fr)]"
        >
            @csrf
            @method('PUT')

            <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="border-b border-stone-200 pb-5">
                    <h2 class="text-xl font-bold text-brand-wine">Edit Template Balasan</h2>
                    <p class="mt-1 text-sm text-stone-600">
                        Perubahan template berlaku untuk draf balasan yang disiapkan setelah ini.
                    </p>
                </div>

                <div class="mt-6 space-y-5">
                    <div>
                        <label for="template-name" class="mb-2 block text-sm font-semibold text-stone-800">
                            Nama template <span class="text-brand-red">*</span>
                        </label>
                        <input
                            id="template-name"
                            name="name"
                            type="text"
                            required
                            maxlength="120"
                            value="{{ old('name', $template->name) }}"
                            class="w-full rounded-xl border border-stone-300 px-4 py-3 text-sm text-stone-900 shadow-sm outline-none focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                        >
                        @error('name')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="template-body" class="mb-2 block text-sm font-semibold text-stone-800">
                            Isi template <span class="text-brand-red">*</span>
                        </label>
                        <textarea
                            id="template-body"
                            name="body"
                            rows="15"
                            required
                            maxlength="10000"
                            class="w-full resize-y rounded-xl border border-stone-300 px-4 py-3 text-sm leading-6 text-stone-900 shadow-sm outline-none focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                        >{{ old('body', $template->body) }}</textarea>

                        @error('body')
                            <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs leading-5 text-stone-500">
                            Placeholder akan diganti dengan informasi dari pesan yang sedang dibalas.
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-3 border-t border-stone-200 pt-5 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route('admin.contact-messages.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                    >
                        Kembali ke Pesan Masuk
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-brand-red px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-wine"
                    >
                        Simpan Template
                    </button>
                </div>
            </section>

            <aside class="space-y-6">
                <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
                    <h2 class="text-lg font-bold text-brand-wine">Data otomatis dari pesan</h2>
                    <p class="mt-2 text-sm leading-6 text-stone-600">
                        Klik placeholder untuk menyisipkannya pada posisi kursor di isi template.
                    </p>

                    <div class="mt-5 grid gap-2">
                        @foreach ($placeholders as $placeholder => $description)
                            <button
                                type="button"
                                class="placeholder-button flex flex-col items-start rounded-xl border border-brand-red/30 px-4 py-3 text-left transition hover:bg-brand-cream"
                                data-placeholder="{{ $placeholder }}"
                            >
                                <span class="font-semibold text-brand-wine">{{ $description }}</span>
                                <code class="mt-1 text-xs text-brand-red">{{ $placeholder }}</code>
                            </button>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6">
                    <h2 class="text-lg font-bold text-brand-wine">Pratinjau template</h2>
                    <p class="mt-2 text-sm text-stone-600">
                        Contoh penggantian placeholder dengan data pesan.
                    </p>
                    <div
                        id="template-preview"
                        class="mt-4 whitespace-pre-line rounded-xl bg-stone-50 p-4 text-sm leading-6 text-stone-700"
                    ></div>
                </section>
            </aside>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const textarea = document.getElementById('template-body');
            const preview = document.getElementById('template-preview');

            if (!textarea || !preview) {
                return;
            }

            const openBrace = String.fromCharCode(123, 123);
            const closeBrace = String.fromCharCode(125, 125);

            const sampleValues = {
                [openBrace + 'nama' + closeBrace]: 'Ibu/Bapak Andi',
                [openBrace + 'email' + closeBrace]: 'andi@email.com',
                [openBrace + 'telepon' + closeBrace]: '081234567890',
                [openBrace + 'subjek' + closeBrace]: 'Permintaan penawaran',
                [openBrace + 'pesan' + closeBrace]: 'Saya ingin meminta informasi mengenai produk.',
            };

            const updatePreview = () => {
                let text = textarea.value;

                for (const [placeholder, value] of Object.entries(sampleValues)) {
                    text = text.split(placeholder).join(value);
                }

                preview.textContent = text;
            };

            document.querySelectorAll('.placeholder-button').forEach((button) => {
                button.addEventListener('click', () => {
                    const placeholder = button.dataset.placeholder;
                    const start = textarea.selectionStart;
                    const end = textarea.selectionEnd;

                    textarea.setRangeText(placeholder, start, end, 'end');
                    textarea.focus();
                    updatePreview();
                });
            });

            textarea.addEventListener('input', updatePreview);
            updatePreview();
        });
    </script>
@endsection