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
            <x-ui.table :rows="$categories" empty="No categories found."
                :headings="['Code', 'Name', 'Type', 'Actions' => 'staff-actions']">
                @foreach ($categories as $category)
                    <tr data-label="{{ $category->code . ' - ' . $category->name }}">
                        <td>{{ $category->code }}</td>
                        <td class="name">{{ $category->name }}</td>
                        <td>{{ ucfirst($category->type) }}</td>
                        <x-staff.row-actions :edit="route('staff.categories.edit', $category->id)"
                            :archive="route('staff.categories.archive', $category->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Category" />
    </div>
@endsection
