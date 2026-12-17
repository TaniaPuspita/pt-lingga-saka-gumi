{{-- Props: alt (default PT. Lingga Saka Gumi); accepts image attributes. --}}
@props(['alt' => 'PT. Lingga Saka Gumi'])

<img
    src="{{ asset('images/logo/lingga saka gumi.jpg') }}"
    alt="{{ $alt }}"
    {{ $attributes->merge(['class' => 'object-contain']) }}
>