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

    <div>
        @if ($product->exists)
            <img
                src="{{ $product->image_url }}"
                alt="{{ $product->image_alt }}"
                class="mb-3 h-32 w-48 rounded-lg object-cover"
                loading="lazy"
            >
        @endif

        <x-ui.file-upload
            label="Foto produk"
            name="image"
        />
    </div>

    <x-ui.input
        label="Urutan tampil"
        name="sort_order"
        type="number"
        min="0"
        :value="old('sort_order', $product->sort_order)"
        hint="Angka lebih kecil tampil lebih awal. Kosongkan untuk urutan berikutnya."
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
                    Matikan pilihan ini untuk menyembunyikan kartu dari website publik.
                </span>
            </span>
        </label>
    </div>

    <x-ui.button type="submit">
        {{ $submitLabel }}
    </x-ui.button>
</div>