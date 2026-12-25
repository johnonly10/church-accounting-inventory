@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Revenue Types" />

        <x-white-card title="Revenue Type" :create-route="route('staff.revenue-types.create')" :archive-route="route('staff.revenue-types.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name',
        ]">
            <x-ui.table :rows="$revenue_types" empty="No revenue types found."
                :headings="['Name', 'Actions' => 'staff-actions']">
                @foreach ($revenue_types as $revenueType)
                    <tr data-label="{{ $revenueType->name }}">
                        <td class="name">{{ $revenueType->name }}</td>
                        <x-staff.row-actions :edit="route('staff.revenue-types.edit', $revenueType->id)"
                            :archive="route('staff.revenue-types.archive', $revenueType->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Revenue Type" />
    </div>
@endsection
