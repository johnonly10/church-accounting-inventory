@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Pepsol" />

        <x-white-card title="Pepsol" :create-route="route('leader.pepsol.create')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Lesson title or subtitle',

            'filter1Label' => 'Status',
            'filter1Name' => 'status',
            'filter1Value' => request('status'),
            'filter1Options' => \App\Models\Leader\Pepsol::getStatusOptions(),

            'filter2Label' => 'Category',
            'filter2Name' => 'category',
            'filter2Value' => request('category'),
            'filter2Options' => $categories->pluck('name', 'id')->toArray(),
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Lesson</th>
                            <th>Name</th>
                            <th>Topic</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pepsols as $pepsol)
                            <tr data-label="{{ $pepsol->label() }}">
                                @php
                                    $first = $pepsol->lessons->first();
                                    $more = $pepsol->lessons->count() - 1;
                                @endphp
                                <td>
                                    @if ($first)
                                        <span class="name">{{ $first->title }}</span>
                                        @if ($first->subtitle)
                                            <div class="staff-muted small">{{ $first->subtitle }}</div>
                                        @endif
                                        @if ($more > 0)
                                            <div class="staff-muted small">and {{ $more }} more {{ Str::plural('lesson', $more) }}</div>
                                        @endif
                                    @else
                                        <span class="staff-muted">No lessons</span>
                                    @endif
                                </td>
                                <td>{{ $first->name->name ?? '' }}</td>
                                <td>{{ $first->topic->name ?? '' }}</td>
                                <td>{{ $pepsol->category->name ?? '' }}</td>
                                <td><span @class(['staff-tag', 'staff-tag--good' => $pepsol->status === 'published'])>{{ ucfirst($pepsol->status) }}</span></td>
                                <x-staff.row-actions :edit="route('leader.pepsol.edit', $pepsol->id)" :delete="route('leader.pepsol.destroy', $pepsol->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="staff-empty">No Pepsol found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $pepsols->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Pepsol" />
    </div>
@endsection
