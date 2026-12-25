@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Pepsol Quizzes" />

        <x-white-card title="Quiz" :create-route="route('leader.pepsol-quiz.create')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Quiz or lesson title',

            'filter1Label' => 'Status',
            'filter1Name' => 'status',
            'filter1Value' => request('status'),
            'filter1Options' => \App\Models\Leader\PepsolQuiz::getStatusOptions(),

            'filter2Label' => 'Lesson',
            'filter2Name' => 'lesson',
            'filter2Value' => request('lesson'),
            'filter2Options' => $lessons->pluck('title', 'id')->toArray(),
        ]">
            <x-ui.table :rows="$quizzes" empty="No quizzes found."
                :headings="['Quiz', 'Lesson', 'Questions' => 'staff-amount', 'Passing score' => 'staff-amount', 'Status', 'Actions' => 'staff-actions']">
                @foreach ($quizzes as $quiz)
                    <tr data-label="{{ $quiz->title }}">
                        <td>
                            <span class="name">{{ $quiz->title }}</span>
                            @if ($quiz->description)
                                <div class="staff-muted small">{{ Str::limit($quiz->description, 60) }}</div>
                            @endif
                        </td>
                        <td>
                            {{ $quiz->lesson->title ?? '' }}
                            @if ($quiz->lesson?->pepsol?->description)
                                <div class="staff-muted small">{{ Str::limit($quiz->lesson->pepsol->description, 40) }}</div>
                            @endif
                        </td>
                        <td class="staff-amount">{{ $quiz->questions_count }}</td>
                        <td class="staff-amount">{{ $quiz->passing_score }}%</td>
                        <td><span @class(['staff-tag', 'staff-tag--good' => $quiz->status === 'published'])>{{ ucfirst($quiz->status) }}</span></td>
                        <x-staff.row-actions :edit="route('leader.pepsol-quiz.edit', $quiz->id)" :delete="route('leader.pepsol-quiz.destroy', $quiz->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Quiz" />
    </div>
@endsection
