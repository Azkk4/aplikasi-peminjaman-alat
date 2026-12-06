@props([
    'title',
    'subtitle' => null,
    'eyebrow' => null,
    'backUrl' => null,
    'backLabel' => 'Kembali',
])

<div {{ $attributes->merge(['class' => 'mb-6']) }}>
    @if($backUrl)
        <a href="{{ $backUrl }}" class="mb-3 inline-flex items-center gap-1.5 text-xs font-medium text-muted transition hover:text-ink">
            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
            </svg>
            <span>{{ $backLabel }}</span>
        </a>
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            @if($eyebrow)
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-600">{{ $eyebrow }}</p>
            @endif
            <h1 class="mt-0.5 text-xl font-semibold tracking-tight text-ink sm:text-2xl">{{ $title }}</h1>
            @if($subtitle)
                <p class="mt-1 text-sm text-muted">{{ $subtitle }}</p>
            @endif
        </div>

        @isset($actions)
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                {{ $actions }}
            </div>
        @endisset
    </div>
</div>
