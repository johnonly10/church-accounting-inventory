@props(['name', 'label', 'value' => null, 'rows' => 3, 'maxlength' => 2000])

{{-- A field for longer text, over the full width of a form. --}}
<div class="staff-field staff-field--wide">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" maxlength="{{ $maxlength }}"
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
