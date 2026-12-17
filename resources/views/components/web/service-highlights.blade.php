@props([
    'items' => [],
    'overlap' => true,
])

@if (count($items))
    <section
        @class([
            'bg-brand-cream px-5 sm:px-8',
            'pb-8 sm:pb-10' => $overlap,
            'py-6 sm:py-8' => ! $overlap,
        ])
    >
        <div
            @class([
                'relative z-10 mx-auto grid max-w-7xl gap-5 rounded-2xl bg-white p-5 shadow-lg ring-1 ring-black/5 sm:grid-cols-3 sm:gap-0 sm:p-6',
                '-mt-8' => $overlap,
            ])
        >
            @foreach ($items as $highlight)
                <article @class([
                    'flex items-start gap-3 sm:px-5',
                    'sm:pl-0' => $loop->first,
                    'sm:pr-0' => $loop->last,
                    'sm:border-r sm:border-stone-200' => ! $loop->last,
                ])>
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-red-50 text-brand-wine">
                        @switch($loop->iteration)
                            @case(1)
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="size-5">
                                    <path d="M4 5.75A2.75 2.75 0 0 1 6.75 3h10.5A2.75 2.75 0 0 1 20 5.75v7.5A2.75 2.75 0 0 1 17.25 16H9l-5 4v-6.5V5.75Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                    <path d="M8 8h8M8 11.5h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                </svg>
                                @break

                            @case(2)
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="size-5">
                                    <path d="M8 4.5h8M9 3h6a1 1 0 0 1 1 1v2H8V4a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                    <rect x="5" y="5" width="14" height="16" rx="2" stroke="currentColor" stroke-width="1.8" />
                                    <path d="m8 11 1.5 1.5L12 10M13.5 11h3M8 16l1.5 1.5L12 15M13.5 16h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                @break

                            @default
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="size-5">
                                    <path d="M3 13a9 9 0 0 1 18 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                                    <path d="M3 13v4a2 2 0 0 0 2 2h2v-7H5a2 2 0 0 0-2 1ZM21 13v4a2 2 0 0 1-2 2h-2v-7h2a2 2 0 0 1 2 1Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                </svg>
                        @endswitch
                    </span>

                    <div>
                        <h2 class="text-sm font-bold text-brand-wine">
                            {{ data_get($highlight, 'title') }}
                        </h2>

                        <p class="mt-1 text-sm leading-5 text-stone-600">
                            {{ data_get($highlight, 'description') }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif