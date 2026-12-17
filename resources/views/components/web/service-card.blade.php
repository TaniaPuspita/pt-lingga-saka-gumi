{{-- Props: foto, kategori jasa, judul, deskripsi, proses, dan tautan konsultasi. --}}
@props([
    'image',
    'alt',
    'title',
    'description',
    'category' => 'Jasa',
    'process' => null,
    'href' => null,
    'linkLabel' => 'Konsultasikan layanan',
])

<article {{ $attributes->merge([
    'class' => 'group h-full overflow-hidden rounded-2xl bg-white text-stone-900 shadow-sm ring-1 ring-stone-900/5 transition duration-300 hover:-translate-y-1 hover:shadow-lg',
]) }}>
    <div class="grid h-full sm:grid-cols-[160px_minmax(0,1fr)]">
        <img
            src="{{ asset($image) }}"
            alt="{{ $alt }}"
            loading="lazy"
            class="h-48 w-full object-cover sm:h-full sm:min-h-56"
        >

        <div class="flex flex-col p-5">
            <span class="w-fit rounded-full bg-red-100 px-3 py-1 text-xs font-bold uppercase tracking-wide text-brand-red">
                {{ $category }}
            </span>

            <h3 class="mt-3 text-lg font-bold text-brand-wine">
                {{ $title }}
            </h3>

            <p class="mt-2 text-sm leading-5 text-stone-600">
                {{ $description }}
            </p>

            @if ($process)
                <p class="mt-3 text-xs font-medium leading-5 text-stone-500">
                    {{ $process }}
                </p>
            @endif

            @if ($href)
                <a
                    href="{{ $href }}"
                    class="mt-4 inline-flex w-fit items-center font-semibold text-brand-red transition hover:text-brand-wine focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
                >
                    {{ $linkLabel }}
                    <span class="ml-1" aria-hidden="true"></span>
                </a>
            @endif
        </div>
    </div>
</article>