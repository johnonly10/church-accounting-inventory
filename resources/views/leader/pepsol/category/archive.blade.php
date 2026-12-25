@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Categories" active="Archived" home="Categories" :home-route="route('leader.pepsol-categories.index')" />

        <x-white-card title="Categories" home-label="Back to" :home-route="route('leader.pepsol-categories.index')" :showFilters="true" :filterProps="[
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
                                <x-staff.row-actions :restore="route('leader.pepsol-categories.restore', $category->id)" :delete="route('leader.pepsol-categories.forceDelete', $category->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="staff-empty">Nothing is archived.</td>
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
