@extends('layouts.staff')

@php
    // After a mistake, every row comes back as it was typed.
    // Row numbers are kept, because the error messages point to them.
    $rows = old('revenues') ?: [['name' => '', 'amount' => '']];
@endphp

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Add Revenue" home="Revenue" :home-route="route('staff.revenues.index')" :action="route('staff.revenues.store')"
            submit="Save revenue" id="revenue-form">
            <x-staff.field name="collection_date" label="Collection date" type="date"
                :value="now('Asia/Manila')->toDateString()" required />
            <x-staff.field name="revenue_type_id" label="Revenue type" :options="$revenueTypes->pluck('name', 'id')"
                placeholder="Select a type" required />
            <x-staff.field name="beneficiary" label="Beneficiary" value="general" :options="\App\Models\Staff\Revenue::getBeneficiaryOptions()"
                placeholder="Select a beneficiary" required />
            <x-staff.field name="payment_method" label="Payment" value="cash" :options="\App\Models\Staff\Revenue::getPaymentOptions()"
                placeholder="Select a payment method" required />

            <div class="staff-field--wide">
                <h2 class="staff-section-title">Entries</h2>
                <p class="staff-form-note mb-2">Press Enter in an amount to go to the next row. Ctrl+Shift+Plus adds a row and Ctrl+Shift+Minus removes the last one. Leave the name empty if it is not known.</p>

                @error('revenues')
                    <p class="staff-negative">{{ $message }}</p>
                @enderror

                <table class="table staff-entry-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Name</th>
                            <th class="staff-amount">Amount</th>
                            <th class="staff-actions">Remove</th>
                        </tr>
                    </thead>
                    <tbody id="revenue-rows" data-next="{{ max(array_keys($rows)) + 1 }}">
                        @foreach ($rows as $i => $row)
                            @include('staff.revenue.partials.row', [
                                'i' => $i,
                                'name' => $row['name'] ?? '',
                                'amount' => $row['amount'] ?? '',
                            ])
                        @endforeach
                    </tbody>
                </table>

                <div class="staff-running-total">
                    <button type="button" class="staff-btn staff-btn--plain" id="add-row">
                        <i class="fas fa-plus"></i> Add row
                    </button>
                    <div aria-live="polite">
                        <span class="staff-muted" id="row-count"></span>
                        <strong id="row-total">₱0.00</strong>
                    </div>
                </div>
            </div>
        </x-staff.form-page>

        <template id="revenue-row">
            @include('staff.revenue.partials.row', ['i' => '__INDEX__', 'name' => '', 'amount' => ''])
        </template>

        <x-sweet-alert entity="Revenue" />
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/staff/revenue-form.js') }}?v={{ @filemtime(public_path('js/staff/revenue-form.js')) }}"></script>
@endpush
