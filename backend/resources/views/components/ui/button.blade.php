@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'iconOnly' => false,
    'loading' => false,
])

@php
    $variants = [
        'primary' => 'bg-brand-600 text-white border border-transparent hover:bg-brand-700 shadow-xs focus-visible:ring-brand-600',
        'secondary' => 'bg-slate-900 text-white border border-transparent hover:bg-slate-800 shadow-xs focus-visible:ring-slate-900',
        'outline' => 'bg-white text-ink border border-line hover:bg-slate-50 hover:border-slate-300 shadow-2xs focus-visible:ring-brand-600',
        'ghost' => 'bg-transparent text-muted border border-transparent hover:bg-slate-100 hover:text-ink focus-visible:ring-brand-600',
        'danger' => 'bg-red-600 text-white border border-transparent hover:bg-red-700 shadow-xs focus-visible:ring-red-600',
        'danger-outline' => 'bg-white text-red-600 border border-red-200 hover:bg-red-50 hover:border-red-300 shadow-2xs focus-visible:ring-red-600',
        'success' => 'bg-emerald-600 text-white border border-transparent hover:bg-emerald-700 shadow-xs focus-visible:ring-emerald-600',
    ];

    $sizes = $iconOnly ? [
        'xs' => 'h-7 w-7 text-xs',
        'sm' => 'h-8 w-8 text-xs',
        'md' => 'h-9 w-9 text-sm',
        'lg' => 'h-10 w-10 text-sm',
    ] : [
        'xs' => 'px-2.5 py-1.5 text-xs',
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-5 py-2.5 text-sm',
    ];

    $classes = implode(' ', [
        'inline-flex items-center justify-center gap-2 rounded-lg font-medium transition duration-150 ease-out cursor-pointer select-none whitespace-nowrap',
        'active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2',
        'disabled:opacity-50 disabled:pointer-events-none',
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
    ]);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" @if($loading) data-loading="true" disabled @endif {{ $attributes->merge(['class' => $classes]) }}>
        <span class="iv-btn-spinner" aria-hidden="true"></span>
        {{ $slot }}
    </button>
@endif
