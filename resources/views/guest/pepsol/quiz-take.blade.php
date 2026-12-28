@extends('layouts.guest')

@include('includes.guest.popups')

@push('styles')
    @vite('resources/css/pages/pepsol.css')
@endpush

@section('content')
    <div class="ewmc-pepsol">
        <x-hero-section
            :breadcrumbs="[
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Pepsol Lessons', 'url' => route('pepsol.lessons', $pepsolName)],
                [
                    'label' => $lesson->title,
                    'url' => route('pepsol.details', ['pepsolName' => $pepsolName, 'lesson' => $lesson]),
                ],
                [
                    'label' => $quiz->title,
                    'url' => route('pepsol.quiz.show', ['pepsolName' => $pepsolName, 'lesson' => $lesson, 'quiz' => $quiz]),
                ],
                ['label' => 'Take Quiz'],
            ]"
            badge="Take Quiz"
            :title="$quiz->title" />

        <div class="pp-wrap pp-wrap--narrow pp-body">
            @if ($errors->any())
                <div class="pp-note pp-note--amber" role="alert">
                    <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form id="quizForm"
                action="{{ route('pepsol.quiz.submit', ['pepsolName' => $pepsolName, 'lesson' => $lesson, 'quiz' => $quiz, 'attempt' => $attempt]) }}"
                method="POST">
                @csrf

                <div class="quiz-progress-bar">
                    <div class="pp-block__row">
                        <span class="quiz-progress-text">Question <span id="currentQuestion">1</span> of
                            {{ $quiz->questions->count() }}</span>
                        <span class="pp-counts">
                            <span>Answered <strong class="pp-pass" id="answeredCount">0</strong></span>
                            <span>Unanswered <strong class="pp-fail"
                                    id="unansweredCount">{{ $quiz->questions->count() }}</strong></span>
                        </span>
                    </div>
                    <div class="pp-bar">
                        <div role="progressbar" style="width: 0%" id="progressBar" aria-label="Quiz progress"
                            aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                @foreach ($quiz->questions as $index => $question)
                    <div class="pp-card quiz-question-card question-slide" id="question-{{ $index }}"
                        style="{{ $index === 0 ? '' : 'display:none;' }}" role="group"
                        aria-labelledby="question-heading-{{ $index }}">
                        <span class="pp-badge">Question {{ $index + 1 }}</span>
                        <span class="pp-badge pp-badge--grey">{{ $question->points }} point(s)</span>
                        <h2 class="question-text" id="question-heading-{{ $index }}" tabindex="-1">
                            {{ $question->question_text }}</h2>
                        @if ($question->reference)
                            <p class="question-reference">
                                <i class="fas fa-book-open" aria-hidden="true"></i> {{ $question->reference }}
                            </p>
                        @endif

                        <div class="question-options">
                            @foreach ($question->options as $option)
                                <label class="option-card" for="option-{{ $question->id }}-{{ $option->id }}">
                                    <input type="radio" id="option-{{ $question->id }}-{{ $option->id }}"
                                        name="answers[{{ $question->id }}]" value="{{ $option->id }}"
                                        class="option-radio" data-question="{{ $index }}"
                                        @checked(old('answers.' . $question->id) == $option->id)>
                                    <span class="option-marker"></span>
                                    <span class="option-text">{{ $option->option_text }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="pp-quiz-buttons">
                    <button type="button" class="pp-btn pp-btn--outline" id="prevBtn" onclick="navigateQuestion(-1)"
                        style="display:none;">
                        <i class="fas fa-arrow-left" aria-hidden="true"></i>Previous
                    </button>
                    <button type="button" class="pp-btn pp-btn--primary" id="nextBtn" onclick="navigateQuestion(1)">
                        Next<i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="pp-btn pp-btn--green" id="submitBtn" style="display:none;"
                        onclick="confirmSubmit()">
                        <i class="fas fa-check" aria-hidden="true"></i>Submit Quiz
                    </button>
                </div>

                <section aria-labelledby="jump-title">
                    <div class="pp-toolbar">
                        <h2 class="pp-section-title" id="jump-title">Jump to Question</h2>
                        <div class="pp-filter-buttons" role="group" aria-label="Highlight questions">
                            <button type="button" class="active" onclick="filterQuestions('all')"
                                id="filterAll">All</button>
                            <button type="button" onclick="filterQuestions('answered')"
                                id="filterAnswered">Answered</button>
                            <button type="button" onclick="filterQuestions('unanswered')"
                                id="filterUnanswered">Unanswered</button>
                        </div>
                    </div>
                    <div class="pp-numbers" id="questionDots">
                        @foreach ($quiz->questions as $index => $q)
                            <button type="button" class="btn-outline-secondary question-dot" id="dot-{{ $index }}"
                                onclick="goToQuestion({{ $index }})"
                                aria-label="Go to question {{ $index + 1 }}" data-status="unanswered">
                                {{ $index + 1 }}
                            </button>
                        @endforeach
                    </div>
                </section>
            </form>
        </div>

        <div class="pp-toasts" id="toastContainer"></div>

        <div aria-live="polite" aria-atomic="true" class="visually-hidden" id="screenReaderAnnouncement"></div>
    </div>
@endsection

@push('scripts')
    <script>
        window.pageData = {{ Js::from([
            'totalQuestions' => $quiz->questions->count(),
            'answersKey' => 'pepsol-attempt-' . $attempt->id,
        ]) }};
    </script>
    <script src="{{ asset('js/pepsol/quiz-take.js') }}?v={{ @filemtime(public_path('js/pepsol/quiz-take.js')) }}"></script>
@endpush
