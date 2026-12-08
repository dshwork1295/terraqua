@props(['name'])

<svg {{ $attributes->class('size-6') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('pond')
            <path d="M3 6h18M3 12c2.25 0 2.25-2 4.5-2s2.25 2 4.5 2 2.25-2 4.5-2 2.25 2 4.5 2M3 18c2.25 0 2.25-2 4.5-2s2.25 2 4.5 2 2.25-2 4.5-2 2.25 2 4.5 2"/>
            @break
        @case('shield')
            <path d="M12 22s7-3.5 7-10V5l-7-3-7 3v7c0 6.5 7 10 7 10Z M9 12l2 2 4-4"/>
            @break
        @case('shrimp')
            <path d="M3 9c2-3 5-5 9-5 5 0 8 3 8 7 0 4-3 6-8 6h-1l-2 3-3-2 2-4h5a3 3 0 0 0 0-6H5L2 6m10-2 1 4m4-3-2 4m5 2-4 1m2 4-3-2"/>
            <circle cx="8" cy="6.4" r=".45" fill="currentColor"/>
            @break
        @case('leaf')
            <path d="M5 20C5 11 10 5 20 4c0 10-5 15-12 15m-3 1 9-9M4 13C2 11 2 7 3 5c4 1 7 4 7 8"/>
            @break
        @case('people')
            <circle cx="9" cy="8" r="3"/><path d="M3 21v-2a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5v2m1-16a3 3 0 0 1 0 6m2 3a5 5 0 0 1 4 5v2"/>
            @break
        @case('pin')
            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>
            @break
    @endswitch
</svg>
