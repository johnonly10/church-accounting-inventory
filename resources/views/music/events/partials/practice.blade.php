{{-- One practice on the form of a new event. $i is its number, or __i__ in the template. --}}
<div class="practice-row">
    <input type="hidden" name="practices[{{ $i }}][id]" value="{{ $row['id'] ?? '' }}">
    @foreach ([
        'date' => ['Date', 'date'],
        'from' => ['From', 'time'],
        'to' => ['To', 'time'],
        'location' => ['Place', 'text'],
    ] as $name => [$label, $type])
        <div class="practice-{{ $name }}">
            <label class="form-label" for="practice-{{ $i }}-{{ $name }}">{{ $label }}</label>
            <input type="{{ $type }}" id="practice-{{ $i }}-{{ $name }}" name="practices[{{ $i }}][{{ $name }}]" value="{{ $row[$name] ?? '' }}"
                @class(['form-control', 'is-invalid' => $errors->has("practices.{$i}.{$name}")]) maxlength="255" required>
            @error("practices.{$i}.{$name}")
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    @endforeach
    <button type="button" class="staff-btn staff-btn--plain" data-practice-remove title="Remove" aria-label="Remove this practice"><i class="fas fa-times"></i></button>
</div>
