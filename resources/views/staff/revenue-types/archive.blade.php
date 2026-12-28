@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Revenue Types" active="Archived" home="Revenue Types" :home-route="route('staff.revenue-types.index')" />

        <x-white-card title="Revenue Types" home-label="Back to" :home-route="route('staff.revenue-types.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name',
        ]">
            <x-ui.table :rows="$revenue_types" empty="Nothing is archived."
                :headings="['Name', 'Actions' => 'staff-actions']">
                @foreach ($revenue_types as $revenueType)
                    <tr data-label="{{ $revenueType->name }}">
                        <td class="name">{{ $revenueType->name }}</td>
                        <x-staff.row-actions :restore="route('staff.revenue-types.restore', $revenueType->id)"
                            :delete="route('staff.revenue-type.forceDelete', $revenueType->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Revenue Type" />
    </div>
@endsection
