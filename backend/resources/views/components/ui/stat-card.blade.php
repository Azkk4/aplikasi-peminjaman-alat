@props([
    'label',
    'value',
    'tone' => 'brand',
    'hint' => null,
])

@php
    $toneStyles = [
        'brand' => 'bg-brand-50 text-brand-600 ring-brand-100',
        'neutral' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'success' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
        'warning' => 'bg-amber-50 text-amber-600 ring-amber-100',
        'danger' => 'bg-red-50 text-red-600 ring-red-100',
    ];

    $valueToneStyles = [
        'brand' => 'text-ink',
        'neutral' => 'text-ink',
        'success' => 'text-emerald-700',
        'warning' => 'text-amber-700',
        'danger' => 'text-red-700',
    ];

    $iconBadgeClass = $toneStyles[$tone] ?? $toneStyles['brand'];
    $valueClass = $valueToneStyles[$tone] ?? $valueToneStyles['brand'];
@endphp

<div {{ $attributes->merge(['class' => 'iv-card p-5']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-xs font-medium uppercase tracking-wider text-muted">{{ $label }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl {{ $valueClass }}">{{ $value }}</p>
            @if($hint)
                <p class="mt-1.5 text-xs text-muted">{{ $hint }}</p>
            @endif
        </div>
        @isset($icon)
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ring-1 {{ $iconBadgeClass }}" aria-hidden="true">
                {{ $icon }}
            </div>
        @endisset
    </div>
</div>
