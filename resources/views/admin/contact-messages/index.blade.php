@extends('layouts.app')

@section('breadcrumb', 'Komunikasi / Pesan Masuk')

@section('content')
    <div class="mx-auto max-w-7xl space-y-7">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-brand-red">
                Komunikasi
            </p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-brand-wine sm:text-4xl">
                Pesan Masuk
            </h1>
            <p class="mt-3 text-base leading-7 text-stone-600">
                Pesan yang dikirim pengunjung melalui formulir Kontak website.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-500">Total pesan</p>
                <p class="mt-2 text-3xl font-bold text-brand-wine">{{ $totalMessages }}</p>
            </div>

            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-500">Belum dibaca</p>
                <p class="mt-2 text-3xl font-bold text-brand-red">{{ $unreadMessages }}</p>
            </div>
        </div>

        <section class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            <div class="border-b border-stone-200 px-5 py-5 sm:px-7">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-brand-wine">Daftar Pesan Pengunjung</h2>
                        <p class="mt-1 text-sm text-stone-600">
                            Pesan terbaru ditampilkan lebih dahulu.
                        </p>
                    </div>

                    <a
                        href="{{ route('admin.contact-message-templates.edit') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-brand-wine px-4 py-2.5 text-sm font-semibold text-brand-wine transition hover:bg-brand-cream"
                    >
                        Kelola Template Balasan
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr class="text-left text-xs font-bold uppercase tracking-wider text-stone-500">
                            <th class="px-5 py-4 sm:px-7">Pengirim</th>
                            <th class="px-5 py-4">Subjek dan pesan</th>
                            <th class="px-5 py-4">Tanggal</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-stone-100">
                        @forelse ($messages as $message)
                            <tr class="{{ $message->is_read ? 'bg-white' : 'bg-brand-cream/40' }} align-top">
                                <td class="px-5 py-5 sm:px-7">
                                    <p class="font-semibold text-stone-900">{{ $message->name }}</p>

                                    <a
                                        href="mailto:{{ $message->email }}"
                                        class="mt-1 block break-all text-sm text-stone-600 hover:text-brand-red"
                                    >
                                        {{ $message->email }}
                                    </a>

                                    <a
                                        href="https://wa.me/{{ preg_replace('/\D+/', '', $message->phone) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="mt-1 inline-block text-sm text-brand-red hover:underline"
                                    >
                                        {{ $message->phone }}
                                    </a>
                                </td>

                                <td class="max-w-xl px-5 py-5">
                                    <p class="font-semibold text-stone-900">{{ $message->subject }}</p>
                                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-stone-600">
                                        {{ \Illuminate\Support\Str::limit($message->message, 180) }}
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-5 text-sm text-stone-600">
                                    {{ $message->created_at?->format('d/m/Y') }}
                                    <span class="mt-1 block text-xs text-stone-400">
                                        {{ $message->created_at?->format('H:i') }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-5">
                                    <div class="flex flex-col items-start gap-2">
                                        @if ($message->is_read)
                                            <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                                Sudah dibaca
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                                Belum dibaca
                                            </span>
                                        @endif

                                        @if ($message->replied_at)
                                            <span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">
                                                Sudah dibalas
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-600">
                                                Belum dibalas
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-5 py-5">
                                    <div class="flex flex-col items-start gap-2">
                                        <a
                                            href="{{ route('admin.contact-messages.show', $message) }}"
                                            class="inline-flex rounded-lg bg-brand-wine px-3 py-2 text-sm font-semibold text-white transition hover:bg-brand-dark"
                                        >
                                            Lihat pesan
                                        </a>

                                        @if ($message->is_read)
                                            <form
                                                method="POST"
                                                action="{{ route('admin.contact-messages.unread', $message) }}"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="text-xs font-semibold text-stone-600 underline hover:text-brand-red"
                                                >
                                                    Tandai belum dibaca
                                                </button>
                                            </form>
                                        @endif

                                        <form
                                            method="POST"
                                            action="{{ route('admin.contact-messages.destroy', $message) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus pesan ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="text-xs font-semibold text-red-700 underline hover:text-red-900"
                                            >
                                                Hapus pesan
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-14 text-center sm:px-7">
                                    <p class="font-semibold text-stone-700">Belum ada pesan masuk</p>
                                    <p class="mt-1 text-sm text-stone-500">
                                        Pesan dari formulir Kontak akan tampil di halaman ini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($messages->hasPages())
                <div class="border-t border-stone-200 px-5 py-4 sm:px-7">
                    {{ $messages->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection