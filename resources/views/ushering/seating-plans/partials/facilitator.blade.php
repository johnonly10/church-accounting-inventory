{{-- One person on the form. Needs $i, $row and $people. --}}
<tr>
    <td data-label="Person">
        <select class="form-select" name="facilitators[{{ $i }}][user_id]" aria-label="Person" required>
            <option value="">Select a person</option>
            @foreach ($people as $id => $name)
                <option value="{{ $id }}" @selected((string) ($row['user_id'] ?? '') === (string) $id)>{{ $name }}</option>
            @endforeach
        </select>
    </td>
    <td data-label="Duty"><input type="text" class="form-control" name="facilitators[{{ $i }}][duty]" value="{{ $row['duty'] ?? '' }}" aria-label="Duty" placeholder="Main door" maxlength="255"></td>
    <td data-label="From"><input type="time" class="form-control" name="facilitators[{{ $i }}][time_from]" value="{{ substr($row['time_from'] ?? '', 0, 5) }}" aria-label="From"></td>
    <td data-label="To"><input type="time" class="form-control" name="facilitators[{{ $i }}][time_to]" value="{{ substr($row['time_to'] ?? '', 0, 5) }}" aria-label="To"></td>
    <td class="staff-actions">
        <button type="button" class="btn btn-sm btn-outline-danger border-0" title="Remove person" aria-label="Remove person" data-remove-person>
            <i class="fas fa-trash"></i>
        </button>
    </td>
</tr>
