@php
    $groups = collect(\App\Models\Staff\RevenueCashCount::DENOMINATIONS)->groupBy('group', true);
@endphp

<div class="staff-field--wide">
    <p class="staff-form-note">Type how many of each bill and coin there are. Leave a box empty if there is none.</p>

    <div class="staff-count-groups" id="cash-count">
        @foreach ($groups as $group => $denominations)
            <table class="table staff-count-table">
                <thead>
                    <tr>
                        <th>{{ $group }}</th>
                        <th class="staff-amount">Pieces</th>
                        <th class="staff-amount">Value</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($denominations as $field => $denomination)
                        <tr data-value="{{ $denomination['value'] }}">
                            <td><label for="{{ $field }}">{{ $denomination['label'] }}</label></td>
                            <td>
                                <input type="number" id="{{ $field }}" name="{{ $field }}" min="0" step="1"
                                    inputmode="numeric" placeholder="0" value="{{ old($field, ($count->$field ?? 0) ?: '') }}"
                                    class="form-control @error($field) is-invalid @enderror">
                                @error($field)
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </td>
                            <td class="staff-amount" data-subtotal>₱0.00</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    </div>

    <div class="staff-running-total" aria-live="polite">
        <span class="staff-muted">Total counted</span>
        <strong id="cash-total">₱0.00</strong>
    </div>
</div>

@push('scripts')
    <script>
        (function() {
            const table = document.getElementById('cash-count');
            const total = document.getElementById('cash-total');
            const peso = new Intl.NumberFormat('en-PH', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            function refresh() {
                let centavos = 0;

                table.querySelectorAll('[data-value]').forEach(function(row) {
                    const pieces = parseInt(row.querySelector('input').value, 10) || 0;
                    const value = Math.round(row.dataset.value * 100) * pieces;
                    row.querySelector('[data-subtotal]').textContent = '₱' + peso.format(value / 100);
                    centavos += value;
                });

                total.textContent = '₱' + peso.format(centavos / 100);
            }

            table.addEventListener('input', refresh);
            table.addEventListener('wheel', function(event) {
                if (event.target === document.activeElement) event.target.blur();
            }, {
                passive: true
            });
            refresh();
        })();
    </script>
@endpush
