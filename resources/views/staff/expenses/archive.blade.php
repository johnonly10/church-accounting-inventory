@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Expenses" active="Archived" home="Expenses" :home-route="route('staff.expenses.index')" />

        <x-white-card title="Expenses" home-label="Back to" :home-route="route('staff.expenses.index')" :showFilters="true" :filterProps="[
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
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Paid by</th>
                            <th class="staff-amount">Amount</th>
                            <th>Archived by</th>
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
                                <td>{{ $expense->archiver?->name ?? 'Not recorded' }}</td>
                                <x-staff.row-actions :restore="route('staff.expenses.restore', $expense->id)"
                                    :delete="route('staff.expenses.forceDelete', $expense->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="staff-empty">Nothing is archived.</td>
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
