@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'id' => null,
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'errorBag' => 'default',
])

@php
    $id = $id ?? $name;
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $errorKey = rtrim($errorKey, '.');
    $bag = $errors->getBag($errorBag);
@endphp

<div class="form-group">

    @if($label)
        <label for="{{ $id }}" class="form-label">
            {{ $label }}

            @if($required)
                <span class="required">*</span>
            @endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $id }}"
        value="{{ in_array($type, ['password', 'file']) ? '' : old($errorKey, $value) }}"
        placeholder="{{ $placeholder }}"

        @required($required)
        @disabled($disabled)
        @readonly($readonly)

        {{ $attributes->class([
            'form-control',
            'is-invalid' => $bag->has($errorKey)
        ]) }}
    >

    @if($bag->has($errorKey))
        <div class="invalid-feedback">
            {{ $bag->first($errorKey) }}
        </div>
    @endif

</div>