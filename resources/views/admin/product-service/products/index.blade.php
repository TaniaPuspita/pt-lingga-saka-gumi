@extends('layouts.app')

@section('breadcrumb', 'Produk & Layanan / Kategori Produk')

@section('content')
    <div class="space-y-6">
        <x-admin.page-header
            title="Kategori Produk"
            description="Atur tampilan bagian produk, pengantar kategori, dan kartu produk di halaman publik."
        />

        {{-- Pratinjau section Produk pada halaman publik --}}
        <section class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            <div class="border-b border-stone-100 px-5 py-5 sm:px-7">
                <h2 class="text-xl font-bold text-brand-wine">
                    Pratinjau Kategori Produk
                </h2>

                <p class="mt-1 text-sm text-stone-600">
                    Menampilkan pengantar dan kartu produk aktif seperti di halaman publik.
                </p>
            </div>

            <div class="bg-brand-cream px-5 py-8 text-stone-900 sm:px-8 sm:py-10">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-red sm:text-sm">
                        {{ $content->products_eyebrow }}
                    </p>

                    <h3 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">
                        {{ $content->products_title }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-stone-600 sm:text-base">
                        {{ $content->products_description }}
                    </p>
                </div>

                <div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                    @forelse ($previewProducts as $product)
                        <x-web.product-card
                            :image="$product->image_path"
                            :alt="$product->image_alt"
                            :title="$product->title"
                            :description="$product->description"
                            :href="route('products.show', ['slug' => $product->slug])"
                        />
                    @empty
                        <p class="col-span-full rounded-xl bg-white p-6 text-center text-sm text-stone-600">
                            Belum ada kategori produk aktif untuk ditampilkan.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Form pengantar Produk --}}
        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-6 border-b border-stone-100 pb-4">
                <h2 class="text-xl font-bold text-brand-wine">
                    Pengantar Produk
                </h2>

                <p class="mt-1 text-sm text-stone-600">
                    Perubahan di sini hanya mengatur label, judul, dan deskripsi section Produk.
                </p>
            </div>

            <form
                action="{{ route('admin.product-service.sections.update', ['section' => 'produk']) }}"
                method="POST"
                class="space-y-5"
            >
                @csrf
                @method('PUT')

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input
                        label="Label kecil"
                        name="products_eyebrow"
                        :value="old('products_eyebrow', $content->products_eyebrow)"
                        required
                    />

                    <x-ui.input
                        label="Judul bagian"
                        name="products_title"
                        :value="old('products_title', $content->products_title)"
                        required
                    />

                    <div class="sm:col-span-2">
                        <x-ui.textarea
                            label="Deskripsi"
                            name="products_description"
                            rows="3"
                            required
                        >{{ old('products_description', $content->products_description) }}</x-ui.textarea>
                    </div>
                </div>

                <div class="flex justify-end border-t border-stone-100 pt-5">
                    <x-ui.button type="submit">
                        Simpan Pengantar Produk
                    </x-ui.button>
                </div>
            </form>
        </section>

        {{-- Daftar CRUD kartu Produk --}}
        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-5 flex flex-col gap-4 border-b border-stone-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-brand-wine">
                        Kartu Produk
                    </h2>

                    <p class="mt-1 text-sm text-stone-600">
                        Tambah, ubah, atau hapus kategori produk yang tampil di halaman publik.
                    </p>
                </div>

                <a
                    href="{{ route('admin.product-service.products.create') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-brand-red px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
                >
                    Tambah Kartu Produk
                </a>
            </div>

            <p class="mb-4 text-sm text-stone-600">
                Jumlah kartu:
                <span class="font-semibold text-stone-900">{{ $products->total() }}</span>
            </p>

            <x-admin.table :headers="['Foto & Produk', 'Urutan', 'Status', 'Aksi']">
                @forelse ($products as $product)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex min-w-64 items-center gap-3">
                                <img
                                    src="{{ $product->image_url }}"
                                    alt="{{ $product->image_alt }}"
                                    class="size-14 shrink-0 rounded-lg object-cover"
                                    loading="lazy"
                                >

                                <div class="min-w-0">
                                    <p class="font-semibold text-stone-900">
                                        {{ $product->title }}
                                    </p>

                                    <p class="mt-1 line-clamp-2 max-w-xl text-sm text-stone-600">
                                        {{ $product->description }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <td class="whitespace-nowrap px-4 py-3 text-sm text-stone-700">
                            {{ $product->sort_order }}
                        </td>

                        <td class="whitespace-nowrap px-4 py-3">
                            @if ($product->is_active)
                                <x-ui.badge variant="success">Aktif</x-ui.badge>
                            @else
                                <x-ui.badge variant="neutral">Nonaktif</x-ui.badge>
                            @endif
                        </td>

                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a
                                    href="{{ route('admin.product-service.products.edit', ['product' => $product]) }}"
                                    class="inline-flex items-center justify-center rounded-lg border border-stone-300 px-3 py-2 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                                >
                                    Edit
                                </a>

                                <x-ui.confirm-delete
                                    :action="route('admin.product-service.products.destroy', ['product' => $product])"
                                />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-sm text-stone-600">
                            Belum ada kartu produk. Gunakan tombol “Tambah Kartu Produk” untuk membuatnya.
                        </td>
                    </tr>
                @endforelse
            </x-admin.table>

            @if ($products->hasPages())
                <div class="mt-5">
                    {{ $products->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection