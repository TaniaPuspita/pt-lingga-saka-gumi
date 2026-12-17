@props([
    'label',
    'name',
    'rows' => 4,
    'required' => false,
    'hint' => null,
])

<div>
    <label for="{{ $name }}" class="mb-2 block text-sm font-semibold text-stone-800">
        {{ $label }}
        @if ($required)
            <span class="text-brand-red" aria-hidden="true">*</span>
        @endif
    </label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @required($required)
        {{ $attributes->class([
            'w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 shadow-sm outline-none transition',
            'focus:border-brand-wine focus:ring-4 focus:ring-brand-wine/10',
            'placeholder:text-stone-400',
        ]) }}
    >{{ old($name, $slot->isEmpty() ? '' : $slot) }}</textarea>

    @if ($hint)
        <p class="mt-1.5 text-xs leading-5 text-stone-500">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>