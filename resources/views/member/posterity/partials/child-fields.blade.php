{{-- The details of a child. Needs $child or null, and $required: false when another child can be chosen instead. --}}
@foreach ([
    'name' => ['Full name of the child', 'text', 255, null],
    'birthdate' => ['Birthdate', 'date', null, null],
    'emergency_contact' => ['Emergency contact', 'text', 255, 'Who we call when you cannot be reached.'],
    'emergency_number' => ['Emergency number', 'tel', 50, null],
] as $field => [$label, $type, $max, $hint])
    <div class="mp-field">
        <label for="{{ $field }}">{{ $label }}</label>
        <input type="{{ $type }}" class="pp-field" id="{{ $field }}" name="{{ $field }}"
            value="{{ old($field, $field === 'birthdate' ? $child?->birthdate->format('Y-m-d') : $child?->$field) }}"
            @if ($max) maxlength="{{ $max }}" @endif @required($required) @error($field) aria-invalid="true" @enderror>
        @error($field)
            <p class="mp-error">{{ $message }}</p>
        @enderror
        @if ($hint)
            <p class="mp-hint">{{ $hint }}</p>
        @endif
    </div>
@endforeach
<div class="mp-field">
    <label for="medical_notes">Allergies, medicine or other medical notes</label>
    <textarea class="pp-field" id="medical_notes" name="medical_notes" rows="3" maxlength="2000"
        style="height: auto; padding-top: 12px; padding-bottom: 12px" @error('medical_notes') aria-invalid="true" @enderror>{{ old('medical_notes', $child?->medical_notes) }}</textarea>
    @error('medical_notes')
        <p class="mp-error">{{ $message }}</p>
    @enderror
    <p class="mp-hint">Optional. Only the posterity team sees this, to keep your child safe.</p>
    <label class="mp-check" style="margin-top: 10px"><input type="checkbox" name="health_consent" value="1" @checked(old('health_consent'))> I am the parent or guardian. If I write medical notes, I agree that the church keeps them to take care of my child, as the <a href="{{ route('privacy') }}#children" target="_blank">Privacy Policy</a> says.</label>
    @error('health_consent')
        <p class="mp-error">{{ $message }}</p>
    @enderror
</div>
