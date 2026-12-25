@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Expense Categories" active="Archived" home="Expense Categories" :home-route="route('staff.expense-categories.index')" />

        <x-white-card title="Expense Categories" home-label="Back to" :home-route="route('staff.expense-categories.index')">
            <x-ui.table :rows="$ecategories" empty="Nothing is archived."
                :headings="['Code', 'Name', 'Actions' => 'staff-actions']">
                @foreach ($ecategories as $ecategory)
                    <tr data-label="{{ $ecategory->name }}">
                        <td>{{ $ecategory->code }}</td>
                        <td class="name">{{ $ecategory->name }}</td>
                        <x-staff.row-actions :restore="route('staff.expense-categories.restore', $ecategory->id)"
                            :delete="route('staff.expense-categories.forceDelete', $ecategory->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Expense Category" />
    </div>
@endsection
