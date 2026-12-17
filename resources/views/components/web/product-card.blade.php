{{-- Props: gambar, teks alternatif, judul, deskripsi, dan tautan detail opsional. --}}
@props([
    'image',
    'alt',
    'title',
    'description',
    'href' => null,
])

<article {{ $attributes->merge([
    'class' => 'group flex h-full flex-col overflow-hidden rounded-2xl bg-white text-stone-900 shadow-sm ring-1 ring-stone-900/5 transition duration-300 hover:-translate-y-1 hover:shadow-xl',
]) }}>
    <div class="overflow-hidden">
        <img
            src="{{ asset($image) }}"
            alt="{{ $alt }}"
            loading="lazy"
            class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105"
        >
    </div>

    <div class="flex flex-1 flex-col p-4 sm:p-5">
        <h3 class="line-clamp-2 min-h-10 text-sm font-bold leading-5 sm:text-base">
            {{ $title }}
        </h3>

        <p class="mt-2 line-clamp-2 min-h-10 text-xs leading-5 text-stone-600 sm:text-sm">
            {{ $description }}
        </p>

        @if ($href)
            <a
                href="{{ $href }}"
                class="mt-auto inline-flex w-fit rounded-sm pt-4 text-xs font-semibold text-brand-red transition-colors hover:text-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red sm:text-sm"
            >
                Lihat selengkapnya
            </a>
        @endif
    </div>
</article>