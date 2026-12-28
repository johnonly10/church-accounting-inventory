@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Expense Categories" />

        <x-white-card title="Expense Category" :create-route="route('staff.expense-categories.create')" :archive-route="route('staff.expense-categories.archived')">
            <x-ui.table :rows="$ecategories" empty="No expense categories found."
                :headings="['Code', 'Name', 'Actions' => 'staff-actions']">
                @foreach ($ecategories as $ecategory)
                    <tr data-label="{{ $ecategory->name }}">
                        <td>{{ $ecategory->code }}</td>
                        <td class="name">{{ $ecategory->name }}</td>
                        <x-staff.row-actions :edit="route('staff.expense-categories.edit', $ecategory->id)"
                            :archive="route('staff.expense-categories.archive', $ecategory->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Expense Category" />
    </div>
@endsection
