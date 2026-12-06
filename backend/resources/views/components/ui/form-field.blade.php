@props([
    'label',
    'for' => null,
    'name' => null,
    'required' => false,
    'hint' => null,
])

<div {{ $attributes->merge(['class' => 'space-y-1.5']) }}>
    <label @if($for) for="{{ $for }}" @endif class="block text-sm font-medium text-ink">
        <span>{{ $label }}</span>
        @if($required)
            <span class="text-danger" aria-hidden="true">*</span>
        @endif
    </label>

    {{ $slot }}

    @if($hint)
        <p class="text-xs text-muted">{{ $hint }}</p>
    @endif

    @if($name)
        @include('components.field-error', ['field' => $name])
    @endif
</div>
