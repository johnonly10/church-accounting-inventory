@extends('layouts.guest')

@push('styles')
    @include('guest.pepsol.partials.assets')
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
                            <div class="quiz-stat-card" data-bs-toggle="tooltip" title="Total number of questions">
                                <span class="quiz-stat-value"
                                    data-count="{{ $quiz->questions_count }}">{{ $quiz->questions_count }}</span>
                                <span class="quiz-stat-label">Questions</span>
                            </div>
                            <div class="quiz-stat-card" data-bs-toggle="tooltip" title="Score needed to pass">
                                <span class="quiz-stat-value"
                                    data-count="{{ $quiz->passing_score }}">{{ $quiz->passing_score }}%</span>
                                <span class="quiz-stat-label">Passing Score</span>
                            </div>
                            <div class="quiz-stat-card" data-bs-toggle="tooltip"
                                title="{{ $quiz->max_attempts ? 'Maximum attempts allowed' : 'Unlimited attempts' }}">
                                <span class="quiz-stat-value"
                                    data-count="{{ $quiz->max_attempts ?? 'unlimited' }}">{{ $quiz->max_attempts ?? '∞' }}</span>
                                <span class="quiz-stat-label">Max Attempts</span>
                            </div>
                            <div class="quiz-stat-card" data-bs-toggle="tooltip"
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
                                                    <small data-bs-toggle="tooltip"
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
                                <div class="pp-actions">
                                    <button type="button" class="pp-btn pp-btn--primary pp-btn--large start-quiz-btn"
                                        data-bs-toggle="modal" data-bs-target="#startQuizModal"
                                        aria-label="{{ $attemptCount > 0 ? 'Retake Quiz: ' . $quiz->title : 'Start Quiz: ' . $quiz->title }}">
                                        {{ $attemptCount > 0 ? 'Retake Quiz' : 'Start Quiz' }}
                                    </button>
                                </div>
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

        @auth
            @if ($canTake)
                <div class="modal fade pp-modal" id="startQuizModal" tabindex="-1"
                    aria-labelledby="startQuizModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="pp-modal__body">
                                <div class="pp-modal__head">
                                    <h2 class="pp-modal__title" id="startQuizModalLabel">Ready to Begin?</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <p>Please review the quiz details before starting:</p>

                                <ul class="pp-modal__list">
                                    <li><i class="fas fa-check-circle" aria-hidden="true"></i><strong>{{ $quiz->questions_count }}</strong>
                                        questions to answer</li>
                                    <li><i class="fas fa-check-circle" aria-hidden="true"></i>Passing score:
                                        <strong>{{ $quiz->passing_score }}%</strong></li>
                                    @if ($quiz->time_limit)
                                        <li><i class="fas fa-check-circle" aria-hidden="true"></i>Time limit:
                                            <strong>{{ $quiz->time_limit }} minutes</strong></li>
                                    @endif
                                    <li><i class="fas fa-check-circle" aria-hidden="true"></i>Attempt:
                                        <strong>{{ $attemptCount + 1 }}</strong> of
                                        <strong>{{ $quiz->max_attempts ?? '∞' }}</strong></li>
                                </ul>

                                @if ($quiz->time_limit)
                                    <div class="pp-note pp-note--amber">
                                        <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                                        <div>
                                            <strong>Important:</strong> Once started, the timer cannot be paused. Ensure
                                            you have a stable internet connection and enough time to complete the quiz.
                                        </div>
                                    </div>
                                @endif

                                @if ($attemptCount > 0)
                                    <div class="pp-note">
                                        <i class="fas fa-info-circle" aria-hidden="true"></i>
                                        <div>
                                            This will be your <strong>{{ ordinal($attemptCount + 1) }} attempt</strong>.
                                            Only your best score will be recorded.
                                        </div>
                                    </div>
                                @endif

                                <div class="pp-actions">
                                    <button type="button" class="pp-btn pp-btn--quiet"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <form
                                        action="{{ route('pepsol.quiz.start', ['pepsolName' => $pepsolName, 'lesson' => $lesson, 'quiz' => $quiz]) }}"
                                        method="POST" id="startQuizForm">
                                        @csrf
                                        <button type="submit" class="pp-btn pp-btn--primary" id="confirmStartQuiz">Start
                                            Now</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endauth

        <div class="keyboard-shortcuts visually-hidden" aria-live="polite">
            Press Enter to start the quiz
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl, {
                    delay: {
                        show: 500,
                        hide: 100
                    }
                });
            });

            animateStatCards();

            animateProgressBar();

            const startQuizForm = document.getElementById('startQuizForm');
            const confirmStartBtn = document.getElementById('confirmStartQuiz');

            if (confirmStartBtn && startQuizForm) {
                confirmStartBtn.addEventListener('click', function(e) {
                    const originalText = confirmStartBtn.innerHTML;
                    confirmStartBtn.disabled = true;
                    confirmStartBtn.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2" role="status"><span class="visually-hidden">Loading...</span></span>Starting Quiz...';

                    setTimeout(() => {
                        startQuizForm.submit();
                    }, 300);
                });
            }

            const startQuizBtn = document.querySelector('.start-quiz-btn');

            // Enter on a focused link or button (Back, Cancel, Close) should only do that control's own job
            const isOnControl = (e) => e.target.closest('a, button, input, select, textarea') !== null;

            if (startQuizBtn) {
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && !isOnControl(e) && !document.querySelector('.modal.show')) {
                        const modal = document.getElementById('startQuizModal');
                        if (modal) {
                            const bsModal = new bootstrap.Modal(modal);
                            bsModal.show();
                        }
                    }
                });

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && !isOnControl(e) && document.querySelector('#startQuizModal.show')) {
                        if (confirmStartBtn && !confirmStartBtn.disabled) {
                            confirmStartBtn.click();
                        }
                    }
                });
            }

            const lessonLinks = document.querySelectorAll('.lesson-nav-link');
            lessonLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (this.getAttribute('href').includes('#')) {
                        e.preventDefault();
                        const target = document.querySelector(this.getAttribute('href'));
                        if (target) {
                            target.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    }
                });
            });
        });

        function animateStatCards() {
            const statValues = document.querySelectorAll('.quiz-stat-value[data-count]');

            statValues.forEach(element => {
                const count = element.getAttribute('data-count');

                if (count === 'unlimited') {
                    element.textContent = '∞';
                    return;
                }

                const finalValue = parseInt(count);
                if (isNaN(finalValue)) return;

                const currentText = element.textContent;
                const suffix = currentText.includes('%') ? '%' : '';

                animateValue(element, 0, finalValue, 1500, suffix);
            });
        }

        function animateValue(element, start, end, duration, suffix = '') {
            const startTime = performance.now();

            function update(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);

                const easeOutCubic = 1 - Math.pow(1 - progress, 3);
                const current = Math.floor(easeOutCubic * (end - start) + start);

                element.textContent = current + suffix;

                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    element.textContent = end + suffix;
                }
            }

            requestAnimationFrame(update);
        }

        function animateProgressBar() {
            const progressBar = document.querySelector('.score-bar[data-width]');
            if (!progressBar) return;

            const targetWidth = progressBar.getAttribute('data-width');

            setTimeout(() => {
                progressBar.style.width = targetWidth;
            }, 500);
        }

        const startModal = document.getElementById('startQuizModal');
        if (startModal) {
            startModal.addEventListener('shown.bs.modal', function() {
                const confirmBtn = document.getElementById('confirmStartQuiz');
                if (confirmBtn) {
                    confirmBtn.focus();
                }
            });

            startModal.addEventListener('hidden.bs.modal', function() {
                const startBtn = document.querySelector('.start-quiz-btn');
                if (startBtn) {
                    startBtn.focus();
                }
            });
        }
    </script>
@endpush
