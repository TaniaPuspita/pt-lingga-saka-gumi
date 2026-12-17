{{-- Props: data perusahaan dan nama halaman yang sedang aktif. --}}
@props([
    'company',
    'currentPage' => 'home',
])

@php
    $navbarCompanyName = $navbarContent->company_name ?: $company['name'];
    $navbarLogoAlt = $navbarContent->logo_alt ?: 'Logo '.$navbarCompanyName;

    $navigationLinks = [
        [
            'key' => 'home',
            'label' => $navbarContent->home_label ?: 'Beranda',
            'href' => route('home').'#beranda',
        ],
        [
            'key' => 'about',
            'label' => $navbarContent->about_label ?: 'Tentang Kami',
            'href' => route('about'),
        ],
        [
            'key' => 'products',
            'label' => $navbarContent->products_label ?: 'Produk & Layanan',
            'href' => route('products'),
        ],
        [
            'key' => 'gallery',
            'label' => $navbarContent->gallery_label ?: 'Galeri',
            'href' => route('gallery'),
        ],
        [
            'key' => 'contact',
            'label' => $navbarContent->contact_label ?: 'Kontak',
            'href' => route('contact'),
        ],
    ];
@endphp

<header class="sticky top-0 z-50">
    @if ($navbarContent->announcement_enabled)
        <div class="bg-brand-dark px-4 py-2 text-center text-[10px] font-semibold tracking-[0.12em] text-white sm:text-xs">
            {{ $navbarContent->announcement_text }}
        </div>
    @endif

    <nav
        aria-label="Navigasi utama"
        class="border-b border-stone-200 bg-white/95 shadow-sm backdrop-blur-md"
    >
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-8 sm:py-4">
            <a
                href="{{ route('home') }}#beranda"
                class="flex min-w-0 items-center gap-2.5 rounded-md font-bold text-stone-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red"
                aria-label="{{ $navbarCompanyName }} — Beranda"
            >
                @if ($navbarContent->logo_path)
                    <img
                        src="{{ asset('storage/'.$navbarContent->logo_path) }}"
                        alt="{{ $navbarLogoAlt }}"
                        class="size-10 shrink-0 object-contain"
                    >
                @else
                    <x-ui.logo
                        :alt="$navbarLogoAlt"
                        class="size-10 shrink-0"
                    />
                @endif

                <span class="truncate text-xs sm:text-sm">
                    {{ $navbarCompanyName }}
                </span>
            </a>

            {{-- Navigasi desktop --}}
            <div class="ml-auto mr-4 hidden items-center gap-7 lg:flex">
                @foreach ($navigationLinks as $link)
                    <a
                        href="{{ $link['href'] }}"
                        @if ($currentPage === $link['key']) aria-current="page" @endif
                        @class([
                            'relative py-2 text-sm font-medium text-stone-700 transition-colors duration-200 hover:text-brand-red focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-4',
                            'font-semibold text-brand-red' => $currentPage === $link['key'],
                        ])
                    >
                        {{ $link['label'] }}

                        @if ($currentPage === $link['key'])
                            <span
                                aria-hidden="true"
                                class="absolute inset-x-0 -bottom-1 h-0.5 rounded-full bg-brand-red"
                            ></span>
                        @endif
                    </a>
                @endforeach
            </div>

            <a
                href="https://wa.me/{{ $company['whatsapp'] }}"
                class="hidden shrink-0 rounded-full bg-brand-red px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-brand-dark hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2 sm:inline-flex"
            >
                {{ $navbarContent->contact_button_label }}
            </a>

            {{-- Navigasi mobile --}}
            <details class="relative lg:hidden">
                <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg border border-stone-300 px-3 py-2 text-sm font-semibold text-stone-800 transition hover:border-brand-red hover:text-brand-red focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red">
                    Menu
                    <span aria-hidden="true">☰</span>
                </summary>

                <div class="absolute right-0 top-12 z-50 grid w-60 gap-1 rounded-xl border border-stone-200 bg-white p-3 shadow-xl shadow-stone-900/10">
                    @foreach ($navigationLinks as $link)
                        <a
                            href="{{ $link['href'] }}"
                            @if ($currentPage === $link['key']) aria-current="page" @endif
                            @class([
                                'rounded-lg px-3 py-2.5 text-sm font-medium text-stone-700 transition-colors duration-200 hover:bg-red-50 hover:text-brand-red focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red',
                                'bg-red-50 font-semibold text-brand-red' => $currentPage === $link['key'],
                            ])
                        >
                            {{ $link['label'] }}
                        </a>
                    @endforeach

                    <a
                        href="https://wa.me/{{ $company['whatsapp'] }}"
                        class="mt-2 rounded-full bg-brand-red px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
                    >
                        {{ $navbarContent->contact_button_label }}
                    </a>
                </div>
            </details>
        </div>
    </nav>
</header>