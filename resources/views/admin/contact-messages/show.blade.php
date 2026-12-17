@extends('layouts.app')

@section('breadcrumb', 'Komunikasi / Pesan Masuk / Detail')

@section('content')
    @php
        $openBrace = chr(123).chr(123);
        $closeBrace = chr(125).chr(125);

        $whatsappNumber = preg_replace('/\D+/', '', $contactMessage->phone);

        $renderedTemplate = strtr($template->body, [
            $openBrace.'nama'.$closeBrace => $contactMessage->name,
            $openBrace.'email'.$closeBrace => $contactMessage->email,
            $openBrace.'telepon'.$closeBrace => $contactMessage->phone,
            $openBrace.'subjek'.$closeBrace => $contactMessage->subject,
            $openBrace.'pesan'.$closeBrace => $contactMessage->message,
        ]);

        $replyText = old(
            'reply_message',
            $contactMessage->reply_message ?: $renderedTemplate
        );

        $whatsappUrl = 'https://wa.me/'.$whatsappNumber.'?text='.urlencode($replyText);
    @endphp

    <div class="mx-auto max-w-5xl space-y-6">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-brand-red">
                Komunikasi
            </p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-brand-wine sm:text-4xl">
                Detail Pesan
            </h1>
            <p class="mt-2 text-stone-600">
                Lihat pesan pengunjung dan siapkan balasan melalui WhatsApp.
            </p>
        </div>

        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-stone-200 pb-5">
                <div>
                    <p class="text-sm text-stone-500">
                        {{ $contactMessage->created_at?->format('d M Y, H:i') }}
                    </p>
                    <h2 class="mt-1 text-2xl font-bold text-brand-wine">
                        {{ $contactMessage->subject }}
                    </h2>
                </div>

                <div class="flex flex-wrap gap-2">
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                        Sudah dibaca
                    </span>

                    @if ($contactMessage->replied_at)
                        <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">
                            Sudah dibalas
                        </span>
                    @else
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                            Belum dibalas
                        </span>
                    @endif
                </div>
            </div>

            <dl class="mt-5 grid gap-4 sm:grid-cols-3">
                <div>
                    <dt class="text-sm text-stone-500">Nama pengirim</dt>
                    <dd class="mt-1 font-semibold text-stone-900">
                        {{ $contactMessage->name }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-stone-500">Email</dt>
                    <dd class="mt-1 break-all font-semibold text-stone-900">
                        <a href="mailto:{{ $contactMessage->email }}" class="hover:text-brand-red">
                            {{ $contactMessage->email }}
                        </a>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-stone-500">Nomor WhatsApp</dt>
                    <dd class="mt-1 font-semibold text-stone-900">
                        {{ $contactMessage->phone }}
                    </dd>
                </div>
            </dl>

            <div class="mt-6 border-t border-stone-200 pt-5">
                <h3 class="text-sm font-semibold text-stone-700">Isi pesan</h3>
                <p class="mt-2 whitespace-pre-line rounded-xl bg-stone-50 p-4 leading-7 text-stone-800">{{ $contactMessage->message }}</p>
            </div>
        </section>

        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-xl font-bold text-brand-wine">
                        Balasan WhatsApp
                    </h2>
                    <p class="mt-1 text-sm text-stone-600">
                        Draf diisi dari template “{{ $template->name }}” dan bisa diedit untuk pesan ini.
                    </p>
                </div>

                <a
                    href="{{ route('admin.contact-message-templates.edit') }}"
                    class="text-sm font-semibold text-brand-wine underline decoration-brand-red/50 underline-offset-4 hover:text-brand-red"
                >
                    Edit template
                </a>
            </div>

            <div class="mt-5 rounded-lg border border-stone-200 bg-stone-50 px-4 py-3">
                <p class="text-sm leading-6 text-stone-600">
                    Edit balasan jika diperlukan, lalu pilih <strong>Simpan Balasan</strong>.
                    Setelah itu, buka WhatsApp dan kirim pesannya. Kembali ke halaman ini
                    untuk menandai pesan sudah dibalas.
                </p>
                <p class="mt-2 text-xs text-stone-500">
                    Menyimpan draf belum mengirim pesan ke WhatsApp.
                </p>
            </div>

            <form
                method="POST"
                action="{{ route('admin.contact-messages.reply', $contactMessage) }}"
                class="mt-5"
            >
                @csrf
                @method('PUT')

                <div>
                    <label for="reply-message" class="mb-2 block text-sm font-semibold text-stone-800">
                        Teks balasan <span class="text-brand-red">*</span>
                    </label>

                    <textarea
                        id="reply-message"
                        name="reply_message"
                        rows="9"
                        required
                        maxlength="5000"
                        class="w-full resize-y rounded-xl border border-stone-300 px-4 py-3 text-sm leading-6 text-stone-900 shadow-sm outline-none transition focus:border-brand-red focus:ring-4 focus:ring-brand-red/10"
                    >{{ $replyText }}</textarea>

                    @error('reply_message')
                        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4 flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
                    <a
                        href="{{ route('admin.contact-messages.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                    >
                        Kembali ke Pesan Masuk
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-brand-red px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-wine focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
                    >
                        Simpan Balasan
                    </button>
                </div>
            </form>

            <a
                id="whatsapp-reply-link"
                href="{{ $whatsappUrl }}"
                data-phone="{{ $whatsappNumber }}"
                target="_blank"
                rel="noopener noreferrer"
                class="mt-3 inline-flex w-full items-center justify-center rounded-xl bg-green-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2"
            >
                Buka WhatsApp dengan Teks Balasan
            </a>

            @if ($contactMessage->replied_at)
                <p class="mt-4 text-sm text-green-800">
                    Sudah dibalas pada
                    <span class="font-semibold">{{ $contactMessage->replied_at->format('d/m/Y, H:i') }}</span>.
                </p>
            @else
                <form
                    method="POST"
                    action="{{ route('admin.contact-messages.replied', $contactMessage) }}"
                    class="mt-3"
                    onsubmit="return confirm('Pastikan balasan sudah dikirim melalui WhatsApp. Tandai pesan ini sudah dibalas?')"
                >
                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
                    >
                        Tandai Sudah Dibalas
                    </button>
                </form>
            @endif
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const replyField = document.getElementById('reply-message');
            const whatsappLink = document.getElementById('whatsapp-reply-link');

            if (!replyField || !whatsappLink) {
                return;
            }

            replyField.addEventListener('input', () => {
                const phone = whatsappLink.dataset.phone;
                const text = encodeURIComponent(replyField.value);

                whatsappLink.href = `https://wa.me/${phone}?text=${text}`;
            });
        });
    </script>
@endsection