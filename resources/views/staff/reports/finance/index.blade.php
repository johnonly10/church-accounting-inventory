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
        <x-page-title title="Finance Report" />

        <x-white-card :showFilters="true" :filterProps="[
            'keepEmptyDates' => true,
            'dateFromLabel' => 'From',
            'dateFromName' => 'date_from',
            'dateFromValue' => $filters['date_from'] ?? '',
            'dateToLabel' => 'To',
            'dateToName' => 'date_to',
            'dateToValue' => $filters['date_to'] ?? '',
            'filter1Label' => 'Payment',
            'filter1Name' => 'payment_method',
            'filter1Value' => $filters['payment_method'] ?? '',
            'filter1Options' => \App\Models\Staff\Revenue::getPaymentOptions(),
        ]">
            <div id="ajax-results-container">
                <div class="staff-report-bar">
                    <p>{{ $period }}, {{ number_format($financeRecords->total()) }} {{ Str::plural('record', $financeRecords->total()) }}</p>
                    <div>
                        <a href="{{ route('staff.finance-report.pdf', $linkFilters + ['download' => 0]) }}" target="_blank" rel="noopener"
                            class="staff-btn staff-btn--plain"><i class="fas fa-eye"></i> View PDF</a>
                        <a href="{{ route('staff.finance-report.pdf', $linkFilters + ['download' => 1]) }}" class="staff-btn staff-btn--primary">
                            <i class="fas fa-download"></i> Download PDF</a>
                    </div>
                </div>

                <div class="staff-stats">
                    <div class="staff-stat"><span>Revenue</span><strong>₱{{ number_format($totalRevenue, 2) }}</strong></div>
                    <div class="staff-stat"><span>Expenses</span><strong>₱{{ number_format($totalExpense, 2) }}</strong></div>
                    <div class="staff-stat"><span>Revenue minus expenses</span>
                        <strong @class(['staff-negative' => $netIncome < 0])>{{ $netIncome < 0 ? '-' : '' }}₱{{ number_format(abs($netIncome), 2) }}</strong>
                    </div>
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Details</th>
                            <th>Category</th>
                            <th>Payment</th>
                            <th class="staff-amount">Revenue</th>
                            <th class="staff-amount">Expense</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($financeRecords as $record)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($record->date)->format('M j, Y') }}</td>
                                <td>{{ $record->details ?: 'No name' }}</td>
                                <td>{{ $record->category }}</td>
                                <td>{{ ucfirst($record->payment_method) }}</td>
                                <td class="staff-amount">{{ $record->type === 'revenue' ? '₱' . number_format($record->amount, 2) : '' }}</td>
                                <td class="staff-amount">{{ $record->type === 'expense' ? '₱' . number_format($record->amount, 2) : '' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="staff-empty">No records for these filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4">Total of all pages</td>
                            <td class="staff-amount">₱{{ number_format($totalRevenue, 2) }}</td>
                            <td class="staff-amount">₱{{ number_format($totalExpense, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
                {{ $financeRecords->links() }}
            </div>
        </x-white-card>
    </div>
@endsection
