@extends('layouts.pastor')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Privacy Requests" />

        <x-white-card title="Privacy Request" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Number of the request',
            'filter1Label' => 'Status',
            'filter1Name' => 'status',
            'filter1Options' => \App\Models\Privacy\PrivacyRequest::STATUSES,
        ]">
            <x-ui.table :rows="$requests" empty="No requests found."
                :headings="['Number', 'Name', 'Request', 'Received', 'Status', 'Actions' => 'staff-actions']">
                @foreach ($requests as $request)
                    <tr data-label="{{ $request->reference }}">
                        <td class="name">{{ $request->reference }}</td>
                        <td>{{ $request->name }}</td>
                        <td>{{ $request->typeLabel() }}</td>
                        <td>{{ $request->confirmed_at?->format('M j, Y') }}<small class="staff-hint d-block">{{ $request->confirmed_at?->diffForHumans() }}</small></td>
                        <td><span class="staff-tag">{{ $request->statusLabel() }}</span></td>
                        <x-staff.row-actions :edit="route('pastor.privacy-requests.edit', $request)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Request" />
    </div>
@endsection
