@props([
    'label',
    'name',
    'current' => null,
    'alt' => null,
    'hint' => 'Format JPG, PNG, atau WebP. Maksimal 5 MB.',
])

<div>
    <label for="{{ $name }}" class="mb-2 block text-sm font-semibold text-stone-800">
        {{ $label }}
    </label>

    @if ($current)
        <div class="mb-3 overflow-hidden rounded-xl border border-stone-200 bg-stone-50">
            <img
                src="{{ asset('storage/'.$current) }}"
                alt="{{ $alt ?: $label }}"
                class="h-44 w-full object-cover"
            >
        </div>
    @endif

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="file"
        accept="image/jpeg,image/png,image/webp"
        {{ $attributes->class([
            'block w-full rounded-xl border border-stone-300 bg-white text-sm text-stone-700 shadow-sm',
            'file:mr-4 file:border-0 file:bg-brand-wine file:px-4 file:py-3',
            'file:font-semibold file:text-white hover:file:bg-brand-dark',
            'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-wine',
        ]) }}
    >

    <p class="mt-1.5 text-xs leading-5 text-stone-500">{{ $hint }}</p>

    @error($name)
        <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>