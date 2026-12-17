@extends('layouts.app')

@section('breadcrumb', 'Tentang Kami / '.$sectionTitle)

@section('content')
    @php
        $heroImage = $content->hero_image
            ? (str_starts_with($content->hero_image, 'images/')
                ? asset($content->hero_image)
                : asset('storage/'.$content->hero_image))
            : asset('images/tentang_kami/hero_tentangkami.jpg');

        $profileImage = $content->profile_image
            ? (str_starts_with($content->profile_image, 'images/')
                ? asset($content->profile_image)
                : asset('storage/'.$content->profile_image))
            : asset('images/beranda/tentang_kami.jpg');
    @endphp

    <div class="space-y-6">
        <header>
            <h1 class="text-2xl font-bold tracking-tight text-brand-wine sm:text-3xl">
                {{ $sectionTitle }}
            </h1>
            <p class="mt-2 text-sm leading-6 text-stone-600">
                Perbarui bagian ini. Perubahan hanya berlaku untuk section yang sedang diedit.
            </p>
        </header>


        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                Periksa kembali isian yang ditandai, lalu simpan ulang.
            </div>
        @endif

        {{-- Pratinjau section --}}
        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-5 border-b border-stone-100 pb-4">
                <h2 class="text-lg font-bold text-brand-wine">Pratinjau</h2>
                <p class="mt-1 text-sm text-stone-500">
                    Pratinjau menampilkan konten yang sudah tersimpan di website publik.
                </p>
            </div>

            <div class="overflow-hidden rounded-xl border border-stone-200">
                @if ($section === 'hero')
                    <div class="relative min-h-[420px] bg-stone-900 sm:min-h-[500px]">
                        <img
                            src="{{ $heroImage }}"
                            alt="{{ $content->hero_image_alt }}"
                            class="absolute inset-0 size-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-r from-black/85 via-black/55 to-black/10"></div>

                        <div class="relative z-10 flex min-h-[420px] max-w-7xl flex-col justify-end px-6 py-10 text-white sm:min-h-[500px] sm:px-10 sm:py-14">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/80 sm:text-sm">
                                {{ $content->hero_eyebrow }}
                            </p>
                            <h3 class="mt-4 max-w-2xl text-3xl font-bold leading-tight sm:text-5xl">
                                {{ $content->hero_title_first }}
                                <span class="block">{{ $content->hero_title_second }}</span>
                            </h3>
                            <p class="mt-4 max-w-xl text-sm leading-6 text-white/85 sm:text-base sm:leading-7">
                                {{ $content->hero_description }}
                            </p>
                            <span class="mt-6 inline-flex w-fit rounded-full bg-white px-5 py-3 text-sm font-semibold text-brand-wine">
                                {{ $content->hero_primary_label }}
                            </span>
                        </div>
                    </div>

                @elseif ($section === 'profil-perusahaan')
                    <div class="grid bg-brand-wine text-white md:grid-cols-2">
                        <img
                            src="{{ $profileImage }}"
                            alt="{{ $content->profile_image_alt }}"
                            class="aspect-[4/3] h-full w-full object-cover"
                        >
                        <div class="p-6 sm:p-10">
                            <p class="text-sm font-semibold uppercase tracking-widest text-brand-cream">
                                {{ $content->profile_eyebrow }}
                            </p>
                            <h3 class="mt-3 text-2xl font-bold leading-tight sm:text-4xl">
                                {{ $content->profile_title }}
                            </h3>
                            <p class="mt-5 text-sm leading-6 text-white/85 sm:text-base sm:leading-7">
                                {{ $content->profile_description }}
                            </p>
                            <p class="mt-5 text-sm font-medium text-brand-cream">
                                {{ $content->profile_location_label }}
                            </p>
                        </div>
                    </div>

                @elseif ($section === 'informasi-utama')
                    <div class="bg-brand-cream p-5 text-stone-900 sm:p-8">
                        <p class="text-sm font-semibold uppercase tracking-widest text-brand-red">
                            {{ $content->info_eyebrow }}
                        </p>
                        <h3 class="mt-3 text-2xl font-bold sm:text-3xl">
                            {{ $content->info_title }}
                        </h3>

                        <div class="mt-6 grid gap-4 md:grid-cols-3">
                            <article class="rounded-xl border border-stone-200 bg-white p-5">
                                <h4 class="font-bold text-brand-wine">Lokasi</h4>
                                <p class="mt-2 break-words text-sm leading-6 text-stone-600">
                                    {{ $company['address'] ?? 'Alamat perusahaan' }}
                                </p>
                                <p class="mt-2 text-xs text-stone-400">
                                    Diatur dari profil perusahaan.
                                </p>
                            </article>

                            <article class="rounded-xl border border-stone-200 bg-white p-5">
                                <h4 class="font-bold text-brand-wine">Bidang Usaha</h4>
                                <p class="mt-2 text-sm leading-6 text-stone-600">
                                    {{ $content->business_area }}
                                </p>
                            </article>

                            <article class="rounded-xl border border-stone-200 bg-white p-5">
                                <h4 class="font-bold text-brand-wine">Mitra &amp; Pelanggan</h4>
                                <p class="mt-2 text-sm leading-6 text-stone-600">
                                    {{ $content->customer_types }}
                                </p>
                            </article>
                        </div>
                    </div>

                @elseif ($section === 'visi-misi')
                    <div class="bg-brand-cream p-5 text-stone-900 sm:p-8">
                        <p class="text-sm font-semibold uppercase tracking-widest text-brand-red">
                            {{ $content->vision_mission_eyebrow }}
                        </p>
                        <h3 class="mt-3 text-2xl font-bold sm:text-3xl">
                            {{ $content->vision_mission_title }}
                        </h3>

                        <div class="mt-6 grid gap-4 lg:grid-cols-2">
                            <article class="rounded-xl bg-brand-wine p-6 text-white">
                                <h4 class="text-xl font-bold text-brand-cream">Visi</h4>
                                <p class="mt-3 text-sm leading-6 text-white/90">
                                    {{ $content->vision_text }}
                                </p>
                            </article>

                            <article class="rounded-xl border border-stone-200 bg-white p-6">
                                <h4 class="text-xl font-bold text-brand-wine">Misi</h4>
                                <p class="mt-3 text-sm leading-6 text-stone-700">
                                    {{ $content->mission_intro }}
                                </p>

                                <ul class="mt-5 space-y-4">
                                    @forelse ($missions as $mission)
                                        <li class="border-l-2 border-brand-red pl-4">
                                            <p class="font-semibold text-brand-wine">{{ $mission->title }}</p>
                                            <p class="mt-1 text-sm leading-6 text-stone-600">
                                                {{ $mission->description }}
                                            </p>
                                        </li>
                                    @empty
                                        <li class="text-sm text-stone-500">
                                            Belum ada kartu misi aktif.
                                        </li>
                                    @endforelse
                                </ul>
                            </article>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- Form edit section --}}
        <form
            action="{{ route('admin.about.sections.update', ['section' => $section]) }}"
            method="POST"
            enctype="multipart/form-data"
            class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7"
        >
            @csrf
            @method('PUT')

            <div class="mb-6 border-b border-stone-100 pb-4">
                <h2 class="text-xl font-bold text-brand-wine">Form {{ $sectionTitle }}</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Isi bagian yang ingin diperbarui, lalu simpan perubahan.
                </p>
            </div>

            @if ($section === 'hero')
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input
                        label="Label kecil"
                        name="hero_eyebrow"
                        :value="old('hero_eyebrow', $content->hero_eyebrow)"
                        required
                    />

                    <x-ui.input
                        label="Teks tombol"
                        name="hero_primary_label"
                        :value="old('hero_primary_label', $content->hero_primary_label)"
                        required
                    />

                    <x-ui.input
                        label="Judul baris pertama"
                        name="hero_title_first"
                        :value="old('hero_title_first', $content->hero_title_first)"
                        required
                    />

                    <x-ui.input
                        label="Judul baris kedua"
                        name="hero_title_second"
                        :value="old('hero_title_second', $content->hero_title_second)"
                        required
                    />

                    <div class="sm:col-span-2">
                        <x-ui.textarea
                            label="Deskripsi"
                            name="hero_description"
                            rows="4"
                            required
                        >{{ old('hero_description', $content->hero_description) }}</x-ui.textarea>
                    </div>

                    <x-ui.input
                        label="Teks alternatif foto"
                        name="hero_image_alt"
                        :value="old('hero_image_alt', $content->hero_image_alt)"
                        hint="Jelaskan isi foto secara singkat."
                        required
                    />

                    <div class="sm:col-span-2">
                        <x-ui.file-upload
                            label="Foto Hero"
                            name="hero_image"
                            :current="$content->hero_image"
                            :alt="$content->hero_image_alt"
                        />
                    </div>
                </div>

            @elseif ($section === 'profil-perusahaan')
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input
                        label="Label kecil"
                        name="profile_eyebrow"
                        :value="old('profile_eyebrow', $content->profile_eyebrow)"
                        required
                    />

                    <x-ui.input
                        label="Judul"
                        name="profile_title"
                        :value="old('profile_title', $content->profile_title)"
                        required
                    />

                    <div class="sm:col-span-2">
                        <x-ui.textarea
                            label="Deskripsi"
                            name="profile_description"
                            rows="5"
                            required
                        >{{ old('profile_description', $content->profile_description) }}</x-ui.textarea>
                    </div>

                    <x-ui.input
                        label="Teks lokasi"
                        name="profile_location_label"
                        :value="old('profile_location_label', $content->profile_location_label)"
                        required
                    />

                    <x-ui.input
                        label="Teks alternatif foto"
                        name="profile_image_alt"
                        :value="old('profile_image_alt', $content->profile_image_alt)"
                        hint="Jelaskan isi foto secara singkat."
                        required
                    />

                    <div class="sm:col-span-2">
                        <x-ui.file-upload
                            label="Foto Profil Perusahaan"
                            name="profile_image"
                            :current="$content->profile_image"
                            :alt="$content->profile_image_alt"
                        />
                    </div>
                </div>

            @elseif ($section === 'informasi-utama')
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input
                        label="Label kecil"
                        name="info_eyebrow"
                        :value="old('info_eyebrow', $content->info_eyebrow)"
                        required
                    />

                    <x-ui.input
                        label="Judul bagian"
                        name="info_title"
                        :value="old('info_title', $content->info_title)"
                        required
                    />

                    <div class="sm:col-span-2">
                        <x-ui.textarea
                            label="Bidang usaha"
                            name="business_area"
                            rows="3"
                            required
                        >{{ old('business_area', $content->business_area) }}</x-ui.textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <x-ui.textarea
                            label="Mitra & pelanggan"
                            name="customer_types"
                            rows="3"
                            required
                        >{{ old('customer_types', $content->customer_types) }}</x-ui.textarea>
                    </div>

                    <div class="sm:col-span-2 rounded-xl bg-stone-50 p-4 text-sm leading-6 text-stone-600">
                        Alamat ditampilkan otomatis dari profil perusahaan. Nantinya, pengaturan alamat dilakukan melalui menu Kontak agar perubahannya berlaku di seluruh website.
                    </div>
                </div>

            @elseif ($section === 'visi-misi')
                <div class="grid gap-5">
                    <x-ui.input
                        label="Label kecil"
                        name="vision_mission_eyebrow"
                        :value="old('vision_mission_eyebrow', $content->vision_mission_eyebrow)"
                        required
                    />

                    <x-ui.input
                        label="Judul bagian"
                        name="vision_mission_title"
                        :value="old('vision_mission_title', $content->vision_mission_title)"
                        required
                    />

                    <x-ui.textarea
                        label="Teks visi"
                        name="vision_text"
                        rows="4"
                        required
                    >{{ old('vision_text', $content->vision_text) }}</x-ui.textarea>

                    <x-ui.textarea
                        label="Pengantar misi"
                        name="mission_intro"
                        rows="4"
                        required
                    >{{ old('mission_intro', $content->mission_intro) }}</x-ui.textarea>
                </div>
            @endif

            <div class="mt-7 flex flex-col-reverse gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-brand-wine px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-wine focus-visible:ring-offset-2"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>

        {{-- Kelola kartu misi --}}
        @if ($section === 'visi-misi')
            <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
                <div class="flex flex-col gap-4 border-b border-stone-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-brand-wine">Kartu Misi</h2>
                        <p class="mt-1 text-sm text-stone-600">
                            Tambah, ubah, atau hapus misi yang tampil di halaman publik.
                        </p>
                    </div>

                    <button
                        type="button"
                        x-data
                        @click="$dispatch('open-modal', 'about-mission-create')"
                        class="inline-flex items-center justify-center rounded-xl bg-brand-red px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark"
                    >
                        Tambah Kartu Misi
                    </button>
                </div>

                <p class="mt-5 text-sm text-stone-600">
                    Jumlah kartu: <span class="font-semibold text-stone-900">{{ $missions->count() }}</span>
                </p>

                {{-- Modal tambah misi --}}
                <x-ui.modal name="about-mission-create" max-width="2xl">
                    <div class="p-5 sm:p-7">
                        <h3 class="text-xl font-bold text-brand-wine">Tambah Kartu Misi</h3>
                        <p class="mt-1 text-sm text-stone-600">
                            Isi informasi misi yang ingin ditampilkan.
                        </p>

                        <form
                            action="{{ route('admin.about.missions.store') }}"
                            method="POST"
                            class="mt-6 grid gap-5"
                        >
                            @csrf

                            <x-ui.input
                                label="Judul misi"
                                name="title"
                                :value="old('title')"
                                required
                            />

                            <x-ui.textarea
                                label="Deskripsi misi"
                                name="description"
                                rows="4"
                                required
                            >{{ old('description') }}</x-ui.textarea>

                            <x-ui.input
                                label="Urutan"
                                name="sort_order"
                                type="number"
                                :value="old('sort_order', $missions->count() + 1)"
                                min="1"
                                required
                            />

                            <input type="hidden" name="is_active" value="0">
                            <label class="flex items-center gap-2 text-sm text-stone-700">
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    checked
                                    class="rounded border-stone-300 text-brand-wine focus:ring-brand-wine"
                                >
                                Tampilkan misi di website
                            </label>

                            <div class="flex flex-col-reverse gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:justify-end">
                                <button
                                    type="button"
                                    @click="$dispatch('close-modal', 'about-mission-create')"
                                    class="rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-50"
                                >
                                    Batal
                                </button>

                                <button
                                    type="submit"
                                    class="rounded-xl bg-brand-wine px-5 py-3 text-sm font-semibold text-white hover:bg-brand-dark"
                                >
                                    Simpan Misi
                                </button>
                            </div>
                        </form>
                    </div>
                </x-ui.modal>

                <div class="mt-5 overflow-x-auto rounded-xl border border-stone-200">
                    <table class="w-full min-w-[720px] divide-y divide-stone-200">
                        <thead class="bg-stone-50">
                            <tr class="text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                                <th scope="col" class="px-4 py-3">Misi</th>
                                <th scope="col" class="w-24 px-4 py-3">Urutan</th>
                                <th scope="col" class="w-28 px-4 py-3">Status</th>
                                <th scope="col" class="w-48 px-4 py-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-stone-100 bg-white">
                            @forelse ($missions as $mission)
                                <tr>
                                    <td class="px-4 py-4">
                                        <p class="font-semibold text-stone-900">{{ $mission->title }}</p>
                                        <p class="mt-1 max-w-2xl text-sm leading-5 text-stone-600">
                                            {{ $mission->description }}
                                        </p>
                                    </td>

                                    <td class="px-4 py-4 text-sm text-stone-700">
                                        {{ $mission->sort_order }}
                                    </td>

                                    <td class="px-4 py-4">
                                        @if ($mission->is_active)
                                            <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-600">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2">
                                            <button
                                                type="button"
                                                x-data
                                                @click="$dispatch('open-modal', 'about-mission-edit-{{ $mission->id }}')"
                                                class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50"
                                            >
                                                Edit
                                            </button>

                                            <form
                                                action="{{ route('admin.about.missions.destroy', ['mission' => $mission]) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus misi ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="rounded-lg border border-red-200 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50"
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Modal edit misi --}}
                                <x-ui.modal
                                    name="about-mission-edit-{{ $mission->id }}"
                                    max-width="2xl"
                                >
                                    <div class="p-5 sm:p-7">
                                        <h3 class="text-xl font-bold text-brand-wine">Edit Kartu Misi</h3>
                                        <p class="mt-1 text-sm text-stone-600">
                                            Perbarui informasi misi ini.
                                        </p>

                                        <form
                                            action="{{ route('admin.about.missions.update', ['mission' => $mission]) }}"
                                            method="POST"
                                            class="mt-6 grid gap-5"
                                        >
                                            @csrf
                                            @method('PUT')

                                            <x-ui.input
                                                label="Judul misi"
                                                name="title"
                                                :value="$mission->title"
                                                required
                                            />

                                            <x-ui.textarea
                                                label="Deskripsi misi"
                                                name="description"
                                                rows="4"
                                                required
                                            >{{ $mission->description }}</x-ui.textarea>

                                            <x-ui.input
                                                label="Urutan"
                                                name="sort_order"
                                                type="number"
                                                :value="$mission->sort_order"
                                                min="1"
                                                required
                                            />

                                            <input type="hidden" name="is_active" value="0">
                                            <label class="flex items-center gap-2 text-sm text-stone-700">
                                                <input
                                                    type="checkbox"
                                                    name="is_active"
                                                    value="1"
                                                    @checked($mission->is_active)
                                                    class="rounded border-stone-300 text-brand-wine focus:ring-brand-wine"
                                                >
                                                Tampilkan misi di website
                                            </label>

                                            <div class="flex flex-col-reverse gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:justify-end">
                                                <button
                                                    type="button"
                                                    @click="$dispatch('close-modal', 'about-mission-edit-{{ $mission->id }}')"
                                                    class="rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 hover:bg-stone-50"
                                                >
                                                    Batal
                                                </button>

                                                <button
                                                    type="submit"
                                                    class="rounded-xl bg-brand-wine px-5 py-3 text-sm font-semibold text-white hover:bg-brand-dark"
                                                >
                                                    Simpan Perubahan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </x-ui.modal>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-10 text-center text-sm text-stone-500">
                                        Belum ada kartu misi. Klik “Tambah Kartu Misi” untuk membuatnya.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
@endsection