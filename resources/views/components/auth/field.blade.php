{{-- Input with label, icon and error message. Password fields get a show/hide button. --}}
@props(['name', 'label', 'icon', 'type' => 'text', 'toggle' => 'password'])

@php
    $hasError = $errors->has($name);
@endphp

<div class="lp-field">
    <label for="{{ $name }}">
        <i class="fas {{ $icon }}" aria-hidden="true"></i>
        {{ $label }}
    </label>
    <div class="lp-field-wrap">
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" required
            @if ($type !== 'password') value="{{ old($name) }}" @endif
            @if ($hasError) aria-describedby="{{ $name }}-error" @endif
            {{ $attributes->class(['is-invalid' => $hasError]) }}>
        @if ($type === 'password')
            <button type="button" class="lp-pwd-toggle" data-password-toggle="{{ $toggle }}"
                aria-label="Show {{ $toggle }}" aria-pressed="false">
                <i class="fas fa-eye" aria-hidden="true"></i>
            </button>
        @endif
    </div>
    @error($name)
        <div class="lp-field-error" id="{{ $name }}-error" role="alert">
            <i class="fas fa-circle-exclamation" aria-hidden="true"></i>
            {{ $message }}
        </div>
    @enderror
</div>
