<div class="space-y-5">
    <x-ui.input
        label="Nama produk"
        name="title"
        :value="old('title', $product->title)"
        required
    />

    <x-ui.textarea
        label="Deskripsi singkat"
        name="description"
        rows="3"
        required
    >{{ old('description', $product->description) }}</x-ui.textarea>

    <x-ui.input
        label="Teks alternatif foto"
        name="image_alt"
        :value="old('image_alt', $product->image_alt)"
        hint="Jelaskan isi foto secara singkat."
        required
    />

    <x-ui.file-upload
        label="Foto produk"
        name="image"
        :current="$product->image"
        :alt="$product->image_alt"
    />

    <x-ui.input
        label="Urutan tampil"
        name="sort_order"
        type="number"
        min="0"
        :value="old('sort_order', $product->sort_order)"
        hint="Angka lebih kecil akan tampil lebih awal. Kosongkan untuk memakai urutan berikutnya."
    />

    <div class="rounded-xl border border-stone-200 p-4">
        <input type="hidden" name="is_active" value="0">

        <label class="flex cursor-pointer items-start gap-3">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked((bool) old('is_active', $product->is_active ?? true))
                class="mt-1 size-4 rounded border-stone-300 text-brand-red focus:ring-brand-red"
            >

            <span>
                <span class="block text-sm font-semibold text-stone-800">
                    Tampilkan kartu di Beranda
                </span>
                <span class="mt-1 block text-sm leading-5 text-stone-500">
                    Matikan pilihan ini jika kartu ingin disembunyikan sementara dari website publik.
                </span>
            </span>
        </label>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:justify-end">
        <a
            href="{{ route('admin.beranda.products.index') }}"
            class="inline-flex items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
        >
            Kembali
        </a>

        <x-ui.button type="submit">
            Simpan Kartu
        </x-ui.button>
    </div>
</div>