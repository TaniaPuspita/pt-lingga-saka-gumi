{{-- Props: data perusahaan dan konten section Tentang Kami di Beranda. --}}
@props([
    'company',
    'eyebrow',
    'title',
    'description',
    'image',
    'imageAlt',
    'location',
    'buttonLabel',
])

<section {{ $attributes->merge([
    'id' => 'tentang',
    'class' => 'scroll-mt-6 bg-brand-wine text-white',
]) }}>
    <div class="mx-auto grid max-w-7xl gap-8 px-5 py-10 sm:px-8 sm:py-14 md:grid-cols-2 md:items-center md:gap-12">
        <div>
            <p class="text-xs font-bold uppercase tracking-tight text-brand-cream sm:text-sm">
                {{ $eyebrow }}
            </p>

            <img
                src="{{ $image }}"
                alt="{{ $imageAlt }}"
                loading="lazy"
                class="mt-4 aspect-[4/3] w-full rounded-2xl object-cover shadow-lg shadow-black/20"
            >
        </div>

        <div>
            <h2 class="text-2xl font-bold leading-tight tracking-tight sm:text-3xl">
                {{ $title }}
            </h2>

            <p class="mt-4 text-sm leading-6 text-white/85 sm:text-base sm:leading-7">
                {{ $description }}
            </p>

            <p class="mt-4 text-sm text-white/75">
                {{ $location }}
            </p>

            <a
                href="{{ route('about') }}"
                class="mt-5 inline-flex items-center gap-2 rounded-full bg-brand-cream px-5 py-3 text-sm font-semibold text-brand-wine transition hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-brand-wine"
            >
                {{ $buttonLabel }}
                <span aria-hidden="true"></span>
            </a>
        </div>
    </div>
</section>