@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Pepsol Categories" />

        <x-white-card title="Category" :create-route="route('leader.pepsol-categories.create')" :archive-route="route('leader.pepsol-categories.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or code',
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Code</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr data-label="{{ $category->name }}">
                                <td class="name">{{ $category->name }}</td>
                                <td>{{ $category->code }}</td>
                                <x-staff.row-actions :edit="route('leader.pepsol-categories.edit', $category->id)" :archive="route('leader.pepsol-categories.archive', $category->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="staff-empty">No categories found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $categories->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Category" />
    </div>
@endsection
