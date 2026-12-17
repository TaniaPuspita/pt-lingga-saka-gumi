{{-- Props: title, description, actionHref, dan actionLabel. --}}
@props([
    'title',
    'description' => null,
    'actionHref' => null,
    'actionLabel' => null,
])

<header {{ $attributes->merge([
    'class' => 'mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between',
]) }}>
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-brand-wine sm:text-3xl">
            {{ $title }}
        </h1>

        @if ($description)
            <p class="mt-2 max-w-2xl text-sm leading-6 text-stone-600 sm:text-base">
                {{ $description }}
            </p>
        @endif
    </div>

    @if ($actionHref && $actionLabel)
        <a
            href="{{ $actionHref }}"
            class="inline-flex items-center justify-center rounded-lg bg-brand-red px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-red focus-visible:ring-offset-2"
        >
            {{ $actionLabel }}
        </a>
    @endif
</header>