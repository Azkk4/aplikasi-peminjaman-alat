@props([
    'action',
    'placeholder' => 'Cari data...',
    'resetUrl' => null,
    'value' => request('search'),
])

<form action="{{ $action }}" method="GET" {{ $attributes->merge(['class' => 'flex w-full items-center gap-2 sm:w-auto']) }}>
    <div class="relative flex-1 sm:w-72">
        <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
        </svg>
        <input type="text" name="search" value="{{ $value }}" placeholder="{{ $placeholder }}"
            class="iv-input pl-9">
    </div>
    <x-ui.button type="submit" variant="outline" size="md">Cari</x-ui.button>
    @if($value && $resetUrl)
        <x-ui.button :href="$resetUrl" variant="ghost" size="md" title="Reset Pencarian">Reset</x-ui.button>
    @endif
</form>
