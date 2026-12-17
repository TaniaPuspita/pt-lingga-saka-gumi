{{-- Props: label (optional), labelClass, disabled, inputWidth (full/three-quarter), errorMessages; forwards remaining input attributes. --}}
@props([
    'label' => null,
    'labelClass' => 'block text-sm font-medium text-gray-700',
    'disabled' => false,
    'inputWidth' => 'full',
    'errorMessages' => null,
])

@php
    $widthClass = match ($inputWidth) {
        'three-quarter' => 'w-3/4',
        default => 'w-full',
    };
@endphp

<div>
    @if ($label)
        <label
            for="{{ $attributes->get('id') ?? $attributes->get('name') }}"
            class="{{ $labelClass }}"
        >
            {{ $label }}
        </label>
    @endif

    <input
        @disabled($disabled)
        {{ $attributes->merge([
            'class' => 'mt-1 block rounded-md border-gray-300 shadow-sm focus:border-brand-red focus:ring-brand-red '.$widthClass,
        ]) }}
    >

    @if ($errorMessages !== null)
        @foreach ($errorMessages as $message)
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @endforeach
    @else
        @error($attributes->get('name'))
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    @endif
</div>