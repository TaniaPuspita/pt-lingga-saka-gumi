{{-- Props: variant (primary, secondary, danger), type (button, submit, reset). --}}
@props([
    'variant' => 'primary',
    'type' => 'submit',
])

<button
    {{ $attributes->merge(['type' => $type])->class([
        'inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-semibold transition focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:pointer-events-none disabled:opacity-50',
        'bg-brand-red text-white hover:bg-brand-dark focus:ring-brand-red' => $variant === 'primary',
        'border border-stone-300 bg-white text-stone-700 hover:bg-stone-50 focus:ring-stone-400' => $variant === 'secondary',
        'bg-red-700 text-white hover:bg-red-800 focus:ring-red-500' => $variant === 'danger',
    ]) }}
>
    {{ $slot }}
</button>