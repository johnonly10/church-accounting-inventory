@extends('layouts.ushering')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Seating Plans" active="Archived" home="Seating Plans" :home-route="route('ushering.seating-plans.index')" />

        <x-white-card title="Seating Plans" home-label="Back to" :home-route="route('ushering.seating-plans.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or event',
        ]">
            <x-ui.table :rows="$plans" empty="Nothing is archived."
                :headings="['Name', 'Date and time', 'Event', 'Setup', 'Seats' => 'staff-amount', 'Actions' => 'staff-actions']">
                @foreach ($plans as $plan)
                    <tr data-label="{{ $plan->name }}">
                        <td class="name">{{ $plan->name }}</td>
                        <td>{{ $plan->starts_at?->format('M j, Y, g:i A') ?? 'No date yet' }}</td>
                        <td>{{ $plan->event?->name ?? 'No event' }}</td>
                        <td>{{ $plan->setupLabel() }}</td>
                        <td class="staff-amount">{{ number_format($plan->seatCount()) }}</td>
                        <x-staff.row-actions :restore="route('ushering.seating-plans.restore', $plan->id)" :delete="route('ushering.seating-plans.forceDelete', $plan->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Seating Plan" />
    </div>
@endsection
