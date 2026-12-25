@extends('layouts.staff')

@php
    // Empty values stay in the link, so the PDF covers the same dates as this page.
    $linkFilters = array_map(fn($value) => $value ?? '', $filters);
    $day = fn($date) => \Illuminate\Support\Carbon::parse($date)->format('F j, Y');
    $period = match (true) {
        $filters['date_from'] && $filters['date_to'] => $day($filters['date_from']) . ' to ' . $day($filters['date_to']),
        (bool) $filters['date_from'] => 'From ' . $day($filters['date_from']),
        (bool) $filters['date_to'] => 'Up to ' . $day($filters['date_to']),
        default => 'All dates',
    };
@endphp

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Expense Report" />

        <x-white-card :showFilters="true" :filterProps="[
            'keepEmptyDates' => true,
            'dateFromLabel' => 'From',
            'dateFromName' => 'date_from',
            'dateFromValue' => $filters['date_from'] ?? '',
            'dateToLabel' => 'To',
            'dateToName' => 'date_to',
            'dateToValue' => $filters['date_to'] ?? '',
            'filter1Label' => 'Category',
            'filter1Name' => 'category_id',
            'filter1Value' => $filters['category_id'] ?? '',
            'filter1Options' => $categories,
            'filter2Label' => 'Paid by',
            'filter2Name' => 'paid',
            'filter2Value' => $filters['paid'] ?? '',
            'filter2Options' => \App\Models\Staff\Expense::getPaidOptions(),
        ]">
            <div id="ajax-results-container">
                <div class="staff-report-bar">
                    <p>{{ $period }}, {{ number_format($expenses->total()) }} {{ Str::plural('record', $expenses->total()) }}</p>
                    <div>
                        <a href="{{ route('staff.expense-reports.pdf', $linkFilters + ['download' => 0]) }}" target="_blank" rel="noopener"
                            class="staff-btn staff-btn--plain"><i class="fas fa-eye"></i> View PDF</a>
                        <a href="{{ route('staff.expense-reports.pdf', $linkFilters + ['download' => 1]) }}" class="staff-btn staff-btn--primary">
                            <i class="fas fa-download"></i> Download PDF</a>
                    </div>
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
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr>
                                <td>{{ $expense->date->format('M j, Y') }}</td>
                                <td>{{ $expense->category?->code }} - {{ $expense->category?->name }}</td>
                                <td class="name">{{ $expense->name }}</td>
                                <td>{{ $expense->description }}</td>
                                <td>{{ ucfirst($expense->paid) }}</td>
                                <td class="staff-amount">₱{{ number_format($expense->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="staff-empty">No expenses for these filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5">Total of all pages</td>
                            <td class="staff-amount">₱{{ number_format($grandTotal, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
                {{ $expenses->links() }}
            </div>
        </x-white-card>
    </div>
@endsection
