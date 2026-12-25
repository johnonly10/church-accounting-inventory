@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Revenue" active="Archived" home="Revenue" :home-route="route('staff.revenues.index')" />

        <x-white-card title="Revenue" home-label="Back to" :home-route="route('staff.revenues.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name',
            'dateFromLabel' => 'From',
            'dateFromName' => 'date_from',
            'dateFromValue' => request('date_from'),
            'dateToLabel' => 'To',
            'dateToName' => 'date_to',
            'dateToValue' => request('date_to'),
            'filter1Label' => 'Payment',
            'filter1Name' => 'payment_method',
            'filter1Value' => request('payment_method'),
            'filter1Options' => \App\Models\Staff\Revenue::getPaymentOptions(),
            'filter2Label' => 'Revenue type',
            'filter2Name' => 'revenue_type',
            'filter2Value' => request('revenue_type'),
            'filter2Options' => $revenueTypes,
            'filter3Label' => 'Beneficiary',
            'filter3Name' => 'beneficiary',
            'filter3Value' => request('beneficiary'),
            'filter3Options' => \App\Models\Staff\Revenue::getBeneficiaryOptions(),
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Beneficiary</th>
                            <th>Payment</th>
                            <th class="staff-amount">Amount</th>
                            <th>Archived by</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($revenues as $revenue)
                            <tr data-label="{{ ($revenue->name ?: 'No name') . ', ₱' . number_format($revenue->amount, 2) . ', ' . $revenue->revenueCollection->collection_date->format('M j, Y') }}">
                                <td>{{ $revenue->revenueCollection->collection_date->format('M j, Y') }}</td>
                                <td class="name">{{ $revenue->name ?: 'No name' }}</td>
                                <td>{{ $revenue->revenueType->name }}</td>
                                <td>{{ ucfirst($revenue->beneficiary) }}</td>
                                <td>{{ ucfirst($revenue->payment_method) }}</td>
                                <td class="staff-amount">₱{{ number_format($revenue->amount, 2) }}</td>
                                <td>{{ $revenue->archiver?->name ?? 'Not recorded' }}</td>
                                <x-staff.row-actions :restore="route('staff.revenues.restore', $revenue->id)"
                                    :delete="route('staff.revenues.forceDelete', $revenue->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="staff-empty">Nothing is archived.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $revenues->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Revenue" />
    </div>
@endsection
