@props([
    'items' => [],
])

@if (count($items))
    <section
        aria-label="Keunggulan produk"
        class="relative z-10 mx-auto -mt-10 w-[calc(100%-2rem)] max-w-7xl rounded-2xl bg-brand-cream px-5 py-6 shadow-xl ring-1 ring-black/5 sm:-mt-12 sm:px-8 sm:py-8 lg:px-10"
    >
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4 lg:gap-7">
            @foreach ($items as $item)
                <article class="flex items-start gap-3">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-brand-wine/10 text-brand-wine">
                        @switch($loop->index % 4)
                            @case(0)
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="size-6">
                                    <path d="M12 3 19 6v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                    <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                @break

                            @case(1)
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="size-6">
                                    <path d="m12 3 9 5-9 5-9-5 9-5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                    <path d="m3 12 9 5 9-5M3 16l9 5 9-5" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                </svg>
                                @break

                            @case(2)
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="size-6">
                                    <path d="m3 7 9-4 9 4-9 4-9-4Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                    <path d="M3 7v10l9 4 9-4V7M12 11v10" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                </svg>
                                @break

                            @default
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="size-6">
                                    <path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                    <circle cx="7.5" cy="18" r="1.8" stroke="currentColor" stroke-width="1.8" />
                                    <circle cx="17.5" cy="18" r="1.8" stroke="currentColor" stroke-width="1.8" />
                                </svg>
                        @endswitch
                    </span>

                    <div>
                        <h2 class="text-sm font-bold text-stone-900">
                            {{ data_get($item, 'title') }}
                        </h2>

                        <p class="mt-1 text-sm leading-5 text-stone-600">
                            {{ data_get($item, 'description') }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif