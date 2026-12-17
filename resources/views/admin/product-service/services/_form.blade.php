<form
    action="{{ $service
        ? route('admin.product-service.services.update', $service)
        : route('admin.product-service.services.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7"
>
    @csrf

    @if ($service)
        @method('PUT')
    @endif

    <div class="mb-6 border-b border-stone-100 pb-4">
        <h2 class="text-xl font-bold text-brand-wine">
            {{ $service ? 'Form Edit Kartu Layanan' : 'Form Tambah Kartu Layanan' }}
        </h2>
        <p class="mt-1 text-sm text-stone-600">
            Isi informasi layanan yang akan ditampilkan pada halaman publik.
        </p>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <x-ui.input
                label="Nama layanan"
                name="title"
                :value="old('title', $service?->title)"
                required
            />
        </div>

        <div class="sm:col-span-2">
            <x-ui.textarea
                label="Deskripsi"
                name="description"
                rows="4"
                required
            >{{ old('description', $service?->description) }}</x-ui.textarea>
        </div>

        <x-ui.input
            label="Kategori layanan"
            name="category"
            :value="old('category', $service?->category ?? 'Jasa')"
            hint="Contoh: Jasa Produksi atau Jasa Konstruksi."
            required
        />

        <x-ui.input
            label="Tahapan singkat"
            name="process"
            :value="old('process', $service?->process)"
            hint="Contoh: Perencanaan · Pengerjaan · Finishing."
        />

        @if ($service)
            <div class="sm:col-span-2">
                <p class="mb-2 text-sm font-semibold text-stone-800">Foto saat ini</p>
                <img
                    src="{{ $service->image_url }}"
                    alt="{{ $service->image_alt }}"
                    class="h-48 w-full rounded-xl border border-stone-200 object-cover sm:max-w-md"
                >
            </div>
        @endif

        <div class="sm:col-span-2">
            <x-ui.file-upload
                label="{{ $service ? 'Ganti foto layanan' : 'Foto layanan' }}"
                name="image"
                :required="! $service"
                hint="{{ $service ? 'Kosongkan jika foto tidak ingin diganti. Maksimal 5 MB.' : 'Format JPG, PNG, atau WebP. Maksimal 5 MB.' }}"
            />
        </div>

        <div class="sm:col-span-2">
            <x-ui.input
                label="Teks alternatif foto"
                name="image_alt"
                :value="old('image_alt', $service?->image_alt)"
                hint="Jelaskan isi foto secara singkat."
                required
            />
        </div>

        <x-ui.input
            label="Urutan tampil"
            name="sort_order"
            type="number"
            min="0"
            :value="old('sort_order', $service?->sort_order ?? 0)"
            required
        />

        <div class="flex items-end pb-2">
            <input type="hidden" name="is_active" value="0">
            <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', $service?->is_active ?? true))
                    class="rounded border-stone-300 text-brand-wine focus:ring-brand-wine"
                >
                Tampilkan layanan di website
            </label>
        </div>
    </div>

    <div class="mt-7 flex flex-col-reverse gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:justify-end">
        <a
            href="{{ route('admin.product-service.services.index') }}"
            class="inline-flex items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
        >
            Kembali
        </a>

        <x-ui.button type="submit">
            {{ $service ? 'Simpan Perubahan' : 'Tambah Layanan' }}
        </x-ui.button>
    </div>
</form>