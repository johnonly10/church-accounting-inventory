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
        <x-page-title title="Revenue Report" />

        <x-white-card :showFilters="true" :filterProps="[
            'keepEmptyDates' => true,
            'dateFromLabel' => 'From',
            'dateFromName' => 'date_from',
            'dateFromValue' => $filters['date_from'] ?? '',
            'dateToLabel' => 'To',
            'dateToName' => 'date_to',
            'dateToValue' => $filters['date_to'] ?? '',
            'filter1Label' => 'Revenue type',
            'filter1Name' => 'revenue_type_id',
            'filter1Value' => $filters['revenue_type_id'] ?? '',
            'filter1Options' => $revenueTypes,
            'filter2Label' => 'Payment',
            'filter2Name' => 'payment_method',
            'filter2Value' => $filters['payment_method'] ?? '',
            'filter2Options' => \App\Models\Staff\Revenue::getPaymentOptions(),
        ]">
            <div id="ajax-results-container">
                <div class="staff-report-bar">
                    <p>{{ $period }}, {{ number_format($revenues->total()) }} {{ Str::plural('record', $revenues->total()) }}</p>
                    <div>
                        <a href="{{ route('staff.revenues-reports.pdf', $linkFilters + ['download' => 0]) }}" target="_blank" rel="noopener"
                            class="staff-btn staff-btn--plain"><i class="fas fa-eye"></i> View PDF</a>
                        <a href="{{ route('staff.revenues-reports.pdf', $linkFilters + ['download' => 1]) }}" class="staff-btn staff-btn--primary">
                            <i class="fas fa-download"></i> Download PDF</a>
                    </div>
                </div>


                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Beneficiary</th>
                            <th>Payment</th>
                            <th class="staff-amount">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($revenues as $revenue)
                            <tr>
                                <td>{{ $revenue->revenueCollection->collection_date->format('M j, Y') }}</td>
                                <td class="name">{{ $revenue->name ?: 'No name' }}</td>
                                <td>{{ $revenue->revenueType->name }}</td>
                                <td>{{ ucfirst($revenue->beneficiary) }}</td>
                                <td>{{ ucfirst($revenue->payment_method) }}</td>
                                <td class="staff-amount">₱{{ number_format($revenue->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="staff-empty">No revenue for these filters.</td>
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
                {{ $revenues->links() }}
            </div>
        </x-white-card>
    </div>
@endsection
