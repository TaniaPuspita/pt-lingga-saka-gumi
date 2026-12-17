<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo/lingga%20saka%20gumi.jpg') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'CMS | PT. Lingga Saka Gumi')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FBF8F3] text-stone-800 antialiased">
    @php
        $isBeranda = request()->routeIs('admin.beranda.*');
        $activeBerandaSection = request()->route('section');

        $isAbout = request()->routeIs('admin.about.*');
        $activeAboutSection = request()->route('section');

        $isProductService = request()->routeIs('admin.product-service.*');
        $isProductOverview = request()->routeIs('admin.product-service.edit');

        $isProductDetail = request()->routeIs('admin.product-service.products.details.*');
        $activeProductSlug = request()->route('slug');

        $isServiceDetail = request()->routeIs('admin.product-service.services.details.*');
        $activeServiceSlug = request()->route('slug');

        $activeCatalogSection = request()->route('section');

        $isProductList = request()->routeIs('admin.product-service.products.*')
            && ! $isProductDetail;

        $isServiceList = request()->routeIs('admin.product-service.services.*')
            && ! $isServiceDetail;

        $productDetailSections = [
            'hero' => 'Hero',
            'tentang-kategori' => 'Tentang Kategori',
            'keunggulan' => 'Keunggulan',
        ];

        $serviceDetailSections = [
            'hero' => 'Hero',
            'tentang-layanan' => 'Tentang Layanan',
            'informasi-layanan' => 'Informasi Layanan',
            'alur-layanan' => 'Alur Layanan',
        ];

        $isGallery = request()->routeIs('admin.gallery.*');
    @endphp

    {{-- Sidebar desktop --}}
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col bg-[#773840] text-white lg:flex">
        <a
            href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-3 border-b border-white/15 px-5 py-4"
            aria-label="Dashboard PT. Lingga Saka Gumi"
        >
            <x-ui.logo
                alt="Logo PT. Lingga Saka Gumi"
                class="size-10 shrink-0 rounded-xl bg-white p-1"
            />

            <span class="min-w-0">
                <span class="block truncate text-sm font-bold">PT. Lingga Saka Gumi</span>
                <span class="mt-0.5 block text-xs text-white/70">Panel Admin</span>
            </span>
        </a>

        <nav aria-label="Menu admin" class="flex-1 space-y-5 overflow-y-auto px-3 py-4">
            <div>
                <p class="px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-white/60">
                    Menu utama
                </p>

                <a
                    href="{{ route('admin.dashboard') }}"
                    @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif
                    @class([
                        'mt-2 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                        'bg-[#F7E8E3] text-[#6B3038]' => request()->routeIs('admin.dashboard'),
                        'text-white/90 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.dashboard'),
                    ])
                >
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/>
                        <rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/>
                        <rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/>
                        <rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>
                    </svg>
                    Dashboard
                </a>
            </div>

            <div>
                <p class="px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-white/60">
                    Konten website
                </p>

                <div class="mt-1 space-y-1">
                    {{-- Beranda --}}
                    <details name="admin-pages" class="group" @if ($isBeranda) open @endif>
                        <summary
                            @class([
                                'flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium transition',
                                'bg-white/10 text-white' => $isBeranda,
                                'text-white/90 hover:bg-white/10 hover:text-white' => ! $isBeranda,
                            ])
                        >
                            <span class="flex items-center gap-3">
                                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m3.5 10 8.5-7 8.5 7v9.5a1 1 0 0 1-1 1h-5v-6h-5v6h-5a1 1 0 0 1-1-1V10Z"/>
                                </svg>
                                Beranda
                            </span>

                            <svg class="size-4 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                            </svg>
                        </summary>

                        <div class="ml-5 grid gap-0.5 border-l border-white/25 py-1 pl-3 text-xs">
                            @foreach ([
                                'hero' => 'Hero',
                                'komitmen' => 'Komitmen Kami',
                                'tentang-kami' => 'Tentang Kami',
                                'produk' => 'Produk',
                                'layanan' => 'Layanan',
                                'galeri' => 'Galeri',
                            ] as $section => $label)
                                <a
                                    href="{{ route('admin.beranda.sections.edit', ['section' => $section]) }}"
                                    @class([
                                        'rounded-md px-2.5 py-2 transition',
                                        'bg-white/15 font-semibold text-white' => $activeBerandaSection === $section,
                                        'text-white/75 hover:bg-white/10 hover:text-white' => $activeBerandaSection !== $section,
                                    ])
                                    @if ($activeBerandaSection === $section) aria-current="page" @endif
                                >
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </details>

                    {{-- Tentang Kami --}}
                    <details name="admin-pages" class="group" @if ($isAbout) open @endif>
                        <summary
                            @class([
                                'flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium transition',
                                'bg-white/10 text-white' => $isAbout,
                                'text-white/90 hover:bg-white/10 hover:text-white' => ! $isAbout,
                            ])
                        >
                            <span class="flex items-center gap-3">
                                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <rect x="4" y="3" width="16" height="18" rx="2"/>
                                    <path stroke-linecap="round" d="M8 8h8M8 12h8M8 16h5"/>
                                </svg>
                                Tentang Kami
                            </span>

                            <svg class="size-4 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                            </svg>
                        </summary>

                        <div class="ml-5 grid gap-0.5 border-l border-white/25 py-1 pl-3 text-xs">
                            @foreach ([
                                'hero' => 'Hero',
                                'profil-perusahaan' => 'Profil Perusahaan',
                                'informasi-utama' => 'Informasi Utama',
                                'visi-misi' => 'Visi & Misi',
                            ] as $section => $label)
                                <a
                                    href="{{ route('admin.about.sections.edit', ['section' => $section]) }}"
                                    @class([
                                        'rounded-md px-2.5 py-2 transition',
                                        'bg-white/15 font-semibold text-white' => $activeAboutSection === $section,
                                        'text-white/75 hover:bg-white/10 hover:text-white' => $activeAboutSection !== $section,
                                    ])
                                    @if ($activeAboutSection === $section) aria-current="page" @endif
                                >
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </details>

                    {{-- Produk & Layanan --}}
                    <details name="admin-pages" class="group" @if ($isProductService) open @endif>
                        <summary
                            @class([
                                'flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium transition',
                                'bg-white/10 text-white' => $isProductService,
                                'text-white/90 hover:bg-white/10 hover:text-white' => ! $isProductService,
                            ])
                        >
                            <span class="flex items-center gap-3">
                                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 8.5 4.5v9L12 21l-8.5-4.5v-9L12 3Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m3.8 7.7 8.2 4.5 8.2-4.5M12 12.2V21"/>
                                </svg>
                                Produk &amp; Layanan
                            </span>

                            <svg class="size-4 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                            </svg>
                        </summary>

                        <div class="ml-5 grid gap-0.5 border-l border-white/25 py-1 pl-3 text-xs">
                            <a
                                href="{{ route('admin.product-service.edit') }}"
                                @if ($isProductOverview) aria-current="page" @endif
                                @class([
                                    'rounded-md px-2.5 py-2 transition',
                                    'bg-white/15 font-semibold text-white' => $isProductOverview,
                                    'text-white/75 hover:bg-white/10 hover:text-white' => ! $isProductOverview,
                                ])
                            >
                                Hero Produk &amp; Layanan
                            </a>

                            <a
                                href="{{ route('admin.product-service.products.index') }}"
                                @if ($isProductList) aria-current="page" @endif
                                @class([
                                    'rounded-md px-2.5 py-2 transition',
                                    'bg-white/15 font-semibold text-white' => $isProductList,
                                    'text-white/75 hover:bg-white/10 hover:text-white' => ! $isProductList,
                                ])
                            >
                                Kategori Produk
                            </a>

                            <details name="catalog-products-desktop" class="group" @if ($isProductDetail) open @endif>
                                <summary
                                    @class([
                                        'flex cursor-pointer list-none items-center justify-between rounded-md px-2.5 py-2 transition',
                                        'bg-white/10 font-semibold text-white' => $isProductDetail,
                                        'text-white/75 hover:bg-white/10 hover:text-white' => ! $isProductDetail,
                                    ])
                                >
                                    Detail Kategori Produk
                                    <svg class="size-3.5 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                    </svg>
                                </summary>

                                <div class="ml-2 grid gap-0.5 border-l border-white/20 py-1 pl-2">
                                    @forelse ($catalogProducts as $catalogProduct)
                                        <a
                                            href="{{ route('admin.product-service.products.details.edit', [
                                                'slug' => $catalogProduct->slug,
                                                'section' => 'hero',
                                            ]) }}"
                                            @if ($activeProductSlug === $catalogProduct->slug) aria-current="page" @endif
                                            @class([
                                                'rounded-md px-2 py-2 transition',
                                                'bg-white/15 font-semibold text-white' => $activeProductSlug === $catalogProduct->slug,
                                                'text-white/75 hover:bg-white/10 hover:text-white' => $activeProductSlug !== $catalogProduct->slug,
                                            ])
                                        >
                                            {{ $catalogProduct->title }}
                                        </a>
                                    @empty
                                        <span class="px-2 py-2 text-white/60">Belum ada produk</span>
                                    @endforelse
                                </div>
                            </details>

                            <a
                                href="{{ route('admin.product-service.services.index') }}"
                                @if ($isServiceList) aria-current="page" @endif
                                @class([
                                    'rounded-md px-2.5 py-2 transition',
                                    'bg-white/15 font-semibold text-white' => $isServiceList,
                                    'text-white/75 hover:bg-white/10 hover:text-white' => ! $isServiceList,
                                ])
                            >
                                Layanan Kami
                            </a>

                            <details name="catalog-services-desktop" class="group" @if ($isServiceDetail) open @endif>
                                <summary
                                    @class([
                                        'flex cursor-pointer list-none items-center justify-between rounded-md px-2.5 py-2 transition',
                                        'bg-white/10 font-semibold text-white' => $isServiceDetail,
                                        'text-white/75 hover:bg-white/10 hover:text-white' => ! $isServiceDetail,
                                    ])
                                >
                                    Detail Layanan
                                    <svg class="size-3.5 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                    </svg>
                                </summary>

                                <div class="ml-2 grid gap-0.5 border-l border-white/20 py-1 pl-2">
                                    @forelse ($catalogServices as $catalogService)
                                        <a
                                            href="{{ route('admin.product-service.services.details.edit', [
                                                'slug' => $catalogService->slug,
                                                'section' => 'hero',
                                            ]) }}"
                                            @if ($activeServiceSlug === $catalogService->slug) aria-current="page" @endif
                                            @class([
                                                'rounded-md px-2 py-2 transition',
                                                'bg-white/15 font-semibold text-white' => $activeServiceSlug === $catalogService->slug,
                                                'text-white/75 hover:bg-white/10 hover:text-white' => $activeServiceSlug !== $catalogService->slug,
                                            ])
                                        >
                                            {{ $catalogService->title }}
                                        </a>
                                    @empty
                                        <span class="px-2 py-2 text-white/60">Belum ada layanan</span>
                                    @endforelse
                                </div>
                            </details>
                        </div>
                    </details>
                    {{-- Galeri --}}
                    <details
                        name="admin-pages"
                        class="group"
                        @if (request()->routeIs('admin.gallery.*')) open @endif
                    >
                        <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-white/90 transition hover:bg-white/10 hover:text-white">
                            <span class="flex items-center gap-3">
                                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                                    <circle cx="8.5" cy="9" r="1.5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4 17 5-5 3.5 3.5 2.5-2.5 5 5"/>
                                </svg>
                                Galeri
                            </span>

                            <svg class="size-4 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                            </svg>
                        </summary>

                        <div class="ml-5 grid gap-0.5 border-l border-white/25 py-1 pl-3 text-xs">
                            <a
                                href="{{ route('admin.gallery.hero.edit') }}"
                                @class([
                                    'rounded-md px-2.5 py-2 transition',
                                    'bg-white/15 font-semibold text-white' => request()->routeIs('admin.gallery.hero.*'),
                                    'text-white/75 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.gallery.hero.*'),
                                ])
                                @if (request()->routeIs('admin.gallery.hero.*')) aria-current="page" @endif
                            >
                                Hero
                            </a>

                            <a
                                href="{{ route('admin.gallery.photos.index') }}"
                                @class([
                                    'rounded-md px-2.5 py-2 transition',
                                    'bg-white/15 font-semibold text-white' => request()->routeIs('admin.gallery.photos.*'),
                                    'text-white/75 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.gallery.photos.*'),
                                ])
                                @if (request()->routeIs('admin.gallery.photos.*')) aria-current="page" @endif
                            >
                                Foto Galeri
                            </a>
                        </div>
                    </details>

                    {{-- Kontak --}}
                    <details
                        name="admin-pages"
                        class="group"
                        @if (request()->routeIs('admin.contact.*')) open @endif
                    >
                        <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-white/90 transition hover:bg-white/10 hover:text-white">
                            <span class="flex items-center gap-3">
                                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/>
                                </svg>
                                Kontak
                            </span>

                            <svg class="size-4 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                            </svg>
                        </summary>

                        <div class="ml-5 grid gap-0.5 border-l border-white/25 py-1 pl-3 text-xs">
                            @foreach ([
                                'hero' => 'Hero',
                                'informasi-kontak' => 'Informasi Kontak',
                                'maps' => 'Maps',
                            ] as $sectionKey => $label)
                                <a
                                    href="{{ route('admin.contact.sections.edit', ['section' => $sectionKey]) }}"
                                    @class([
                                        'rounded-md px-2.5 py-2 transition',
                                        'bg-white/15 font-semibold text-white' => request()->route('section') === $sectionKey
                                            && request()->routeIs('admin.contact.sections.*'),
                                        'text-white/75 hover:bg-white/10 hover:text-white' => request()->route('section') !== $sectionKey
                                            || ! request()->routeIs('admin.contact.sections.*'),
                                    ])
                                    @if (request()->route('section') === $sectionKey && request()->routeIs('admin.contact.sections.*'))
                                        aria-current="page"
                                    @endif
                                >
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </details>
                </div>
            </div>

            <div>
                <p class="px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-white/60">
                    Komponen bersama
                </p>

                <div class="mt-1 space-y-1">
                    <a
                        href="{{ route('admin.cta.edit') }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition',
                            'bg-white/15 text-white' => request()->routeIs('admin.cta.*'),
                            'text-white/90 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.cta.*'),
                        ])
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 11v2h4l5 4V7l-5 4H3Zm9-1 5-3v10l-5-3m7-5a7 7 0 0 1 0 8"/>
                        </svg>
                        CTA
                    </a>

                    <a
                        href="{{ route('admin.footer.edit') }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition',
                            'bg-white/15 text-white' => request()->routeIs('admin.footer.*'),
                            'text-white/90 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.footer.*'),
                        ])
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <path stroke-linecap="round" d="M3 9h18M8 14h8M8 17h5"/>
                        </svg>
                        Footer
                    </a>

                    <a
                        href="{{ route('admin.navbar.edit') }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition',
                            'bg-white/10 font-semibold text-white' => request()->routeIs('admin.navbar.*'),
                            'text-white/90 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.navbar.*'),
                        ])
                        @if (request()->routeIs('admin.navbar.*')) aria-current="page" @endif
                    >
                        <svg
                            class="size-4 shrink-0"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            aria-hidden="true"
                        >
                            <rect x="3.5" y="4" width="17" height="16" rx="2"/>
                            <path stroke-linecap="round" d="M3.5 9h17M7 6.5h.01M10 6.5h.01"/>
                        </svg>
                        Navbar
                    </a>

                </div>
            </div>

            <div>
                <p class="px-3 text-[10px] font-bold uppercase tracking-[0.16em] text-white/60">
                    Komunikasi
                </p>

                <a
                    href="{{ route('admin.contact-messages.index') }}"
                    @class([
                        'mt-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition',
                        'bg-white/15 text-white' => request()->routeIs('admin.contact-messages.*'),
                        'text-white/85 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.contact-messages.*'),
                    ])
                >
                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/>
                    </svg>
                    Pesan Masuk
                </a>

                <a
                    href="{{ route('admin.contact-message-templates.edit') }}"
                    @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition',
                        'bg-white/15 text-white' => request()->routeIs('admin.contact-message-templates.*'),
                        'text-white/85 hover:bg-white/10 hover:text-white' => ! request()->routeIs('admin.contact-message-templates.*'),
                    ])
                >
                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9.2 9.2 0 0 1-4-.9L3 20l1.1-4.4a8.2 8.2 0 1 1 16.9-4.1Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5"/>
                    </svg>
                    Template Balasan WhatsApp
                </a>
                </span>
            </div>
        </nav>

        {{-- Akun dan tombol Keluar desktop --}}
        <div class="border-t border-white/15 p-3">
            <div class="mb-2 flex items-center gap-3 px-2 py-1">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-white/15 text-sm font-bold">
                    {{ mb_substr(auth()->user()->name ?? 'A', 0, 1) }}
                </span>

                <span class="min-w-0">
                    <span class="block truncate text-sm font-semibold">
                        {{ auth()->user()->name ?? 'Administrator' }}
                    </span>
                    <span class="block text-xs text-white/65">Administrator</span>
                </span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full rounded-lg border border-white/25 px-3 py-2 text-sm font-semibold text-white/90 transition hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                >
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="min-h-screen lg:pl-64">
        {{-- Topbar desktop --}}
        <header class="sticky top-0 z-30 hidden min-h-16 items-center justify-between gap-4 border-b border-[#EADDD6] bg-white/95 px-6 backdrop-blur sm:px-8 lg:flex">
            <p class="text-sm font-medium text-stone-600">
                CMS <span class="mx-1 text-[#C8756E]">/</span> @yield('breadcrumb', 'Dashboard')
            </p>

            <a
                href="{{ route('home') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="rounded-lg border border-[#E5C7C1] bg-white px-4 py-2 text-sm font-semibold text-[#773840] transition hover:bg-[#FFF3EF] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B96061] focus-visible:ring-offset-2"
            >
                Lihat Website
            </a>
        </header>

        {{-- Header mobile --}}
        <header class="sticky top-0 z-30 border-b border-[#EADDD6] bg-white lg:hidden">
            <div class="flex min-h-16 items-center justify-between gap-3 px-4">
                <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-2.5">
                    <x-ui.logo
                        alt="Logo PT. Lingga Saka Gumi"
                        class="size-9 shrink-0 rounded-lg"
                    />

                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold text-[#773840]">Lingga Saka Gumi</span>
                        <span class="block text-xs text-stone-500">Panel Admin</span>
                    </span>
                </a>

                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="rounded-lg border border-[#E5C7C1] px-3 py-2 text-xs font-semibold text-[#773840]"
                    >
                        Website
                    </a>

                    <details class="relative">
                        <summary class="cursor-pointer list-none rounded-lg border border-stone-300 px-3 py-2 text-sm font-semibold text-stone-700">
                            Menu
                        </summary>

                        <nav
                            aria-label="Menu admin mobile"
                            class="absolute right-0 top-12 z-50 grid max-h-[75vh] w-72 gap-1 overflow-y-auto rounded-xl border border-[#EADDD6] bg-white p-3 shadow-xl"
                        >
                            <a
                                href="{{ route('admin.dashboard') }}"
                                @class([
                                    'rounded-lg px-3 py-2.5 text-sm font-semibold',
                                    'bg-[#F7E8E3] text-[#6B3038]' => request()->routeIs('admin.dashboard'),
                                    'text-stone-700 hover:bg-stone-50' => ! request()->routeIs('admin.dashboard'),
                                ])
                            >
                                Dashboard
                            </a>

                            <p class="px-3 pt-2 text-[10px] font-bold uppercase tracking-wider text-stone-400">
                                Konten website
                            </p>

                            {{-- Beranda mobile --}}
                            <details name="mobile-admin-pages" class="group" @if ($isBeranda) open @endif>
                                <summary
                                    @class([
                                        'flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 text-sm transition',
                                        'bg-[#F7E8E3] font-semibold text-[#6B3038]' => $isBeranda,
                                        'text-stone-700 hover:bg-stone-50' => ! $isBeranda,
                                    ])
                                >
                                    Beranda
                                    <svg class="size-4 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                    </svg>
                                </summary>

                                <div class="grid gap-1 py-1 pl-5 text-sm">
                                    @foreach ([
                                        'hero' => 'Hero',
                                        'komitmen' => 'Komitmen Kami',
                                        'tentang-kami' => 'Tentang Kami',
                                        'produk' => 'Produk',
                                        'layanan' => 'Layanan',
                                        'galeri' => 'Galeri',
                                    ] as $section => $label)
                                        <a
                                            href="{{ route('admin.beranda.sections.edit', ['section' => $section]) }}"
                                            @class([
                                                'rounded-md px-3 py-2 transition',
                                                'bg-[#F7E8E3] font-semibold text-[#6B3038]' => $activeBerandaSection === $section,
                                                'text-stone-600 hover:bg-stone-50' => $activeBerandaSection !== $section,
                                            ])
                                            @if ($activeBerandaSection === $section) aria-current="page" @endif
                                        >
                                            {{ $label }}
                                        </a>
                                    @endforeach
                                </div>
                            </details>

                            {{-- Tentang Kami mobile --}}
                            <details name="mobile-admin-pages" class="group" @if ($isAbout) open @endif>
                                <summary
                                    @class([
                                        'flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 text-sm transition',
                                        'bg-[#F7E8E3] font-semibold text-[#6B3038]' => $isAbout,
                                        'text-stone-700 hover:bg-stone-50' => ! $isAbout,
                                    ])
                                >
                                    Tentang Kami
                                    <svg class="size-4 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                    </svg>
                                </summary>

                                <div class="grid gap-1 py-1 pl-5 text-sm">
                                    @foreach ([
                                        'hero' => 'Hero',
                                        'profil-perusahaan' => 'Profil Perusahaan',
                                        'informasi-utama' => 'Informasi Utama',
                                        'visi-misi' => 'Visi & Misi',
                                    ] as $section => $label)
                                        <a
                                            href="{{ route('admin.about.sections.edit', ['section' => $section]) }}"
                                            @class([
                                                'rounded-md px-3 py-2 transition',
                                                'bg-[#F7E8E3] font-semibold text-[#6B3038]' => $activeAboutSection === $section,
                                                'text-stone-600 hover:bg-stone-50' => $activeAboutSection !== $section,
                                            ])
                                            @if ($activeAboutSection === $section) aria-current="page" @endif
                                        >
                                            {{ $label }}
                                        </a>
                                    @endforeach
                                </div>
                            </details>

                            {{-- Produk & Layanan mobile --}}
                            <details name="mobile-admin-pages" class="group" @if ($isProductService) open @endif>
                                <summary
                                    @class([
                                        'flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 text-sm transition',
                                        'bg-[#F7E8E3] font-semibold text-[#6B3038]' => $isProductService,
                                        'text-stone-700 hover:bg-stone-50' => ! $isProductService,
                                    ])
                                >
                                    Produk &amp; Layanan
                                    <svg class="size-4 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                    </svg>
                                </summary>

                                <div class="grid gap-1 py-1 pl-5 text-sm">
                                    <a
                                        href="{{ route('admin.product-service.edit') }}"
                                        @class([
                                            'rounded-md px-3 py-2 transition',
                                            'bg-[#F7E8E3] font-semibold text-[#6B3038]' => $isProductOverview,
                                            'text-stone-600 hover:bg-stone-50' => ! $isProductOverview,
                                        ])
                                        @if ($isProductOverview) aria-current="page" @endif
                                    >
                                        Hero Produk &amp; Layanan
                                    </a>

                                    <a
                                        href="{{ route('admin.product-service.products.index') }}"
                                        @class([
                                            'rounded-md px-3 py-2 transition',
                                            'bg-[#F7E8E3] font-semibold text-[#6B3038]' => $isProductList,
                                            'text-stone-600 hover:bg-stone-50' => ! $isProductList,
                                        ])
                                        @if ($isProductList) aria-current="page" @endif
                                    >
                                        Kategori Produk
                                    </a>

                                    <details name="catalog-products-mobile" class="group" @if ($isProductDetail) open @endif>
                                        <summary
                                            @class([
                                                'flex cursor-pointer list-none items-center justify-between rounded-md px-3 py-2 transition',
                                                'bg-[#F7E8E3] font-semibold text-[#6B3038]' => $isProductDetail,
                                                'text-stone-600 hover:bg-stone-50' => ! $isProductDetail,
                                            ])
                                        >
                                            Detail Kategori Produk
                                            <svg class="size-4 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                            </svg>
                                        </summary>

                                        <div class="grid gap-1 py-1 pl-3">
                                            @forelse ($catalogProducts as $catalogProduct)
                                                <a
                                                    href="{{ route('admin.product-service.products.details.edit', [
                                                        'slug' => $catalogProduct->slug,
                                                        'section' => 'hero',
                                                    ]) }}"
                                                    @class([
                                                        'rounded-md px-3 py-2 transition',
                                                        'bg-[#F7E8E3] font-semibold text-[#6B3038]' => $activeProductSlug === $catalogProduct->slug,
                                                        'text-stone-600 hover:bg-stone-50' => $activeProductSlug !== $catalogProduct->slug,
                                                    ])
                                                    @if ($activeProductSlug === $catalogProduct->slug) aria-current="page" @endif
                                                >
                                                    {{ $catalogProduct->title }}
                                                </a>
                                            @empty
                                                <span class="px-3 py-2 text-stone-500">Belum ada produk</span>
                                            @endforelse
                                        </div>
                                    </details>

                                    <a
                                        href="{{ route('admin.product-service.services.index') }}"
                                        @class([
                                            'rounded-md px-3 py-2 transition',
                                            'bg-[#F7E8E3] font-semibold text-[#6B3038]' => $isServiceList,
                                            'text-stone-600 hover:bg-stone-50' => ! $isServiceList,
                                        ])
                                        @if ($isServiceList) aria-current="page" @endif
                                    >
                                        Layanan Kami
                                    </a>

                                    <details name="catalog-services-mobile" class="group" @if ($isServiceDetail) open @endif>
                                        <summary
                                            @class([
                                                'flex cursor-pointer list-none items-center justify-between rounded-md px-3 py-2 transition',
                                                'bg-[#F7E8E3] font-semibold text-[#6B3038]' => $isServiceDetail,
                                                'text-stone-600 hover:bg-stone-50' => ! $isServiceDetail,
                                            ])
                                        >
                                            Detail Layanan
                                            <svg class="size-4 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                            </svg>
                                        </summary>

                                        <div class="grid gap-1 py-1 pl-3">
                                            @forelse ($catalogServices as $catalogService)
                                                <a
                                                    href="{{ route('admin.product-service.services.details.edit', [
                                                        'slug' => $catalogService->slug,
                                                        'section' => 'hero',
                                                    ]) }}"
                                                    @class([
                                                        'rounded-md px-3 py-2 transition',
                                                        'bg-[#F7E8E3] font-semibold text-[#6B3038]' => $activeServiceSlug === $catalogService->slug,
                                                        'text-stone-600 hover:bg-stone-50' => $activeServiceSlug !== $catalogService->slug,
                                                    ])
                                                    @if ($activeServiceSlug === $catalogService->slug) aria-current="page" @endif
                                                >
                                                    {{ $catalogService->title }}
                                                </a>
                                            @empty
                                                <span class="px-3 py-2 text-stone-500">Belum ada layanan</span>
                                            @endforelse
                                        </div>
                                    </details>
                                </div>
                            </details>
                            {{-- Galeri Mobile --}}
                            <details
                                name="mobile-admin-pages"
                                @if (request()->routeIs('admin.gallery.*')) open @endif
                            >
                                <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 text-sm text-stone-700 hover:bg-stone-50">
                                    <span>Galeri</span>

                                    <svg
                                        class="size-4 transition"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                    </svg>
                                </summary>

                                <div class="grid gap-1 py-1 pl-5 text-sm">
                                    <a
                                        href="{{ route('admin.gallery.hero.edit') }}"
                                        @class([
                                            'rounded-md px-3 py-2 transition',
                                            'bg-[#F7E8E3] font-semibold text-[#6B3038]' => request()->routeIs('admin.gallery.hero.*'),
                                            'text-stone-600 hover:bg-stone-50' => ! request()->routeIs('admin.gallery.hero.*'),
                                        ])
                                        @if (request()->routeIs('admin.gallery.hero.*')) aria-current="page" @endif
                                    >
                                        Hero
                                    </a>

                                    <a
                                        href="{{ route('admin.gallery.photos.index') }}"
                                        @class([
                                            'rounded-md px-3 py-2 transition',
                                            'bg-[#F7E8E3] font-semibold text-[#6B3038]' => request()->routeIs('admin.gallery.photos.*'),
                                            'text-stone-600 hover:bg-stone-50' => ! request()->routeIs('admin.gallery.photos.*'),
                                        ])
                                        @if (request()->routeIs('admin.gallery.photos.*')) aria-current="page" @endif
                                    >
                                        Foto Galeri
                                    </a>
                                </div>
                            </details>

                            <details
                                name="mobile-admin-pages"
                                class="group"
                                @if (request()->routeIs('admin.contact.*')) open @endif
                            >
                                <summary
                                    @class([
                                        'flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 text-sm transition',
                                        'bg-[#F7E8E3] font-semibold text-[#6B3038]' => request()->routeIs('admin.contact.*'),
                                        'text-stone-700 hover:bg-stone-50' => ! request()->routeIs('admin.contact.*'),
                                    ])
                                >
                                    Kontak
                                    <svg class="size-4 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                    </svg>
                                </summary>

                                <div class="grid gap-1 py-1 pl-5 text-sm">
                                    @foreach ([
                                        'hero' => 'Hero',
                                        'informasi-kontak' => 'Informasi Kontak',
                                        'maps' => 'Maps',
                                    ] as $sectionKey => $label)
                                        <a
                                            href="{{ route('admin.contact.sections.edit', ['section' => $sectionKey]) }}"
                                            @class([
                                                'rounded-md px-3 py-2 transition',
                                                'bg-[#F7E8E3] font-semibold text-[#6B3038]' => request()->route('section') === $sectionKey
                                                    && request()->routeIs('admin.contact.sections.*'),
                                                'text-stone-600 hover:bg-stone-50' => request()->route('section') !== $sectionKey
                                                    || ! request()->routeIs('admin.contact.sections.*'),
                                            ])
                                            @if (request()->route('section') === $sectionKey && request()->routeIs('admin.contact.sections.*'))
                                                aria-current="page"
                                            @endif
                                        >
                                            {{ $label }}
                                        </a>
                                    @endforeach
                                </div>
                            </details>

                            <p class="px-3 pt-2 text-[10px] font-bold uppercase tracking-wider text-stone-400">
                                Komponen bersama
                            </p>

                            <a
                                href="{{ route('admin.cta.edit') }}"
                                @class([
                                    'rounded-lg px-3 py-2 text-sm transition',
                                    'bg-[#A94F56] font-semibold text-white' => request()->routeIs('admin.cta.*'),
                                    'text-stone-700 hover:bg-stone-50' => ! request()->routeIs('admin.cta.*'),
                                ])
                            >
                                CTA
                            </a>
                            <a
                                href="{{ route('admin.footer.edit') }}"
                                @class([
                                    'rounded-lg px-3 py-2 text-sm transition',
                                    'bg-[#A94F56] font-semibold text-white' => request()->routeIs('admin.footer.*'),
                                    'text-stone-700 hover:bg-stone-50' => ! request()->routeIs('admin.footer.*'),
                                ])
                            >
                                Footer
                            </a>

                            <a
                                href="{{ route('admin.navbar.edit') }}"
                                @class([
                                    'rounded-lg px-3 py-2 text-sm transition',
                                    'bg-[#A94F56] font-semibold text-white' => request()->routeIs('admin.navbar.*'),
                                    'text-stone-700 hover:bg-stone-50' => ! request()->routeIs('admin.navbar.*'),
                                ])
                                @if (request()->routeIs('admin.navbar.*')) aria-current="page" @endif
                            >
                                Navbar
                            </a>


                           <div class="mt-3 border-t border-stone-200 pt-3">
                                <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-stone-400">
                                    Komunikasi
                                </p>

                                <div class="space-y-1">
                                    <a
                                        href="{{ route('admin.contact-messages.index') }}"
                                        @class([
                                            'flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition',
                                            'bg-brand-cream font-semibold text-brand-wine' => request()->routeIs('admin.contact-messages.*'),
                                            'text-stone-700 hover:bg-stone-50' => ! request()->routeIs('admin.contact-messages.*'),
                                        ])
                                    >
                                        Pesan Masuk
                                    </a>

                                    <a
                                        href="{{ route('admin.contact-message-templates.edit') }}"
                                        @class([
                                            'flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition',
                                            'bg-brand-cream font-semibold text-brand-wine' => request()->routeIs('admin.contact-message-templates.*'),
                                            'text-stone-700 hover:bg-stone-50' => ! request()->routeIs('admin.contact-message-templates.*'),
                                        ])
                                    >
                                        Template Balasan WhatsApp
                                    </a>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t border-stone-200 pt-2">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full rounded-lg bg-[#A94F56] px-3 py-2.5 text-sm font-semibold text-white"
                                >
                                    Keluar
                                </button>
                            </form>
                        </nav>
                    </details>
                </div>
            </div>
        </header>

        <main class="px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <x-ui.flash-message />
            @yield('content')
        </main>
    </div>

        @stack('scripts')

    @auth
        <form id="auto-logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
            @csrf
        </form>

        <script>
            (() => {
                const timeoutMs = 30 * 60 * 1000;
                let logoutTimer;

                const resetLogoutTimer = () => {
                    clearTimeout(logoutTimer);

                    logoutTimer = setTimeout(() => {
                        document.getElementById('auto-logout-form')?.submit();
                    }, timeoutMs);
                };

                ['click', 'keydown', 'mousemove', 'scroll', 'touchstart'].forEach((eventName) => {
                    document.addEventListener(eventName, resetLogoutTimer, { passive: true });
                });

                resetLogoutTimer();
            })();
        </script>
    @endauth
</body>
</html>
