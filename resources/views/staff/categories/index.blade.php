@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Categories" />

        <x-white-card title="Category" :create-route="route('staff.categories.create')" :archive-route="route('staff.categories.archived')" :showFilters="true" :filterProps="[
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
                                <x-staff.row-actions :edit="route('staff.categories.edit', $category->id)"
                                    :archive="route('staff.categories.archive', $category->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="staff-empty">No categories found.</td>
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
