@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Quiz Result" active="Result" home="Quiz Results" :home-route="route('leader.pepsol-results.index')" />

        <div class="white_card staff-card mb_20">
            <div class="staff-card__head">
                <h2>{{ $attempt->user->name ?? 'N/A' }}</h2>
                <p>{{ $attempt->quiz->title ?? 'N/A' }}{{ $attempt->quiz?->lesson ? ', ' . $attempt->quiz->lesson->title : '' }}</p>
            </div>
            <div class="white_card_body">
                <div class="staff-stats mb-0">
                    <div class="staff-stat"><span>Result</span><strong>{{ $attempt->resultLabel() }}</strong></div>
                    <div class="staff-stat"><span>Score</span><strong>{{ $attempt->score === null ? 'None yet' : $attempt->score . ' of ' . $attempt->total_points }}</strong></div>
                    <div class="staff-stat"><span>Percentage</span><strong>{{ $attempt->percentage === null ? 'None yet' : (float) $attempt->percentage . '%' }}</strong></div>
                    <div class="staff-stat"><span>Attempt</span><strong>{{ $attempt->attempt_number }}</strong></div>
                    <div class="staff-stat"><span>Date</span><strong>{{ ($attempt->completed_at ?? $attempt->created_at)->timezone('Asia/Manila')->format('M j, Y') }}</strong></div>
                </div>
            </div>
        </div>

        <div class="white_card staff-card mb_30">
            <x-white-card-header title="Answers" subTitle="" />
            <div class="white_card_body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Question</th>
                            <th>Member's answer</th>
                            <th>Correct answer</th>
                            <th class="staff-amount">Points</th>
                            <th>Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attempt->answers as $answer)
                            <tr>
                                <td>{{ $answer->question->question_text ?? '' }}</td>
                                <td>{{ $answer->selectedOption->option_text ?? 'No answer' }}</td>
                                <td>{{ $answer->question?->correctOption?->option_text }}</td>
                                <td class="staff-amount">{{ $answer->is_correct ? $answer->question?->points : 0 }}</td>
                                <td><span @class(['staff-tag', 'staff-tag--good' => $answer->is_correct])>{{ $answer->is_correct ? 'Correct' : 'Wrong' }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="staff-empty">No answers were saved for this attempt.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="staff-form-actions">
                    <a href="{{ route('leader.pepsol-results.index') }}" class="staff-btn staff-btn--plain">Back to results</a>
                </div>
            </div>
        </div>

        <x-sweet-alert entity="Quiz result" />
    </div>
@endsection
