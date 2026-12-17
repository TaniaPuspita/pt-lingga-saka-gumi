@extends('layouts.app')

@section('title', 'Dashboard | PT. Lingga Saka Gumi')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-stone-900 sm:text-3xl">
                Dashboard
            </h1>
            <p class="mt-1 text-sm text-stone-600 sm:text-base">
                Ringkasan konten website PT. Lingga Saka Gumi.
            </p>
        </div>

        <section class="flex flex-col gap-3 rounded-xl border border-[#F0D9D3] bg-[#FFF3EF] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-bold text-[#773840]">
                    Selamat datang di panel admin
                </p>
                <p class="mt-1 text-sm text-stone-600">
                    Kelola konten website dan komponen bersama dari satu tempat.
                </p>
            </div>

            <a
                href="#aksi-cepat"
                class="inline-flex w-fit shrink-0 items-center justify-center rounded-lg bg-[#A94F56] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#873B44] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B96061] focus-visible:ring-offset-2"
            >
                Lihat menu konten
            </a>
        </section>

        {{-- Ringkasan konten: tetap empat kartu --}}
        <section
            aria-label="Ringkasan konten website"
            class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4"
        >
            <a
                href="#kelola-produk"
                class="rounded-xl border border-[#EADDD6] border-t-4 border-t-[#C8756E] bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
            >
                <p class="text-sm font-medium text-stone-500">Kategori Produk</p>
                <p class="mt-1 text-2xl font-bold text-[#6B3038]">{{ $productCount }}</p>
                <p class="mt-1 text-xs text-stone-500">Lihat pintasan Produk &amp; Layanan</p>
            </a>

            <a
                href="#kelola-layanan"
                class="rounded-xl border border-[#EADDD6] border-t-4 border-t-[#C8756E] bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
            >
                <p class="text-sm font-medium text-stone-500">Layanan</p>
                <p class="mt-1 text-2xl font-bold text-[#6B3038]">{{ $serviceCount }}</p>
                <p class="mt-1 text-xs text-stone-500">Lihat pintasan Produk &amp; Layanan</p>
            </a>

            <a
                href="#kelola-galeri"
                class="rounded-xl border border-[#EADDD6] border-t-4 border-t-[#C8756E] bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
            >
                <p class="text-sm font-medium text-stone-500">Foto Galeri</p>
                <p class="mt-1 text-2xl font-bold text-[#6B3038]">{{ $galleryPhotoCount }}</p>
                <p class="mt-1 text-xs text-stone-500">Lihat pintasan Galeri</p>
            </a>

            <a
                href="#kelola-komponen"
                class="rounded-xl border border-[#EADDD6] border-t-4 border-t-[#C8756E] bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
            >
                <p class="text-sm font-medium text-stone-500">Komponen Bersama</p>
                <p class="mt-1 text-2xl font-bold text-[#6B3038]">2</p>
                <p class="mt-1 text-xs text-stone-500">CTA dan Footer</p>
            </a>
        </section>

        {{-- Aktivitas terbaru dan panduan --}}
        <section class="grid gap-4 xl:grid-cols-[1.2fr_0.8fr]">
            <article
                id="aktivitas-terbaru"
                class="scroll-mt-24 rounded-xl border border-[#EADDD6] bg-white p-5 shadow-sm"
            >
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-[#6B3038]">
                            Aktivitas Terbaru
                        </h2>
                        <p class="mt-1 text-sm text-stone-500">
                            Lima perubahan terbaru yang dilakukan melalui CMS.
                        </p>
                    </div>

                    <a
                        href="{{ route('admin.cms-activities.index') }}"
                        class="inline-flex w-fit shrink-0 items-center rounded-lg border border-[#EADDD6] px-3 py-2 text-sm font-semibold text-[#6B3038] transition hover:bg-[#FFF3EF] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A94F56] focus-visible:ring-offset-2"
                    >
                        Lihat semua aktivitas
                    </a>
                </div>

                <div class="mt-4 divide-y divide-[#F0E5E0]">
                    @forelse ($activities as $activity)
                        <div class="flex gap-3 py-4 first:pt-0 last:pb-0">
                            <span
                                class="mt-1 flex size-2.5 shrink-0 rounded-full bg-[#A94F56]"
                                aria-hidden="true"
                            ></span>

                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-stone-800">
                                    {{ $activity->module }}
                                    <span class="font-normal text-stone-500">
                                        · {{ $activity->action }}
                                    </span>
                                </p>

                                <p class="mt-1 text-sm leading-6 text-stone-600">
                                    {{ $activity->description }}
                                </p>

                                <p class="mt-1 text-xs text-stone-500">
                                    {{ $activity->user_name ?: 'Admin' }}
                                    · {{ $activity->created_at?->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="mt-4 rounded-lg border border-dashed border-[#E8C9C2] bg-[#FFF8F5] px-4 py-6 text-center">
                            <p class="text-sm font-semibold text-stone-700">
                                Belum ada aktivitas tercatat
                            </p>
                            <p class="mt-1 text-sm text-stone-500">
                                Aktivitas akan muncul setelah admin menyimpan perubahan konten CMS.
                            </p>
                        </div>
                    @endforelse
                </div>
            </article>

            <article class="rounded-xl border border-[#EADDD6] bg-white p-5 shadow-sm">
                <h2 class="text-lg font-bold text-[#6B3038]">
                    Panduan Pengelolaan
                </h2>

                <ul class="mt-4 space-y-3">
                    <li class="flex gap-3">
                        <span
                            class="flex size-5 shrink-0 items-center justify-center rounded-full bg-[#FBE9E5] text-xs font-bold text-[#A94F56]"
                            aria-hidden="true"
                        >✓</span>
                        <p class="text-sm leading-5 text-stone-600">
                            Periksa judul dan deskripsi sebelum menyimpan.
                        </p>
                    </li>

                    <li class="flex gap-3">
                        <span
                            class="flex size-5 shrink-0 items-center justify-center rounded-full bg-[#FBE9E5] text-xs font-bold text-[#A94F56]"
                            aria-hidden="true"
                        >✓</span>
                        <p class="text-sm leading-5 text-stone-600">
                            Gunakan foto yang jelas dan sesuai dengan konten.
                        </p>
                    </li>

                    <li class="flex gap-3">
                        <span
                            class="flex size-5 shrink-0 items-center justify-center rounded-full bg-[#FBE9E5] text-xs font-bold text-[#A94F56]"
                            aria-hidden="true"
                        >✓</span>
                        <p class="text-sm leading-5 text-stone-600">
                            Periksa website publik setelah memperbarui konten.
                        </p>
                    </li>
                </ul>
            </article>
        </section>

        {{-- Pintasan pengelolaan halaman --}}
        <section id="aksi-cepat" class="scroll-mt-24">
            <div>
                <h2 class="text-lg font-bold text-[#6B3038] sm:text-xl">
                    Kelola halaman publik
                </h2>
                <p class="mt-1 text-sm text-stone-600">
                    Pilih halaman atau komponen yang ingin dikelola.
                </p>
            </div>

            <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                <x-admin.dashboard-card
                    id="kelola-beranda"
                    title="Beranda"
                    description="Hero serta bagian Tentang Kami, Produk, dan Layanan."
                    href="{{ route('admin.beranda.sections.edit', ['section' => 'hero']) }}"
                />

                <x-admin.dashboard-card
                    title="Tentang Kami"
                    description="Hero, profil perusahaan, informasi utama, serta Visi dan Misi."
                    href="{{ route('admin.about.sections.edit', ['section' => 'hero']) }}"
                />

                <x-admin.dashboard-card
                    id="kelola-produk"
                    title="Produk &amp; Layanan"
                    description="Kelola konten halaman dan katalog produk serta layanan."
                    href="{{ route('admin.product-service.edit') }}"
                />

                <x-admin.dashboard-card
                    id="kelola-galeri"
                    title="Galeri"
                    description="Kelola konten Hero dan foto dokumentasi produk maupun kegiatan."
                    href="{{ route('admin.gallery.hero.edit') }}"
                />

                <x-admin.dashboard-card
                    title="Kontak"
                    description="Kelola Hero, informasi kontak, serta lokasi dan Maps."
                    href="{{ route('admin.contact.edit') }}"
                />

                <x-admin.dashboard-card
                    id="kelola-komponen"
                    title="CTA"
                    description="Kelola ajakan bertindak yang tampil pada halaman website."
                    href="{{ route('admin.cta.edit') }}"
                />

                <x-admin.dashboard-card
                    title="Footer"
                    description="Kelola logo dan informasi pada bagian bawah website."
                    href="{{ route('admin.footer.edit') }}"
                />
            </div>
        </section>
    </div>
@endsection