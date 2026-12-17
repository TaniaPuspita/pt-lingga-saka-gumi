{{-- Props: company data, section id, image details, hero text, and button settings. --}}
@props([
    'company',
    'id' => 'beranda',
    'image' => 'images/beranda/hero_beranda.jpg',
    'imageAlt' => 'Gudang dengan beragam produk untuk kebutuhan usaha',
    'eyebrow' => 'Mitra kebutuhan usaha Anda',
    'titleFirst' => 'Satu mitra untuk',
    'titleSecond' => 'beragam kebutuhan.',
    'description' => 'Dari konveksi dan tekstil hingga bahan konstruksi, perlengkapan rumah tangga, komputer, dan layanan pendukung usaha.',
    'primaryLabel' => 'Konsultasi via WhatsApp',
    'secondaryLabel' => 'Lihat Produk & Layanan',
    'secondaryHref' => '#produk',
    'secondaryArrow' => '',
    'showSecondary' => true,
])

<section
    {{ $attributes->merge([
        'id' => $id,
        'class' => 'relative isolate scroll-mt-6 overflow-hidden bg-stone-950',
    ]) }}
>
    <img
        src="{{ asset($image) }}"
        alt="{{ $imageAlt }}"
        fetchpriority="high"
        class="absolute inset-0 size-full object-cover object-[68%_center] sm:object-center"
    >

    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-black/10 sm:bg-gradient-to-r sm:from-black/85 sm:via-black/55 sm:to-black/10"></div>

    <div
        @class([
            'relative mx-auto flex min-h-[calc(100svh-6rem)] max-w-7xl px-5 pb-10 pt-24 sm:min-h-[calc(100svh-6.5rem)] sm:px-8',
            'items-end sm:items-center sm:py-16' => $contentPosition === 'center',
            'items-end sm:items-start sm:pb-16 sm:pt-16' => $contentPosition === 'top',
        ])
    >
        <div class="max-w-xl text-white">
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-white/80 sm:text-sm">
                {{ $eyebrow }}
            </p>

            <h1 class="mt-4 text-4xl font-bold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                {{ $titleFirst }}
                <span class="block">{{ $titleSecond }}</span>
            </h1>

            <p class="mt-4 max-w-lg text-sm leading-6 text-white/85 sm:mt-5 sm:text-base sm:leading-7">
                {{ $description }}
            </p>

            <div class="mt-6 flex flex-col gap-3 sm:mt-7 sm:flex-row">
                <a
                    href="https://wa.me/{{ $company['whatsapp'] }}"
                    class="inline-flex justify-center rounded-full bg-white px-5 py-3 text-sm font-semibold text-brand-dark transition hover:bg-stone-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                >
                    {{ $primaryLabel }}
                </a>

                @if ($showSecondary)
                    <a
                        href="{{ $secondaryHref }}"
                        class="inline-flex justify-center rounded-full border border-white/70 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    >
                        <span class="mr-2" aria-hidden="true">
                            {{ $secondaryArrow }}
                        </span>

                        {{ $secondaryLabel }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>