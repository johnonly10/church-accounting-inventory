@extends('layouts.guest')

@push('styles')
    @vite('resources/css/pages/pepsol.css')
@endpush

@php
    if (!function_exists('ordinal')) {
        function ordinal($number)
        {
            $ends = ['th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th'];
            if ($number % 100 >= 11 && $number % 100 <= 13) {
                return $number . 'th';
            } else {
                return $number . $ends[$number % 10];
            }
        }
    }
@endphp

@section('content')
    @php
        $finishedAttempts = $userAttempts?->where('status', 'completed') ?? collect();
        $unfinishedAttempt = $userAttempts?->where('status', 'in_progress')->sortBy('id')->first();
    @endphp

    <div class="ewmc-pepsol">
        <x-hero-section
            :breadcrumbs="[
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Pepsol Lessons', 'url' => route('pepsol.lessons', $pepsolName)],
                [
                    'label' => $lesson->title,
                    'url' => route('pepsol.details', ['pepsolName' => $pepsolName, 'lesson' => $lesson]),
                ],
                ['label' => $quiz->title],
            ]"
            badge="Lesson Quiz"
            :title="$quiz->title"
            :subtitle="$quiz->description" />

        <div class="pp-wrap pp-body">
            <nav class="pp-toolbar" aria-label="Quiz navigation">
                <a href="{{ route('pepsol.details', ['pepsolName' => $pepsolName, 'lesson' => $lesson]) }}"
                    class="pp-btn pp-btn--quiet" aria-label="Back to Lesson: {{ $lesson->title }}">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>Back to Lesson
                </a>
            </nav>

            <div class="pp-columns">
                @include('guest.pepsol.partials.lesson-nav', [
                    'activeLessonId' => isset($activeQuiz) ? null : $lesson->id,
                    'activeQuizId' => $quiz->id,
                ])

                <section class="pp-article" aria-label="Quiz information">
                    <div id="quiz-loading" style="display: none;" role="status" aria-label="Loading quiz content">
                        <p>Preparing your quiz...</p>
                    </div>

                    <div id="quiz-content">
                        <div class="pp-stats">
                            <div class="quiz-stat-card" title="Total number of questions">
                                <span class="quiz-stat-value"
                                    data-count="{{ $quiz->questions_count }}">{{ $quiz->questions_count }}</span>
                                <span class="quiz-stat-label">Questions</span>
                            </div>
                            <div class="quiz-stat-card" title="Score needed to pass">
                                <span class="quiz-stat-value"
                                    data-count="{{ $quiz->passing_score }}">{{ $quiz->passing_score }}%</span>
                                <span class="quiz-stat-label">Passing Score</span>
                            </div>
                            <div class="quiz-stat-card"
                                title="{{ $quiz->max_attempts ? 'Maximum attempts allowed' : 'Unlimited attempts' }}">
                                <span class="quiz-stat-value"
                                    data-count="{{ $quiz->max_attempts ?? 'unlimited' }}">{{ $quiz->max_attempts ?? '∞' }}</span>
                                <span class="quiz-stat-label">Max Attempts</span>
                            </div>
                            <div class="quiz-stat-card"
                                title="{{ $quiz->time_limit ? 'Time limit in minutes' : 'No time limit' }}">
                                <span class="quiz-stat-value">{{ $quiz->time_limit ?? '∞' }}</span>
                                <span class="quiz-stat-label">{{ $quiz->time_limit ? 'Minutes' : 'No Limit' }}</span>
                            </div>
                        </div>

                        @auth
                            @if ($finishedAttempts->isNotEmpty())
                                @php
                                    $bestScore = $finishedAttempts->max('percentage');
                                    $attemptCount = $userAttempts->count();
                                @endphp
                                <div class="pp-block">
                                    <div class="pp-block__row">
                                        <span>Your Best Score:
                                            <strong
                                                class="{{ $bestScore >= $quiz->passing_score ? 'pp-pass' : 'pp-fail' }}">{{ number_format($bestScore, 1) }}%</strong></span>
                                        <small>{{ $attemptCount }}/{{ $quiz->max_attempts ?? '∞' }} attempts used</small>
                                    </div>
                                    <div class="pp-bar" role="progressbar" aria-label="Best score progress"
                                        aria-valuenow="{{ $bestScore }}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="score-bar {{ $bestScore >= $quiz->passing_score ? 'is-pass' : 'is-below' }}"
                                            style="width: 0%" data-width="{{ $bestScore }}%"></div>
                                    </div>
                                </div>
                            @endif
                        @endauth

                        @if ($quiz->instructions)
                            <div class="pp-block">
                                <h2 class="pp-section-title">Instructions</h2>
                                <div class="quiz-instructions-content">
                                    {!! nl2br(e($quiz->instructions)) !!}
                                </div>
                            </div>
                        @endif

                        @auth
                            @if ($userAttempts && $userAttempts->count() > 0)
                                <div class="pp-block">
                                    <h2 class="pp-section-title">Your Previous Attempts</h2>
                                    <ul>
                                        @foreach ($userAttempts as $prevAttempt)
                                            <li class="attempt-card">
                                                <div>
                                                    <strong>Attempt #{{ $prevAttempt->attempt_number }}</strong>
                                                    <small
                                                        title="{{ $prevAttempt->completed_at ? $prevAttempt->completed_at->format('M d, Y H:i') : 'In Progress' }}">
                                                        {{ $prevAttempt->completed_at ? $prevAttempt->completed_at->diffForHumans() : 'In Progress' }}
                                                    </small>
                                                </div>
                                                @if ($prevAttempt->status === 'completed')
                                                    <div class="attempt-card__score">
                                                        <strong
                                                            class="{{ $prevAttempt->passed ? 'pp-pass' : 'pp-fail' }}">{{ number_format($prevAttempt->percentage, 1) }}%</strong>
                                                        <small>{{ $prevAttempt->score }}/{{ $prevAttempt->total_points }}</small>
                                                    </div>
                                                    <span
                                                        class="pp-badge {{ $prevAttempt->passed ? 'pp-badge--green' : 'pp-badge--red' }}">{{ $prevAttempt->passed ? 'Passed' : 'Failed' }}</span>
                                                @else
                                                    <span class="pp-badge pp-badge--grey">Not submitted</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @php
                                $canTake = !$unfinishedAttempt;
                                $attemptCount = $userAttempts ? $userAttempts->count() : 0;

                                if (!$quiz->allow_retake && $attemptCount > 0) {
                                    $canTake = false;
                                }
                                if ($quiz->max_attempts && $attemptCount >= $quiz->max_attempts) {
                                    $canTake = false;
                                }
                            @endphp

                            @if ($unfinishedAttempt)
                                <div class="pp-note" role="status">
                                    <i class="fas fa-info-circle" aria-hidden="true"></i>
                                    <div>
                                        <strong>You have an unfinished attempt</strong>
                                        <p>Continue attempt #{{ $unfinishedAttempt->attempt_number }} and submit it to get your score.</p>
                                    </div>
                                </div>
                                <div class="pp-actions">
                                    <a href="{{ route('pepsol.quiz.take', ['pepsolName' => $pepsolName, 'lesson' => $lesson, 'quiz' => $quiz, 'attempt' => $unfinishedAttempt]) }}"
                                        class="pp-btn pp-btn--primary pp-btn--large">Continue Quiz</a>
                                </div>
                            @elseif ($canTake)
                                @php
                                    $details = array_filter([
                                        $quiz->questions_count . ' ' . Str::plural('question', $quiz->questions_count) . '. Passing score: ' . $quiz->passing_score . '%.',
                                        'This is attempt ' . ($attemptCount + 1) . ($quiz->max_attempts ? " of {$quiz->max_attempts}" : '') . '.' . ($attemptCount ? ' Only your best score counts.' : ''),
                                        $quiz->time_limit ? "You have {$quiz->time_limit} minutes. The timer cannot be paused, so please check your internet connection first." : null,
                                    ]);
                                @endphp
                                <form class="pp-actions" method="POST" data-confirm="Ready to begin?" data-confirm-text="{{ implode("\n\n", $details) }}" data-confirm-button="Start now"
                                    action="{{ route('pepsol.quiz.start', ['pepsolName' => $pepsolName, 'lesson' => $lesson, 'quiz' => $quiz]) }}">
                                    @csrf
                                    <button type="submit" class="pp-btn pp-btn--primary pp-btn--large start-quiz-btn"
                                        aria-label="{{ $attemptCount > 0 ? 'Retake Quiz: ' . $quiz->title : 'Start Quiz: ' . $quiz->title }}">
                                        {{ $attemptCount > 0 ? 'Retake Quiz' : 'Start Quiz' }}
                                    </button>
                                </form>
                            @else
                                <div class="pp-note" role="status">
                                    <i class="fas fa-info-circle" aria-hidden="true"></i>
                                    <div>
                                        <strong>Maximum attempts reached</strong>
                                        @if ($quiz->max_attempts)
                                            <p>You have used all {{ $quiz->max_attempts }} available attempts for this
                                                quiz.</p>
                                        @else
                                            <p>This quiz can only be taken once.</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="pp-actions">
                                <a href="{{ route('login') }}" class="pp-btn pp-btn--primary pp-btn--large"
                                    aria-label="Login to Take Quiz: {{ $quiz->title }}">Login to Take Quiz</a>
                            </div>
                        @endauth
                    </div>
                </section>
            </div>
        </div>

        <div class="keyboard-shortcuts visually-hidden" aria-live="polite">
            Press Enter to start the quiz
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/pepsol/quiz-intro.js') }}?v={{ @filemtime(public_path('js/pepsol/quiz-intro.js')) }}"></script>
@endpush
