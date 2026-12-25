@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Quiz Results" />

        <x-white-card title="Quiz Results" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Member or quiz',

            'filter1Label' => 'Status',
            'filter1Name' => 'status',
            'filter1Value' => request('status'),
            'filter1Options' => $statusOptions,

            'filter2Label' => 'Result',
            'filter2Name' => 'passed',
            'filter2Value' => request('passed'),
            'filter2Options' => ['1' => 'Passed', '0' => 'Failed'],
        ]">
            <x-ui.table :rows="$attempts" empty="No quiz results found."
                :headings="['Member', 'Quiz', 'Date', 'Attempt' => 'staff-amount', 'Score' => 'staff-amount', 'Percentage' => 'staff-amount', 'Result', 'Actions' => 'staff-actions']">
                @foreach ($attempts as $attempt)
                    <tr data-label="{{ ($attempt->user->name ?? 'N/A') . ', ' . ($attempt->quiz->title ?? 'N/A') }}">
                        <td class="name">{{ $attempt->user->name ?? 'N/A' }}</td>
                        <td>{{ $attempt->quiz->title ?? 'N/A' }}</td>
                        <td class="text-nowrap">{{ ($attempt->completed_at ?? $attempt->created_at)->timezone('Asia/Manila')->format('M j, Y') }}</td>
                        <td class="staff-amount">{{ $attempt->attempt_number }}</td>
                        <td class="staff-amount">{{ $attempt->score === null ? '' : $attempt->score . ' of ' . $attempt->total_points }}</td>
                        <td class="staff-amount">{{ $attempt->percentage === null ? '' : (float) $attempt->percentage . '%' }}</td>
                        <td><span @class(['staff-tag', 'staff-tag--good' => $attempt->passed])>{{ $attempt->resultLabel() }}</span></td>
                        <td class="staff-actions">
                            <a href="{{ route('leader.pepsol-results.show', $attempt->id) }}" class="btn btn-sm btn-outline-primary border-0" title="View"
                                aria-label="View"><i class="fas fa-eye"></i></a>
                            <x-icons.action-form :route="route('leader.pepsol-results.destroy', $attempt->id)" method="DELETE" name="force-delete"
                                title="Delete permanently" aClass="btn btn-sm btn-outline-danger border-0" icon="fas fa-trash" />
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Quiz result" />
    </div>
@endsection
