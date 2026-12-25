@extends('layouts.guest')

@push('styles')
    @include('guest.pepsol.partials.assets')
@endpush

@section('content')
    @php
        $canRetake =
            $hasUnfinished ||
            ($quiz->allow_retake && (!$quiz->max_attempts || $attempt->attempt_number < $quiz->max_attempts));

        // Correct answers stay hidden while the user still has attempts left:
        // - retakes off: shown right away
        // - retakes on with max_attempts: shown only after the last attempt, passed or not
        // - an earlier attempt still open on a limited quiz: hidden until that one is submitted too
        // - retakes on without a limit: shown once passed, since there is no last attempt
        if (!$quiz->allow_retake) {
            $showCorrectAnswers = !$hasUnfinished;
        } elseif ($quiz->max_attempts) {
            $showCorrectAnswers = !$hasUnfinished && $attempt->attempt_number >= $quiz->max_attempts;
        } else {
            $showCorrectAnswers = (bool) $attempt->passed;
        }

        $attemptsLeft = $quiz->max_attempts ? max(0, $quiz->max_attempts - $attempt->attempt_number) : null;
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
                [
                    'label' => $quiz->title,
                    'url' => route('pepsol.quiz.show', ['pepsolName' => $pepsolName, 'lesson' => $lesson, 'quiz' => $quiz]),
                ],
                ['label' => 'Results'],
            ]"
            badge="Quiz Results"
            :title="$quiz->title" />

        <div class="pp-wrap pp-wrap--narrow pp-body">
            <section class="pp-card pp-result" aria-labelledby="result-title">
                <div class="pp-result__top">
                    <div>
                        <span class="pp-badge {{ $attempt->passed ? 'pp-badge--green' : 'pp-badge--red' }}">
                            {{ $attempt->passed ? 'Passed' : 'Not passed yet' }}
                        </span>
                        <h2 class="pp-result__title" id="result-title">
                            {{ $attempt->passed ? 'Congratulations!' : 'Keep Learning' }}</h2>
                        <p class="pp-result__text">
                            {{ $attempt->passed ? 'You passed the quiz!' : "You didn't pass this time. Don't give up!" }}
                        </p>
                    </div>
                    <span class="pp-result__score {{ $attempt->passed ? 'pp-pass' : '' }}" aria-hidden="true">
                        {{ number_format($attempt->percentage, 1) }}%
                    </span>
                </div>

                <div class="pp-scale" aria-hidden="true">
                    <div class="pp-bar">
                        <div class="{{ $attempt->passed ? 'is-pass' : 'is-below' }}"
                            style="width: {{ $attempt->percentage }}%"></div>
                    </div>
                    <span class="pp-scale__mark" style="left: {{ $quiz->passing_score }}%"></span>
                </div>

                <div class="pp-note {{ $attempt->passed ? 'pp-note--green' : 'pp-note--amber' }}">
                    <div>
                        <strong>{{ $attempt->passed ? 'Excellent Work!' : 'Almost There!' }}</strong>
                        <p>
                            @if ($attempt->passed)
                                You've demonstrated understanding of this topic.
                                @if ($quiz->passing_score - $attempt->percentage < 10)
                                    Great job! You're ready to advance.
                                @else
                                    Keep up the good work!
                                @endif
                            @else
                                You're {{ number_format($quiz->passing_score - $attempt->percentage, 1) }}% away
                                from passing.
                                @if ($canRetake)
                                    Focus on the questions you missed and try again.
                                @else
                                    Review the correct answers below to keep learning.
                                @endif
                            @endif
                        </p>
                    </div>
                </div>

                <div class="pp-stats">
                    <div class="quiz-stat-card">
                        <span class="quiz-stat-value">{{ $attempt->score }}/{{ $attempt->total_points }}</span>
                        <span class="quiz-stat-label">Score</span>
                    </div>
                    <div class="quiz-stat-card">
                        <span class="quiz-stat-value">{{ number_format($attempt->percentage, 1) }}%</span>
                        <span class="quiz-stat-label">Percentage</span>
                    </div>
                    <div class="quiz-stat-card">
                        <span class="quiz-stat-value">{{ $quiz->passing_score }}%</span>
                        <span class="quiz-stat-label">Passing Score</span>
                    </div>
                </div>

                @if (!$showCorrectAnswers)
                    <div class="pp-note pp-note--amber">
                        <i class="fas fa-lock" aria-hidden="true"></i>
                        <div>
                            <strong>Answers Hidden:</strong>
                            @if ($hasUnfinished)
                                You have an unfinished attempt. Submit it first to see the correct answers.
                            @elseif ($attemptsLeft)
                                Correct answers will show after you use all {{ $quiz->max_attempts }} attempts. You
                                have {{ $attemptsLeft }} {{ Str::plural('attempt', $attemptsLeft) }} left.
                            @else
                                Correct answers will show once you pass. Review the lesson material and try again!
                            @endif
                        </div>
                    </div>
                @endif

                <div class="pp-actions">
                    @if ($canRetake)
                        <form
                            action="{{ route('pepsol.quiz.start', ['pepsolName' => $pepsolName, 'lesson' => $lesson, 'quiz' => $quiz]) }}"
                            method="POST">
                            @csrf
                            <button type="submit" class="pp-btn pp-btn--primary">Retake Quiz</button>
                        </form>
                    @endif
                    <a href="{{ route('pepsol.details', ['pepsolName' => $pepsolName, 'lesson' => $lesson]) }}"
                        class="pp-btn pp-btn--outline">Back to Lesson</a>
                    <a href="{{ route('pepsol.quiz.show', ['pepsolName' => $pepsolName, 'lesson' => $lesson, 'quiz' => $quiz]) }}"
                        class="pp-btn pp-btn--quiet">Quiz Overview</a>
                </div>
            </section>

            <section aria-labelledby="review-title">
                <div class="pp-block__row">
                    <h2 class="pp-section-title" id="review-title">Review Your Answers</h2>
                    <div class="pp-filter-buttons" role="group" aria-label="Filter answers">
                        <button type="button" class="active" data-filter="all">All</button>
                        <button type="button" data-filter="correct">Correct</button>
                        <button type="button" data-filter="incorrect">Incorrect</button>
                    </div>
                </div>

                <div class="pp-review__tools">
                    <input type="text" class="pp-field" id="questionSearch" placeholder="Search questions..."
                        aria-label="Search questions">
                    <nav class="pp-numbers" id="questionNavigator" aria-label="Jump to question">
                        @foreach ($attempt->answers as $index => $answer)
                            <a href="#question-{{ $index }}"
                                class="question-nav-btn {{ $answer->is_correct ? 'is-correct' : 'is-incorrect' }}"
                                data-question="{{ $index }}"
                                aria-label="Question {{ $index + 1 }}, {{ $answer->is_correct ? 'correct' : 'incorrect' }}">{{ $index + 1 }}</a>
                        @endforeach
                    </nav>
                </div>

                @foreach ($attempt->answers as $index => $answer)
                    <article class="answer-review-item" id="question-{{ $index }}">
                        <div class="pp-answer__top">
                            <span class="pp-badge">Q{{ $index + 1 }}</span>
                            @if ($answer->is_correct)
                                <span class="pp-badge pp-badge--green"><i class="fas fa-check-circle"
                                        aria-hidden="true"></i>Correct</span>
                            @else
                                <span class="pp-badge pp-badge--red"><i class="fas fa-times-circle"
                                        aria-hidden="true"></i>Incorrect</span>
                            @endif
                            <small>{{ $answer->question->points }} point(s)</small>
                        </div>

                        <h3 class="answer-question-text">{{ $answer->question->question_text }}</h3>

                        @if (!$answer->selected_option_id)
                            <p class="pp-fail">You did not answer this question.</p>
                        @endif

                        @if ($answer->question->reference)
                            <p class="question-reference">
                                <i class="fas fa-book-open" aria-hidden="true"></i> {{ $answer->question->reference }}
                            </p>
                        @endif

                        <ul class="answer-options-review">
                            @foreach ($answer->question->options as $option)
                                @php
                                    // The right answer is only revealed when $showCorrectAnswers allows it
                                    $isSelected = $answer->selected_option_id == $option->id;
                                    $revealCorrect = $showCorrectAnswers && $option->is_correct;
                                    $selectedIsRight = $showCorrectAnswers ? $option->is_correct : $answer->is_correct;

                                    if ($isSelected && $selectedIsRight) {
                                        $optionClass = 'option-correct';
                                        $optionIcon = 'fas fa-check-circle';
                                    } elseif ($isSelected) {
                                        $optionClass = 'option-wrong';
                                        $optionIcon = 'fas fa-times-circle';
                                    } elseif ($revealCorrect) {
                                        $optionClass = 'option-correct-missed';
                                        $optionIcon = 'fas fa-check';
                                    } else {
                                        $optionClass = '';
                                        $optionIcon = 'far fa-circle';
                                    }
                                @endphp
                                <li class="option-review-item {{ $optionClass }}">
                                    <i class="{{ $optionIcon }}" aria-hidden="true"></i>
                                    <span>{{ $option->option_text }}</span>
                                    @if ($isSelected || $revealCorrect)
                                        <span class="option-review-tags">
                                            @if ($isSelected)
                                                <span class="pp-badge pp-badge--grey">Your Answer</span>
                                            @endif
                                            @if ($revealCorrect)
                                                <span class="pp-badge pp-badge--green">Correct Answer</span>
                                            @endif
                                        </span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>

                        @if ($answer->question->explanation && ($showCorrectAnswers || $answer->is_correct))
                            <div class="pp-note answer-explanation">
                                <i class="fas fa-info-circle" aria-hidden="true"></i>
                                <div><strong>Explanation:</strong> {{ $answer->question->explanation }}</div>
                            </div>
                        @endif
                    </article>
                @endforeach

                @if (!$showCorrectAnswers)
                    <div class="pp-note">
                        <i class="fas fa-info-circle" aria-hidden="true"></i>
                        <div>
                            <strong>Study Tip:</strong> Review the lesson material to find the correct answers. You can
                            retake the quiz to improve your score!
                        </div>
                    </div>
                @endif
            </section>

            <div class="pp-actions pp-result__end">
                @if ($canRetake)
                    <form
                        action="{{ route('pepsol.quiz.start', ['pepsolName' => $pepsolName, 'lesson' => $lesson, 'quiz' => $quiz]) }}"
                        method="POST">
                        @csrf
                        <button type="submit" class="pp-btn pp-btn--primary pp-btn--large">Retake Quiz</button>
                    </form>
                @endif
                <a href="{{ route('pepsol.details', ['pepsolName' => $pepsolName, 'lesson' => $lesson]) }}"
                    class="pp-btn pp-btn--outline pp-btn--large">Back to Lesson</a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // The answers kept while taking the quiz are no longer needed.
        try {
            localStorage.removeItem('pepsol-attempt-{{ $attempt->id }}');
        } catch (error) {
            // Storage is blocked, so nothing was kept.
        }

        document.addEventListener('DOMContentLoaded', function() {
            var filterButtons = document.querySelectorAll('[data-filter]');
            var questionItems = document.querySelectorAll('.answer-review-item');
            var searchInput = document.getElementById('questionSearch');
            var navButtons = document.querySelectorAll('.question-nav-btn');

            function updateNavButtons() {
                navButtons.forEach(function(btn) {
                    var index = parseInt(btn.dataset.question);
                    var item = questionItems[index];
                    if (item) {
                        var isVisible = item.style.display !== 'none';
                        btn.style.display = isVisible ? 'inline-block' : 'none';
                    }
                });
            }

            filterButtons.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    filterButtons.forEach(function(b) {
                        b.classList.remove('active');
                    });
                    this.classList.add('active');

                    var filter = this.dataset.filter;
                    questionItems.forEach(function(item) {
                        var isCorrect = item.querySelector('.fa-check-circle') !== null;
                        if (filter === 'all') {
                            item.style.display = 'block';
                        } else if (filter === 'correct') {
                            item.style.display = isCorrect ? 'block' : 'none';
                        } else if (filter === 'incorrect') {
                            item.style.display = !isCorrect ? 'block' : 'none';
                        }
                    });

                    updateNavButtons();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    var search = e.target.value.toLowerCase().trim();
                    questionItems.forEach(function(item) {
                        var text = item.querySelector('.answer-question-text').textContent
                            .toLowerCase();
                        var matches = text.includes(search);
                        item.style.display = matches ? 'block' : 'none';
                    });

                    updateNavButtons();
                });
            }

            navButtons.forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    var targetId = this.getAttribute('href');
                    var target = document.querySelector(targetId);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                        target.style.transition = 'background-color 0.3s ease';
                        target.style.backgroundColor = '#f3f4f6';
                        setTimeout(function() {
                            target.style.backgroundColor = 'transparent';
                        }, 1500);
                    }
                });
            });

            if (window.location.hash) {
                var target = document.querySelector(window.location.hash);
                if (target) {
                    setTimeout(function() {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                        target.style.transition = 'background-color 0.3s ease';
                        target.style.backgroundColor = '#f3f4f6';
                        setTimeout(function() {
                            target.style.backgroundColor = 'transparent';
                        }, 1500);
                    }, 500);
                }
            }
        });

        function shareResult(platform) {
            var url = window.location.href;
            var text =
                'I just completed the quiz "{{ $quiz->title }}" with {{ number_format($attempt->percentage, 1) }}%!';

            var shareUrl = '';
            switch (platform) {
                case 'linkedin':
                    shareUrl = 'https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(url);
                    break;
                case 'twitter':
                    shareUrl = 'https://twitter.com/intent/tweet?text=' + encodeURIComponent(text) + '&url=' +
                        encodeURIComponent(url);
                    break;
                case 'email':
                    shareUrl = 'mailto:?subject=Quiz Results&body=' + encodeURIComponent(text + '\n\n' + url);
                    break;
                default:
                    return;
            }

            if (shareUrl) {
                window.open(shareUrl, '_blank', 'width=600,height=600');
            }
        }
    </script>
@endpush
