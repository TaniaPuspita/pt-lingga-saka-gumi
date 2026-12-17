@extends('layouts.app')

@section('breadcrumb', 'Produk & Layanan / Layanan Kami')

@section('content')
    <div class="space-y-6">
        <x-admin.page-header
            title="Layanan Kami"
            description="Atur tampilan section layanan, pengantar, dan kartu layanan di halaman publik."
        />

        {{-- Pratinjau section Layanan pada halaman publik --}}
        <section class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            <div class="border-b border-stone-100 px-5 py-5 sm:px-7">
                <h2 class="text-xl font-bold text-brand-wine">
                    Pratinjau Layanan
                </h2>

                <p class="mt-1 text-sm text-stone-600">
                    Menampilkan pengantar dan kartu layanan aktif seperti di halaman publik.
                </p>
            </div>

            <div class="bg-[#f3e8e4] px-5 py-8 text-stone-900 sm:px-8 sm:py-10">
                <div class="max-w-2xl">
                    <span class="inline-flex rounded-full bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-brand-wine ring-1 ring-brand-wine/10">
                        {{ $content->services_eyebrow }}
                    </span>

                    <h3 class="mt-4 text-2xl font-bold tracking-tight text-brand-wine sm:text-3xl">
                        {{ $content->services_title }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-stone-600 sm:text-base">
                        {{ $content->services_description }}
                    </p>
                </div>

                <div class="mt-7 grid gap-4 lg:grid-cols-3">
                    @forelse ($previewServices as $service)
                        <x-web.service-card
                            :image="$service->image_path"
                            :alt="$service->image_alt"
                            :title="$service->title"
                            :description="$service->description"
                            :category="$service->category"
                            :process="$service->process"
                            :href="route('services.show', ['slug' => $service->slug])"
                            link-label="Lihat detail layanan"
                        />
                    @empty
                        <p class="col-span-full rounded-xl bg-white p-6 text-center text-sm text-stone-600">
                            Belum ada layanan aktif untuk ditampilkan.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Form pengantar Layanan --}}
        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-6 border-b border-stone-100 pb-4">
                <h2 class="text-xl font-bold text-brand-wine">
                    Pengantar Layanan
                </h2>

                <p class="mt-1 text-sm text-stone-600">
                    Perubahan di sini hanya mengatur label, judul, dan deskripsi section Layanan.
                </p>
            </div>

            <form
                action="{{ route('admin.product-service.sections.update', ['section' => 'layanan']) }}"
                method="POST"
                class="space-y-5"
            >
                @csrf
                @method('PUT')

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input
                        label="Label kecil"
                        name="services_eyebrow"
                        :value="old('services_eyebrow', $content->services_eyebrow)"
                        required
                    />

                    <x-ui.input
                        label="Judul bagian"
                        name="services_title"
                        :value="old('services_title', $content->services_title)"
                        required
                    />

                    <div class="sm:col-span-2">
                        <x-ui.textarea
                            label="Deskripsi"
                            name="services_description"
                            rows="3"
                            required
                        >{{ old('services_description', $content->services_description) }}</x-ui.textarea>
                    </div>
                </div>

                <div class="flex justify-end border-t border-stone-100 pt-5">
                    <x-ui.button type="submit">
                        Simpan Pengantar Layanan
                    </x-ui.button>
                </div>
            </form>
        </section>

        {{-- Daftar CRUD kartu Layanan --}}
        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-5 flex flex-col gap-4 border-b border-stone-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-brand-wine">
                        Kartu Layanan
                    </h2>

                    <p class="mt-1 text-sm text-stone-600">
                        Tambah, ubah, atau hapus layanan yang tampil di halaman publik.
                    </p>
                </div>

                <a
                    href="{{ route('admin.product-service.services.create') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-brand-red px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
                >
                    Tambah Kartu Layanan
                </a>
            </div>

            <p class="mb-4 text-sm text-stone-600">
                Jumlah kartu:
                <span class="font-semibold text-stone-900">{{ $services->total() }}</span>
            </p>

            <x-admin.table :headers="['Foto & Layanan', 'Urutan', 'Status', 'Aksi']">
                @forelse ($services as $service)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex min-w-64 items-center gap-3">
                                <img
                                    src="{{ $service->image_url }}"
                                    alt="{{ $service->image_alt }}"
                                    class="size-14 shrink-0 rounded-lg object-cover"
                                    loading="lazy"
                                >

                                <div class="min-w-0">
                                    <p class="font-semibold text-stone-900">
                                        {{ $service->title }}
                                    </p>

                                    <p class="mt-1 line-clamp-2 max-w-xl text-sm text-stone-600">
                                        {{ $service->description }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <td class="whitespace-nowrap px-4 py-3 text-sm text-stone-700">
                            {{ $service->sort_order }}
                        </td>

                        <td class="whitespace-nowrap px-4 py-3">
                            @if ($service->is_active)
                                <x-ui.badge variant="success">Aktif</x-ui.badge>
                            @else
                                <x-ui.badge variant="neutral">Nonaktif</x-ui.badge>
                            @endif
                        </td>

                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a
                                    href="{{ route('admin.product-service.services.edit', ['service' => $service]) }}"
                                    class="inline-flex items-center justify-center rounded-lg border border-stone-300 px-3 py-2 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                                >
                                    Edit
                                </a>

                                <x-ui.confirm-delete
                                    :action="route('admin.product-service.services.destroy', ['service' => $service])"
                                />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-sm text-stone-600">
                            Belum ada kartu layanan. Gunakan tombol “Tambah Kartu Layanan” untuk membuatnya.
                        </td>
                    </tr>
                @endforelse
            </x-admin.table>

            @if ($services->hasPages())
                <div class="mt-5">
                    {{ $services->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection