@props([
    'title',
    'description',
    'href',
    'status' => 'Kelola halaman',
])

<a
    href="{{ $href }}"
    id="{{ $attributes->get('id') }}"
    {{ $attributes->except('id') }}
    class="group block rounded-xl border border-[#EADDD6] bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-[#D99A91] hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#A94F56] focus-visible:ring-offset-2 sm:p-5"
>
    <div class="flex items-start justify-between gap-3">
        <span
            class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-[#FBE9E5] text-[#A94F56]"
            aria-hidden="true"
        >
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <rect x="4" y="3" width="16" height="18" rx="2"/>
                <path stroke-linecap="round" d="M8 8h8M8 12h8M8 16h5"/>
            </svg>
        </span>

        <span class="rounded-full bg-[#FFF3EF] px-2.5 py-1 text-[10px] font-semibold text-[#8A454B]">
            {{ $status }}
        </span>
    </div>

    <h3 class="mt-4 text-base font-bold text-[#6B3038]">
        {{ $title }}
    </h3>

    <p class="mt-2 text-sm leading-6 text-stone-600">
        {{ $description }}
    </p>
</a>