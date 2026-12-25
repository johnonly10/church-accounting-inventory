<tr data-row>
    <td class="staff-entry-number" data-number></td>
    <td>
        <input type="text" name="revenues[{{ $i }}][name]" value="{{ $name }}" maxlength="255" aria-label="Name"
            placeholder="Optional" autocomplete="off" data-name
            class="form-control @error("revenues.{$i}.name") is-invalid @enderror">
        @error("revenues.{$i}.name")
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </td>
    <td class="staff-entry-amount">
        <input type="number" name="revenues[{{ $i }}][amount]" value="{{ $amount }}" min="0" step="0.01"
            inputmode="decimal" placeholder="0.00" aria-label="Amount" required data-amount
            class="form-control @error("revenues.{$i}.amount") is-invalid @enderror">
        @error("revenues.{$i}.amount")
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </td>
    <td class="staff-actions">
        <button type="button" class="btn btn-sm btn-outline-danger border-0" title="Remove row" aria-label="Remove row"
            data-remove>
            <i class="fas fa-trash"></i>
        </button>
    </td>
</tr>
