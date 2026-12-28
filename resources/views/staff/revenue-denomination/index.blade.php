@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Denominations" />

        <x-white-card title="Denomination" :create-route="route('staff.revenue-cash-counts.create')" :archive-route="route('staff.revenue-cash-counts.archived')" :showFilters="true" :filterProps="[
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
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Revenue type</th>
                            <th>Bills and coins</th>
                            <th class="staff-amount">Counted</th>
                            <th class="staff-amount">Recorded cash</th>
                            <th class="staff-amount">Difference</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($revenueCashCounts as $count)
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
                                <td class="staff-amount">
                                    @if ($count->cashCheck)
                                        ₱{{ number_format($count->cashCheck['recorded'], 2) }}
                                    @endif
                                </td>
                                <td class="staff-amount">
                                    @if ($count->cashCheck && $count->cashCheck['difference'] == 0)
                                        <span class="staff-good">Matches</span>
                                    @elseif ($count->cashCheck)
                                        <span class="staff-negative">₱{{ number_format(abs($count->cashCheck['difference']), 2) }}
                                            {{ $count->cashCheck['difference'] < 0 ? 'short' : 'over' }}</span>
                                    @endif
                                </td>
                                <x-staff.row-actions :edit="route('staff.revenue-cash-counts.edit', $count->id)"
                                    :archive="route('staff.revenue-cash-counts.archive', $count->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="staff-empty">No denominations found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $revenueCashCounts->links() }}
                <p class="staff-form-note mt-3">Recorded cash is the cash revenue saved for the same date and revenue type. If there is more than one count for that date and type, the counts are added together before they are compared.</p>
            </div>
        </x-white-card>

        <x-sweet-alert entity="Denomination" />
    </div>
@endsection
