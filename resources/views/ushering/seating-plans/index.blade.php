@extends('layouts.ushering')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Seating Plans" />

        <x-white-card title="Seating Plan" :create-route="route('ushering.seating-plans.create')" :archive-route="route('ushering.seating-plans.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or event',
            'filter1Label' => 'Setup',
            'filter1Name' => 'setup',
            'filter1Options' => \App\Models\Ushering\SeatingPlan::getSetupOptions(),
        ]">
            <x-ui.table :rows="$plans" empty="No seating plans found."
                :headings="['Name', 'Date and time', 'Event', 'Setup', 'Seats' => 'staff-amount', 'Actions' => 'staff-actions']">
                @foreach ($plans as $plan)
                    <tr data-label="{{ $plan->name }}">
                        <td class="name"><a href="{{ route('ushering.seating-plans.show', $plan) }}">{{ $plan->name }}</a></td>
                        <td>{{ $plan->starts_at?->format('M j, Y, g:i A') ?? 'No date yet' }}</td>
                        <td>{{ $plan->event?->name ?? 'No event' }}</td>
                        <td>{{ $plan->setupLabel() }}</td>
                        <td class="staff-amount">{{ number_format($plan->seatCount()) }}</td>
                        <x-staff.row-actions :edit="route('ushering.seating-plans.edit', $plan)" :archive="route('ushering.seating-plans.archive', $plan)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Seating Plan" />
    </div>
@endsection
