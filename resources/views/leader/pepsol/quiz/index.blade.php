@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Pepsol Quizzes" />

        <x-white-card title="Quiz" :create-route="route('leader.pepsol-quiz.create')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Quiz or lesson title',

            'filter1Label' => 'Status',
            'filter1Name' => 'status',
            'filter1Value' => request('status'),
            'filter1Options' => \App\Http\Controllers\Leader\LPepsolQuizController::getStatusOptions(),

            'filter2Label' => 'Lesson',
            'filter2Name' => 'lesson',
            'filter2Value' => request('lesson'),
            'filter2Options' => $lessons->pluck('title', 'id')->toArray(),
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Quiz</th>
                            <th>Lesson</th>
                            <th class="staff-amount">Questions</th>
                            <th class="staff-amount">Passing score</th>
                            <th>Status</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($quizzes as $quiz)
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
                        @empty
                            <tr>
                                <td colspan="6" class="staff-empty">No quizzes found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $quizzes->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Quiz" />
    </div>
@endsection
