@props([
    'error' => false,
])

@php
    $fieldName = $attributes->get('name');
    $hasError = $error || ($fieldName && isset($errors) && $errors->has($fieldName));
@endphp

<textarea {{ $attributes->merge(['class' => 'iv-textarea' . ($hasError ? ' iv-input-error' : '')]) }}>{{ $slot }}</textarea>
