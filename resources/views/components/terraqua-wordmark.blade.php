@props(['alt' => 'Terraqua'])

<img
    src="{{ asset('images/terraqua/wordmark.png') }}"
    alt="{{ $alt }}"
    width="2990"
    height="504"
    {{ $attributes->class('h-auto shrink-0 bg-transparent') }}
>
