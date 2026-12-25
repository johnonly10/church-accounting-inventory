@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'options' => null,
    'placeholder' => null,
    'required' => false,
    'hint' => null,
    'wide' => false,
])

@php
    $current = old($name, $value);
    $hasError = $errors->has($name);
@endphp

<div @class(['staff-field', 'staff-field--wide' => $wide])>
    <label class="form-label" for="{{ $name }}">
        {{ $label }}
        @if ($required)
            <span class="text-danger" aria-hidden="true">*</span>
        @endif
    </label>

    @if ($options !== null)
        <select id="{{ $name }}" name="{{ $name }}" @required($required)
            {{ $attributes->class(['form-select', 'is-invalid' => $hasError]) }}>
            <option value="" @disabled($required) @selected(blank($current))>{{ $placeholder ?? 'Select' }}</option>
            @foreach ($options as $key => $text)
                <option value="{{ $key }}" @selected((string) $current === (string) $key)>{{ $text }}</option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ $current }}"
            placeholder="{{ $placeholder }}" @required($required)
            {{ $attributes->class(['form-control', 'is-invalid' => $hasError]) }}>
    @endif

    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    @if ($hint)
        <small class="staff-hint">{{ $hint }}</small>
    @endif
</div>
