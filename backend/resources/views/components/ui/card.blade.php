@props([
    'as' => 'div',
    'padding' => 'md',
    'interactive' => false,
])

@php
    $paddings = [
        'none' => '',
        'sm' => 'p-4',
        'md' => 'p-5 sm:p-6',
        'lg' => 'p-6 sm:p-8',
    ];

    $classes = implode(' ', array_filter([
        'iv-card overflow-hidden',
        $interactive ? 'iv-card-interactive' : '',
        $paddings[$padding] ?? $paddings['md'],
    ]));
@endphp

<{{ $as }} {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</{{ $as }}>
