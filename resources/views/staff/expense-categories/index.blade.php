@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Expense Categories" />

        <x-white-card title="Expense Category" :create-route="route('staff.expense-categories.create')" :archive-route="route('staff.expense-categories.archived')">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ecategories as $ecategory)
                            <tr data-label="{{ $ecategory->name }}">
                                <td>{{ $ecategory->code }}</td>
                                <td class="name">{{ $ecategory->name }}</td>
                                <x-staff.row-actions :edit="route('staff.expense-categories.edit', $ecategory->id)"
                                    :archive="route('staff.expense-categories.archive', $ecategory->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="staff-empty">No expense categories found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $ecategories->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Expense Category" />
    </div>
@endsection
