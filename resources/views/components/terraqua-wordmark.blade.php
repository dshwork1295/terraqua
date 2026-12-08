@props(['alt' => 'Terraqua'])

<img
    src="{{ asset('images/terraqua/wordmark-900.png') }}"
    alt="{{ $alt }}"
    width="900"
    height="152"
    {{ $attributes->class('h-auto shrink-0 bg-transparent') }}
>
