@props([
    'error' => false,
])

@php
    $fieldName = $attributes->get('name');
    $hasError = $error || ($fieldName && isset($errors) && $errors->has($fieldName));
@endphp

<select {{ $attributes->merge(['class' => 'iv-select' . ($hasError ? ' iv-input-error' : '')]) }}>
    {{ $slot }}
</select>
