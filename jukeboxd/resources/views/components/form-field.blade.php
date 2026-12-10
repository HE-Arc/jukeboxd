@props([
    'name',
    'label',
    'type' => 'text',
    'id' => null,
    'value' => null,
    'bag' => 'default',
    'danger' => false,
])

@php
    $fieldId = $id ?? $name;
    $errorId = str_replace('_', '-', $fieldId) . '-error';
    $hasError = $errors->getBag($bag)->has($name);
@endphp

<div>
    <label for="{{ $fieldId }}" class="form-label">{{ $label }}</label>
    <input type="{{ $type }}"
           id="{{ $fieldId }}"
           name="{{ $name }}"
           @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
           @if ($hasError) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
           {{ $attributes->merge(['class' => 'form-input' . ($danger ? ' form-input-danger' : '')]) }}>
    @error($name, $bag)
        <p id="{{ $errorId }}" class="form-error">{{ $message }}</p>
    @enderror
</div>
