@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Expense Categories" active="Archived" home="Expense Categories" :home-route="route('staff.expense-categories.index')" />

        <x-white-card title="Expense Categories" home-label="Back to" :home-route="route('staff.expense-categories.index')">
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
                                <x-staff.row-actions :restore="route('staff.expense-categories.restore', $ecategory->id)"
                                    :delete="route('staff.expense-categories.forceDelete', $ecategory->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="staff-empty">Nothing is archived.</td>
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
