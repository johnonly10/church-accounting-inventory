@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Images" />

        <x-white-card title="Image" :create-route="route('leader.images.create')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name',

            'filter1Label' => 'Type',
            'filter1Name' => 'type',
            'filter1Value' => request('type'),
            'filter1Options' => \App\Models\Leader\Image::getTypeOptions(),
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Picture</th>
                            <th>Type</th>
                            <th>Name</th>
                            <th>File</th>
                            <th>Used on the site</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($images as $image)
                            <tr data-label="{{ $image->name }}">
                                <td>
                                    <img src="{{ asset(str_starts_with($image->path, 'Images/') ? $image->path : 'Images/' . ltrim($image->path, '/')) }}"
                                        alt="" class="staff-thumb" onerror="this.remove()">
                                </td>
                                <td>{{ \App\Models\Leader\Image::getTypeOptions()[$image->type] ?? $image->type }}</td>
                                <td class="name">{{ $image->name }}</td>
                                <td><small class="staff-muted">{{ $image->path }}</small></td>
                                <td><span @class(['staff-tag', 'staff-tag--good' => $image->is_active])>{{ $image->is_active ? 'Yes' : 'No' }}</span></td>
                                <x-staff.row-actions :edit="route('leader.images.edit', $image->id)" :delete="route('leader.images.destroy', $image->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="staff-empty">No images found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $images->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Image" />
    </div>
@endsection
