@extends('layouts.app')

@section('breadcrumb', 'Produk & Layanan / Detail Layanan / '.$service->title.' / '.$sectionTitle)

@section('content')
    <div class="space-y-6">
        <x-admin.page-header
            :title="$service->title"
            :description="'Kelola '.$sectionTitle.' yang tampil pada halaman detail layanan.'"
        />

        @if ($errors->any())
            <div
                class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"
                role="alert"
            >
                Periksa kembali isian yang ditandai, lalu simpan ulang.
            </div>
        @endif

        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-5 border-b border-stone-100 pb-4">
                <h2 class="text-lg font-bold text-brand-wine">Bagian Detail Layanan</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Pilih bagian detail layanan yang ingin dikelola.
                </p>
            </div>

            <nav aria-label="Bagian detail layanan" class="grid gap-2 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ([
                    'hero' => 'Hero',
                    'ringkasan' => 'Ringkasan',
                    'tentang-layanan' => 'Tentang Layanan',
                    'informasi-layanan' => 'Informasi Layanan',
                    'alur-layanan' => 'Alur Layanan',
                ] as $sectionKey => $label)
                    <a
                        href="{{ route('admin.product-service.services.details.edit', [
                            'slug' => $service->slug,
                            'section' => $sectionKey,
                        ]) }}"
                        @if ($section === $sectionKey) aria-current="page" @endif
                        @class([
                            'rounded-xl border px-4 py-3 text-center text-sm font-semibold transition',
                            'border-brand-wine bg-brand-wine text-white' => $section === $sectionKey,
                            'border-stone-200 text-stone-700 hover:bg-stone-50' => $section !== $sectionKey,
                        ])
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </section>

        <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-5 border-b border-stone-100 pb-4">
                <h2 class="text-lg font-bold text-brand-wine">Pratinjau</h2>
                <p class="mt-1 text-sm text-stone-500">
                    Menampilkan konten layanan yang sudah tersimpan.
                </p>
            </div>

            <div class="overflow-hidden rounded-xl border border-stone-200">
                @if ($section === 'hero')
                    <div class="relative min-h-[360px] bg-stone-900 text-white sm:min-h-[430px]">
                        <img
                            src="{{ $service->image_url }}"
                            alt="{{ $service->image_alt }}"
                            class="absolute inset-0 size-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-r from-black/85 via-black/55 to-black/10"></div>

                        <div class="relative z-10 flex min-h-[360px] max-w-3xl flex-col justify-end px-6 py-10 sm:min-h-[430px] sm:px-10">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/80 sm:text-sm">
                                {{ $service->eyebrow }}
                            </p>

                            <h3 class="mt-4 text-3xl font-bold leading-tight sm:text-5xl">
                                {{ $service->title_first }}

                                @if ($service->title_second)
                                    <span class="block">{{ $service->title_second }}</span>
                                @endif
                            </h3>

                            <p class="mt-4 text-sm leading-6 text-white/85 sm:text-base">
                                {{ $service->description }}
                            </p>
                        </div>
                    </div>

                @elseif ($section === 'ringkasan')
                    <div class="bg-stone-100">
                        <x-web.service-highlights
                            :items="$service->highlights ?? []"
                            :overlap="false"
                        />
                    </div>

                @elseif ($section === 'tentang-layanan')
                    <div class="grid bg-brand-cream text-stone-900 md:grid-cols-2">
                        <img
                            src="{{ $service->detail_image_url }}"
                            alt="{{ $service->detail_image_alt ?: $service->image_alt }}"
                            class="h-full min-h-64 w-full object-cover sm:min-h-80"
                        >
                        <div class="p-6 sm:p-9">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-red">
                                Tentang Layanan
                            </p>
                            <h3 class="mt-3 text-2xl font-bold leading-tight text-brand-wine sm:text-3xl">
                                {{ $service->detail_heading }}
                            </h3>
                            <p class="mt-4 text-sm leading-6 text-stone-600 sm:text-base sm:leading-7">
                                {{ $service->detail_description }}
                            </p>
                        </div>
                    </div>

                @elseif ($section === 'informasi-layanan')
                    <div class="bg-brand-cream p-6 text-stone-900 sm:p-9">
                        <h3 class="text-2xl font-bold text-brand-wine">Informasi Layanan</h3>

                        <ul class="mt-5 space-y-3">
                            @forelse ($service->information ?? [] as $information)
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-brand-wine text-xs font-bold text-white" aria-hidden="true">
                                        ✓
                                    </span>
                                    <p class="text-sm leading-6 text-stone-600">
                                        {{ $information }}
                                    </p>
                                </li>
                            @empty
                                <li class="text-sm text-stone-500">
                                    Belum ada informasi layanan.
                                </li>
                            @endforelse
                        </ul>
                    </div>

                @elseif ($section === 'alur-layanan')
                    <div class="bg-white p-6 sm:p-9">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-red">
                            Tahapan Layanan
                        </p>
                        <h3 class="mt-2 text-2xl font-bold text-brand-wine">Alur Layanan</h3>

                        <ol class="mt-5 grid gap-3 md:grid-cols-3">
                            @forelse ($service->steps ?? [] as $step)
                                <li class="flex items-start gap-3 rounded-xl border border-stone-200 p-4">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-wine text-xs font-bold text-white">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <div>
                                        <h4 class="text-sm font-bold text-stone-900">
                                            {{ data_get($step, 'title') }}
                                        </h4>
                                        <p class="mt-1 text-sm leading-5 text-stone-600">
                                            {{ data_get($step, 'description') }}
                                        </p>
                                    </div>
                                </li>
                            @empty
                                <li class="text-sm text-stone-500">
                                    Belum ada tahapan layanan.
                                </li>
                            @endforelse
                        </ol>
                    </div>
                @endif
            </div>
        </section>

        <form
            action="{{ route('admin.product-service.services.details.update', [
                'slug' => $service->slug,
                'section' => $section,
            ]) }}"
            method="POST"
            enctype="multipart/form-data"
            class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7"
        >
            @csrf
            @method('PUT')

            <div class="mb-6 border-b border-stone-100 pb-4">
                <h2 class="text-xl font-bold text-brand-wine">Form {{ $sectionTitle }}</h2>
                <p class="mt-1 text-sm text-stone-600">
                    Simpan perubahan untuk bagian ini.
                </p>
            </div>

            @if ($section === 'hero')
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input
                        label="Label kecil"
                        name="eyebrow"
                        :value="old('eyebrow', $service->eyebrow)"
                        required
                    />

                    <x-ui.input
                        label="Judul baris pertama"
                        name="title_first"
                        :value="old('title_first', $service->title_first)"
                        required
                    />

                    <x-ui.input
                        label="Judul baris kedua"
                        name="title_second"
                        :value="old('title_second', $service->title_second)"
                    />

                    <div class="sm:col-span-2">
                        <x-ui.textarea
                            label="Deskripsi"
                            name="description"
                            rows="4"
                            required
                        >{{ old('description', $service->description) }}</x-ui.textarea>
                    </div>
                </div>

            @elseif ($section === 'ringkasan')
                <section>
                    <h3 class="mb-2 font-semibold text-stone-900">
                        Ringkasan kartu di bawah Hero
                    </h3>
                    <p class="mb-4 text-sm text-stone-600">
                        Tiga kartu ini tampil di bawah Hero pada halaman detail layanan.
                    </p>

                    <div class="space-y-4">
                        @foreach (range(0, 2) as $index)
                            <div class="grid gap-4 rounded-xl border border-stone-200 p-4 sm:grid-cols-2">
                                <x-ui.input
                                    label="Judul ringkasan {{ $index + 1 }}"
                                    name="highlights[{{ $index }}][title]"
                                    :value="old(
                                        'highlights.'.$index.'.title',
                                        data_get($service->highlights, $index.'.title')
                                    )"
                                    required
                                />

                                <x-ui.input
                                    label="Deskripsi ringkasan {{ $index + 1 }}"
                                    name="highlights[{{ $index }}][description]"
                                    :value="old(
                                        'highlights.'.$index.'.description',
                                        data_get($service->highlights, $index.'.description')
                                    )"
                                    required
                                />
                            </div>
                        @endforeach
                    </div>
                </section>

            @elseif ($section === 'tentang-layanan')
                <div class="grid gap-5">
                    <x-ui.input
                        label="Judul bagian"
                        name="detail_heading"
                        :value="old('detail_heading', $service->detail_heading)"
                        required
                    />

                    <x-ui.textarea
                        label="Deskripsi layanan"
                        name="detail_description"
                        rows="5"
                        required
                    >{{ old('detail_description', $service->detail_description) }}</x-ui.textarea>

                    <x-ui.input
                        label="Teks alternatif foto detail"
                        name="detail_image_alt"
                        :value="old('detail_image_alt', $service->detail_image_alt ?: $service->image_alt)"
                        required
                    />

                    <x-ui.file-upload
                        label="Foto detail layanan"
                        name="detail_image_upload"
                        hint="Kosongkan jika ingin memakai foto utama layanan. Format JPG, PNG, atau WebP. Maksimal 5 MB."
                    />
                </div>

            @elseif ($section === 'informasi-layanan')
                <section>
                    <h3 class="mb-4 font-semibold text-stone-900">Informasi layanan</h3>

                    <div class="space-y-4">
                        @foreach (old('information', $service->information ?? []) as $index => $information)
                            <x-ui.input
                                label="Informasi {{ $index + 1 }}"
                                name="information[{{ $index }}]"
                                :value="old('information.'.$index, $information)"
                                required
                            />
                        @endforeach
                    </div>
                </section>

            @elseif ($section === 'alur-layanan')
                <div class="space-y-4">
                    @foreach (old('steps', $service->steps ?? []) as $index => $step)
                        <div class="grid gap-4 rounded-xl border border-stone-200 p-4 sm:grid-cols-2">
                            <x-ui.input
                                label="Nama tahap {{ $index + 1 }}"
                                name="steps[{{ $index }}][title]"
                                :value="data_get(old('steps', $service->steps), $index.'.title')"
                                required
                            />

                            <x-ui.input
                                label="Deskripsi tahap {{ $index + 1 }}"
                                name="steps[{{ $index }}][description]"
                                :value="data_get(old('steps', $service->steps), $index.'.description')"
                                required
                            />
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="mt-7 flex flex-col-reverse gap-3 border-t border-stone-100 pt-5 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('admin.product-service.services.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-stone-300 px-5 py-3 text-sm font-semibold text-stone-700 transition hover:bg-stone-50"
                >
                    Kembali ke Layanan
                </a>

                <x-ui.button type="submit">
                    Simpan Perubahan
                </x-ui.button>
            </div>
        </form>
    </div>
@endsection