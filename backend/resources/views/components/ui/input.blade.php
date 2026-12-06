@props([
    'error' => false,
])

@php
    $fieldName = $attributes->get('name');
    $hasError = $error || ($fieldName && isset($errors) && $errors->has($fieldName));
@endphp

<input {{ $attributes->merge(['class' => 'iv-input' . ($hasError ? ' iv-input-error' : '')]) }}>
