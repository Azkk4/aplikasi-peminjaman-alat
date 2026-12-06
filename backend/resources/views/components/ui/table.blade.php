@props([
    'title' => null,
    'description' => null,
    'minWidth' => null,
])

<div {{ $attributes->merge(['class' => 'iv-card overflow-hidden']) }}>
    @if($title || isset($toolbar))
        <div class="flex flex-col gap-3 border-b border-line bg-white px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
            @if($title)
                <div class="min-w-0">
                    <h2 class="text-base font-semibold text-ink">{{ $title }}</h2>
                    @if($description)
                        <p class="mt-0.5 text-xs text-muted">{{ $description }}</p>
                    @endif
                </div>
            @endif

            @isset($toolbar)
                <div class="flex w-full flex-col gap-2.5 sm:flex-row sm:items-center lg:w-auto">
                    {{ $toolbar }}
                </div>
            @endisset
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="iv-table {{ $minWidth }}">
            {{ $slot }}
        </table>
    </div>

    @isset($pagination)
        @if(trim($pagination) !== '')
            <div class="border-t border-line bg-slate-50/60 px-5 py-3.5">
                {{ $pagination }}
            </div>
        @endif
    @endisset
</div>
