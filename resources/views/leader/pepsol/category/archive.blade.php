@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Categories" active="Archived" home="Categories" :home-route="route('leader.pepsol-categories.index')" />

        <x-white-card title="Categories" home-label="Back to" :home-route="route('leader.pepsol-categories.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or code',
        ]">
            <x-ui.table :rows="$categories" empty="Nothing is archived."
                :headings="['Name', 'Code', 'Actions' => 'staff-actions']">
                @foreach ($categories as $category)
                    <tr data-label="{{ $category->name }}">
                        <td class="name">{{ $category->name }}</td>
                        <td>{{ $category->code }}</td>
                        <x-staff.row-actions :restore="route('leader.pepsol-categories.restore', $category->id)" :delete="route('leader.pepsol-categories.forceDelete', $category->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Category" />
    </div>
@endsection
