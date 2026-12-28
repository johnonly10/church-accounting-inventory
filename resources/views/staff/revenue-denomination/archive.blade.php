@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Denominations" active="Archived" home="Denominations" :home-route="route('staff.revenue-cash-counts.index')" />

        <x-white-card title="Denominations" home-label="Back to" :home-route="route('staff.revenue-cash-counts.index')" :showFilters="true" :filterProps="[
            'dateFromLabel' => 'From',
            'dateFromName' => 'date_from',
            'dateFromValue' => request('date_from'),
            'dateToLabel' => 'To',
            'dateToName' => 'date_to',
            'dateToValue' => request('date_to'),
            'filter1Label' => 'Revenue type',
            'filter1Name' => 'revenue_type',
            'filter1Value' => request('revenue_type'),
            'filter1Options' => $revenueTypes,
        ]">
            <x-ui.table :rows="$revenueCashCounts" empty="Nothing is archived."
                :headings="['Date', 'Revenue type', 'Bills and coins', 'Counted' => 'staff-amount', 'Archived by', 'Actions' => 'staff-actions']">
                @foreach ($revenueCashCounts as $count)
                    <tr data-label="{{ ($count->revenueType?->name ?? 'No type') . ', ₱' . number_format($count->total, 2) . ', ' . $count->date?->format('M j, Y') }}">
                        <td>{{ $count->date?->format('M j, Y') }}</td>
                        <td>{{ $count->revenueType?->name ?? 'Not set' }}</td>
                        <td>
                            @foreach (\App\Models\Staff\RevenueCashCount::DENOMINATIONS as $field => $denomination)
                                @if ($count->$field)
                                    <span class="staff-tag">{{ $denomination['label'] }} × {{ $count->$field }}</span>
                                @endif
                            @endforeach
                        </td>
                        <td class="staff-amount">₱{{ number_format($count->total, 2) }}</td>
                        <td>{{ $count->archiver?->name ?? 'Not recorded' }}</td>
                        <x-staff.row-actions :restore="route('staff.revenue-cash-counts.restore', $count->id)"
                            :delete="route('staff.revenue-cash-counts.forceDelete', $count->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Denomination" />
    </div>
@endsection
