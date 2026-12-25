@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Pepsol Categories" />

        <x-white-card title="Category" :create-route="route('leader.pepsol-categories.create')" :archive-route="route('leader.pepsol-categories.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or code',
        ]">
            <x-ui.table :rows="$categories" empty="No categories found."
                :headings="['Name', 'Code', 'Actions' => 'staff-actions']">
                @foreach ($categories as $category)
                    <tr data-label="{{ $category->name }}">
                        <td class="name">{{ $category->name }}</td>
                        <td>{{ $category->code }}</td>
                        <x-staff.row-actions :edit="route('leader.pepsol-categories.edit', $category->id)" :archive="route('leader.pepsol-categories.archive', $category->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Category" />
    </div>
@endsection
