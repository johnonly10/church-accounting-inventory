@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Expenses" />

        <x-white-card title="Expense" :create-route="route('staff.expenses.create')" :archive-route="route('staff.expenses.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or description',
            'dateFromLabel' => 'From',
            'dateFromName' => 'date_from',
            'dateFromValue' => request('date_from'),
            'dateToLabel' => 'To',
            'dateToName' => 'date_to',
            'dateToValue' => request('date_to'),
            'filter1Label' => 'Category',
            'filter1Name' => 'category_id',
            'filter1Value' => request('category_id'),
            'filter1Options' => $categories,
            'filter2Label' => 'Paid by',
            'filter2Name' => 'paid',
            'filter2Value' => request('paid'),
            'filter2Options' => \App\Models\Staff\Expense::getPaidOptions(),
        ]">
            <div id="ajax-results-container">
                <div class="staff-report-bar">
                    <p>{{ number_format($expenses->total()) }} expenses</p>
                    <p>Total <strong>₱{{ number_format($total, 2) }}</strong></p>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Paid by</th>
                            <th class="staff-amount">Amount</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr data-label="{{ $expense->name . ', ₱' . number_format($expense->amount, 2) . ', ' . $expense->date->format('M j, Y') }}">
                                <td>{{ $expense->date->format('M j, Y') }}</td>
                                <td>{{ $expense->category?->code }} - {{ $expense->category?->name }}</td>
                                <td class="name">{{ $expense->name }}</td>
                                <td>{{ $expense->description }}</td>
                                <td>{{ ucfirst($expense->paid) }}</td>
                                <td class="staff-amount">₱{{ number_format($expense->amount, 2) }}</td>
                                <x-staff.row-actions :edit="route('staff.expenses.edit', $expense->id)"
                                    :archive="route('staff.expenses.archive', $expense->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="staff-empty">No expenses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $expenses->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Expense" />
    </div>
@endsection
