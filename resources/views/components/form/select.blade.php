@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
    'id' => null,
    'placeholder' => '--- Select ---',
    'required' => false,
    'disabled' => false,
    'multiple' => false,
    'errorBag' => 'default',
])

@php
    $id = $id ?? $name;
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $errorKey = rtrim($errorKey, '.');

    $selectedValues = array_map(
        'strval',
        (array) old($errorKey, $selected)
    );

    $bag = $errors->getBag($errorBag);

    $fieldName = $multiple
        ? $name . '[]'
        : $name;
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

    <select
        name="{{ $fieldName }}"
        id="{{ $id }}"

        @required($required)
        @disabled($disabled)
        @if($multiple) multiple @endif

        {{ $attributes->class([
            'form-select',
            'is-invalid' => $bag->has($errorKey)
        ]) }}
    >

        @if(!$multiple && $placeholder !== null)
            <option value="">
                {{ $placeholder }}
            </option>
        @endif

        @foreach($options as $key => $option)

            <option
                value="{{ $key }}"
                @selected(in_array((string) $key, $selectedValues, true))
            >
                {{ $option }}
            </option>

        @endforeach

    </select>

    @if($bag->has($errorKey))
        <div class="invalid-feedback">
            {{ $bag->first($errorKey) }}
        </div>
    @endif

</div>