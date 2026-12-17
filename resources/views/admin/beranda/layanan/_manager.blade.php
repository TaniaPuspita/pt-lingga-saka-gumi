<section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
    <div class="flex flex-col gap-4 border-b border-stone-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-brand-wine">Kartu Layanan</h2>
            <p class="mt-1 text-sm leading-6 text-stone-600">
                Tambah, ubah, atau hapus kartu layanan yang tampil di Beranda.
            </p>
        </div>

        <button
            type="button"
            x-data
            x-on:click="$dispatch('open-modal', 'beranda-service-create')"
            class="inline-flex items-center justify-center rounded-xl bg-brand-red px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
        >
            Tambah Kartu Layanan
        </button>
    </div>

    <p class="mt-5 text-sm text-stone-600">
        Jumlah kartu:
        <span class="font-semibold text-stone-900">{{ $serviceCards->total() }}</span>
    </p>

    <div class="mt-4 overflow-x-auto rounded-xl border border-stone-200">
        <table class="w-full min-w-[680px] text-left">
            <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                <tr>
                    <th scope="col" class="px-4 py-3 font-semibold">Foto &amp; Layanan</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Urutan</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-stone-100 bg-white">
                @forelse ($serviceCards as $service)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img
                                    src="{{ $service->image_url }}"
                                    alt="{{ $service->image_alt }}"
                                    class="size-14 shrink-0 rounded-lg object-cover"
                                >

                                <div class="min-w-0">
                                    <p class="font-semibold text-stone-900">
                                        {{ $service->title }}
                                    </p>
                                    <p class="mt-1 line-clamp-1 text-sm text-stone-600">
                                        {{ $service->description }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <td class="px-4 py-3 text-sm text-stone-700">
                            {{ $service->sort_order }}
                        </td>

                        <td class="px-4 py-3">
                            @if ($service->is_active)
                                <x-ui.badge variant="success">Aktif</x-ui.badge>
                            @else
                                <x-ui.badge variant="neutral">Nonaktif</x-ui.badge>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    x-data
                                    x-on:click="$dispatch('open-modal', 'beranda-service-edit-{{ $service->id }}')"
                                    class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
                                >
                                    Edit
                                </button>

                                <x-ui.confirm-delete
                                    :action="route('admin.beranda.services.destroy', $service)"
                                    button-label="Hapus"
                                />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center">
                            <p class="font-semibold text-stone-800">Belum ada kartu layanan.</p>
                            <p class="mt-1 text-sm text-stone-600">
                                Tambahkan kartu layanan agar tampil di Beranda.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($serviceCards->hasPages())
        <div class="mt-5">
            {{ $serviceCards->links() }}
        </div>
    @endif
</section>

{{-- Modal tambah kartu --}}
<x-ui.modal name="beranda-service-create" maxWidth="2xl">
    <div class="p-5 sm:p-7">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-brand-wine">Tambah Kartu Layanan</h2>
            <p class="mt-1 text-sm text-stone-600">
                Isi informasi layanan yang ingin ditampilkan di Beranda.
            </p>
        </div>

        <form
            action="{{ route('admin.beranda.services.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-5"
        >
            @csrf

            <x-ui.input
                label="Nama layanan"
                name="title"
                :value="old('title')"
                required
            />

            <x-ui.textarea
                label="Deskripsi"
                name="description"
                rows="3"
                required
            >{{ old('description') }}</x-ui.textarea>

            <x-ui.input
                label="Kategori"
                name="category"
                :value="old('category', 'Jasa')"
                required
            />

            <x-ui.input
                label="Teks alternatif foto"
                name="image_alt"
                :value="old('image_alt')"
                hint="Jelaskan isi foto secara singkat."
                required
            />

            <div>
                <label for="service-create-image" class="mb-1.5 block text-sm font-medium text-stone-700">
                    Foto layanan
                </label>
                <input
                    id="service-create-image"
                    type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    required
                    class="block w-full rounded-lg border border-stone-300 bg-white text-sm text-stone-700 file:mr-4 file:border-0 file:bg-stone-100 file:px-4 file:py-3 file:font-semibold file:text-stone-700 hover:file:bg-stone-200"
                >
                <p class="mt-1 text-xs text-stone-500">
                    Format JPG, PNG, atau WEBP; maksimal 5 MB.
                </p>
            </div>

            <x-ui.textarea
                label="Proses atau keterangan tambahan (opsional)"
                name="process"
                rows="2"
            >{{ old('process') }}</x-ui.textarea>

            <x-ui.input
                label="Urutan tampil"
                name="sort_order"
                type="number"
                min="0"
                :value="old('sort_order', $serviceCards->total() + 1)"
                required
            />

            <div>
                <input type="hidden" name="is_active" value="0">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-stone-700">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        checked
                        class="rounded border-stone-300 text-brand-red focus:ring-brand-red"
                    >
                    Tampilkan di website
                </label>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    x-data
                    x-on:click="$dispatch('close-modal', 'beranda-service-create')"
                    class="rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-50"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="rounded-xl bg-brand-wine px-6 py-3 text-sm font-semibold text-white hover:bg-brand-dark"
                >
                    Simpan Kartu
                </button>
            </div>
        </form>
    </div>
</x-ui.modal>

{{-- Modal edit kartu --}}
@foreach ($serviceCards as $service)
    <x-ui.modal name="beranda-service-edit-{{ $service->id }}" maxWidth="2xl">
        <div class="p-5 sm:p-7">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-brand-wine">Edit Kartu Layanan</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Perubahan hanya berlaku pada kartu layanan ini.
                </p>
            </div>

            <form
                action="{{ route('admin.beranda.services.update', $service) }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-5"
            >
                @csrf
                @method('PUT')

                <x-ui.input
                    label="Nama layanan"
                    name="title"
                    :value="$service->title"
                    required
                />

                <x-ui.textarea
                    label="Deskripsi"
                    name="description"
                    rows="3"
                    required
                >{{ $service->description }}</x-ui.textarea>

                <x-ui.input
                    label="Kategori"
                    name="category"
                    :value="$service->category"
                    required
                />

                <x-ui.input
                    label="Teks alternatif foto"
                    name="image_alt"
                    :value="$service->image_alt"
                    hint="Jelaskan isi foto secara singkat."
                    required
                />

                <div>
                    <label
                        for="service-image-{{ $service->id }}"
                        class="mb-1.5 block text-sm font-medium text-stone-700"
                    >
                        Ganti foto (opsional)
                    </label>

                    <img
                        src="{{ $service->image_url }}"
                        alt="{{ $service->image_alt }}"
                        class="mb-3 h-32 w-48 rounded-lg object-cover"
                    >

                    <input
                        id="service-image-{{ $service->id }}"
                        type="file"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                        class="block w-full rounded-lg border border-stone-300 bg-white text-sm text-stone-700 file:mr-4 file:border-0 file:bg-stone-100 file:px-4 file:py-3 file:font-semibold file:text-stone-700 hover:file:bg-stone-200"
                    >
                    <p class="mt-1 text-xs text-stone-500">
                        Kosongkan jika foto tidak ingin diganti.
                    </p>
                </div>

                <x-ui.textarea
                    label="Proses atau keterangan tambahan (opsional)"
                    name="process"
                    rows="2"
                >{{ $service->process }}</x-ui.textarea>

                <x-ui.input
                    label="Urutan tampil"
                    name="sort_order"
                    type="number"
                    min="0"
                    :value="$service->sort_order"
                    required
                />

                <div>
                    <input type="hidden" name="is_active" value="0">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-stone-700">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            @checked($service->is_active)
                            class="rounded border-stone-300 text-brand-red focus:ring-brand-red"
                        >
                        Tampilkan di website
                    </label>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        x-data
                        x-on:click="$dispatch('close-modal', 'beranda-service-edit-{{ $service->id }}')"
                        class="rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-50"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="rounded-xl bg-brand-wine px-6 py-3 text-sm font-semibold text-white hover:bg-brand-dark"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </x-ui.modal>
@endforeach