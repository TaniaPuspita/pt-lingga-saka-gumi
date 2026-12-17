{{-- Props: variant untuk menentukan warna badge. --}}
@props(['variant' => 'neutral'])

<span
    {{ $attributes->merge([
        'class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold',
    ])->class([
        'bg-stone-100 text-stone-600' => $variant === 'neutral',
        'bg-red-50 text-brand-red' => $variant === 'brand',
        'bg-amber-50 text-amber-700' => $variant === 'warning',
        'bg-emerald-50 text-emerald-700' => $variant === 'success',
    ]) }}
>
    {{ $slot }}
</span>