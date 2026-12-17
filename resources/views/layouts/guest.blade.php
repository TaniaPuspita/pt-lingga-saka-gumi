<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo/lingga%20saka%20gumi.jpg') }}">

    <title>@yield('title', 'Masuk CMS | PT. Lingga Saka Gumi')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-brand-cream font-sans text-stone-900 antialiased">
    <main class="grid min-h-screen lg:grid-cols-2">
        {{-- Foto dan identitas perusahaan --}}
        <section class="relative flex min-h-[210px] flex-col justify-between overflow-hidden bg-brand-dark px-6 py-5 text-white sm:min-h-[250px] sm:px-10 sm:py-7 lg:min-h-screen lg:px-14 lg:py-10">
            <img
                src="{{ asset('images/beranda/hero_beranda.jpg') }}"
                alt=""
                aria-hidden="true"
                class="absolute inset-0 size-full object-cover object-center"
            >

            <div
                aria-hidden="true"
                class="absolute inset-0 bg-[#35191e]/75"
            ></div>

            <a
                href="{{ route('home') }}"
                class="relative z-10 inline-flex w-fit items-center gap-3 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                aria-label="Kembali ke halaman utama PT. Lingga Saka Gumi"
            >
                <x-ui.logo
                    alt="Logo PT. Lingga Saka Gumi"
                    class="size-12 shrink-0 rounded bg-white p-1"
                />

                <span class="text-sm font-bold sm:text-base">
                    PT. Lingga Saka Gumi
                </span>
            </a>

            <div class="relative z-10 mt-8 max-w-xl lg:mb-6">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-white/75 sm:text-sm">
                    Panel Administrator
                </p>

                <h1 class="mt-3 text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-5xl">
                    Kelola informasi perusahaan dengan mudah.
                </h1>

                <p class="mt-4 max-w-lg text-sm leading-6 text-white/80 sm:text-base sm:leading-7">
                    Perbarui informasi produk, layanan, dan dokumentasi PT. Lingga Saka Gumi melalui satu panel.
                </p>
            </div>

            <p class="relative z-10 mt-6 hidden text-xs text-white/65 lg:block">
                Mitra pengadaan terpercaya · Denpasar, Bali
            </p>
        </section>

        {{-- Form masuk --}}
        <section class="flex items-center justify-center px-5 py-8 sm:px-8 sm:py-10 lg:min-h-screen lg:px-12 lg:py-6">
            <div class="w-full max-w-md">
                <x-ui.flash-message
                    :status="session('status')"
                    :success="session('success')"
                    :error="session('error')"
                />

                @yield('content')

                <div class="mt-5 text-center">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center gap-2 rounded-md text-sm font-medium text-stone-600 transition hover:text-brand-wine focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-wine focus-visible:ring-offset-4"
                    >
                        <span aria-hidden="true"></span>
                        Kembali ke website
                    </a>

                    <p class="mt-2 text-xs leading-5 text-stone-500">
                        Halaman ini khusus untuk administrator PT. Lingga Saka Gumi.
                    </p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>