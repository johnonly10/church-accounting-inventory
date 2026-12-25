@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Categories" active="Archived" home="Categories" :home-route="route('staff.categories.index')" />

        <x-white-card title="Categories" home-label="Back to" :home-route="route('staff.categories.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or code',
            'filter1Label' => 'Type',
            'filter1Name' => 'type',
            'filter1Value' => request('type'),
            'filter1Options' => \App\Models\Staff\Category::getTypeOptions(),
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr data-label="{{ $category->code . ' - ' . $category->name }}">
                                <td>{{ $category->code }}</td>
                                <td class="name">{{ $category->name }}</td>
                                <td>{{ ucfirst($category->type) }}</td>
                                <x-staff.row-actions :restore="route('staff.categories.restore', $category->id)"
                                    :delete="route('staff.categories.forceDelete', $category->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="staff-empty">Nothing is archived.</td>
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
