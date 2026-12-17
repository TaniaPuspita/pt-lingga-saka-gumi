@extends('layouts.app')

@section('breadcrumb', 'Beranda / Produk / Kelola Kartu')

@section('content')
    <div class="mx-auto max-w-7xl">
        <x-admin.page-header
            title="Kartu Produk Beranda"
            description="Tambah, ubah, dan hapus kartu produk yang tampil di section Produk halaman Beranda."
            :action-href="route('admin.beranda.products.create')"
            action-label="Tambah Kartu Produk"
        />

        <div class="-mt-4 mb-6">
            <a
                href="{{ route('admin.beranda.sections.edit', ['section' => 'produk']) }}"
                class="inline-flex items-center gap-2 text-sm font-semibold text-brand-wine transition hover:text-brand-red"
            >
                <span aria-hidden="true">←</span>
                Kembali ke pengaturan pengantar Produk
            </a>
        </div>

        @if ($products->isEmpty())
            <section class="rounded-2xl border border-dashed border-stone-300 bg-white p-8 text-center sm:p-12">
                <h2 class="text-lg font-bold text-brand-wine">
                    Belum ada kartu produk
                </h2>

                <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-stone-600">
                    Tambahkan kartu produk pertama. Kartu yang aktif akan ditampilkan di Beranda.
                </p>

                <a
                    href="{{ route('admin.beranda.products.create') }}"
                    class="mt-5 inline-flex items-center justify-center rounded-lg bg-brand-red px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-dark"
                >
                    Tambah Kartu Produk
                </a>
            </section>
        @else
            <div class="mb-3 text-sm text-stone-600">
                Total kartu produk:
                <span class="font-semibold text-stone-800">{{ $products->total() }}</span>
            </div>

            <x-admin.table :headers="['Foto', 'Nama Produk', 'Urutan', 'Status', 'Aksi']">
                @foreach ($products as $product)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3">
                            <img
                                src="{{ $product->image_url }}"
                                alt="{{ $product->image_alt }}"
                                class="size-16 rounded-lg object-cover"
                                loading="lazy"
                            >
                        </td>

                        <td class="min-w-48 px-4 py-3">
                            <p class="font-semibold text-stone-900">
                                {{ $product->title }}
                            </p>
                            <p class="mt-1 line-clamp-2 max-w-md text-xs leading-5 text-stone-600">
                                {{ $product->description }}
                            </p>
                        </td>

                        <td class="whitespace-nowrap px-4 py-3 text-stone-700">
                            {{ $product->sort_order }}
                        </td>

                        <td class="whitespace-nowrap px-4 py-3">
                            @if ($product->is_active)
                                <x-ui.badge color="green">Aktif</x-ui.badge>
                            @else
                                <x-ui.badge color="stone">Nonaktif</x-ui.badge>
                            @endif
                        </td>

                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <a
                                    href="{{ route('admin.beranda.products.edit', ['product' => $product]) }}"
                                    class="inline-flex items-center justify-center rounded-lg border border-stone-300 px-3 py-2 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                                >
                                    Edit
                                </a>

                                <x-ui.confirm-delete
                                    :action="route('admin.beranda.products.destroy', ['product' => $product])"
                                    button-label="Hapus"
                                />
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-admin.table>

            <div class="mt-5">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection