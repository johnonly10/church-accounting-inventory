@extends('layouts.guest')

@push('styles')
    @include('guest.pepsol.partials.assets')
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
        let currentQuestion = 0;
        const totalQuestions = {{ $quiz->questions->count() }};
        let answeredQuestions = new Set();
        let currentFilter = 'all';
        let isSubmitting = false;

        function navigateQuestion(direction) {
            const newIndex = currentQuestion + direction;
            if (newIndex >= 0 && newIndex < totalQuestions) {
                goToQuestion(newIndex);
            }
        }

        function goToQuestion(index) {
            document.getElementById(`question-${currentQuestion}`).style.display = 'none';
            document.getElementById(`question-${currentQuestion}`).setAttribute('aria-hidden', 'true');
            document.getElementById(`question-${index}`).style.display = 'block';
            document.getElementById(`question-${index}`).setAttribute('aria-hidden', 'false');
            document.getElementById(`question-${index}`).querySelector('.question-text').focus({
                preventScroll: true
            });

            currentQuestion = index;

            const status = answeredQuestions.has(index) ? 'answered' : 'unanswered';
            announceToScreenReader(`Question ${index + 1} of ${totalQuestions}, ${status}`);

            updateNavigation();
            updateProgress();
            updateDots();
            updateStatusCounts();
            applyQuestionFilter();

            document.getElementById(`question-${index}`).scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        function updateNavigation() {
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const submitBtn = document.getElementById('submitBtn');

            prevBtn.style.display = currentQuestion === 0 ? 'none' : 'inline-block';

            if (currentQuestion === totalQuestions - 1) {
                nextBtn.style.display = 'none';
                submitBtn.style.display = 'inline-block';
            } else {
                nextBtn.style.display = 'inline-block';
                submitBtn.style.display = 'none';
            }

            document.getElementById('currentQuestion').textContent = currentQuestion + 1;
        }

        function updateProgress() {
            const progress = ((currentQuestion + 1) / totalQuestions) * 100;
            document.getElementById('progressBar').style.width = progress + '%';
            document.getElementById('progressBar').setAttribute('aria-valuenow', Math.round(progress));
        }

        function updateDots() {
            for (let i = 0; i < totalQuestions; i++) {
                const dot = document.getElementById(`dot-${i}`);
                dot.classList.remove('btn-primary', 'btn-success', 'btn-outline-secondary');

                if (i === currentQuestion) {
                    dot.classList.add('btn-primary');
                    dot.innerHTML = `${i + 1}`;
                } else if (answeredQuestions.has(i)) {
                    dot.classList.add('btn-success');
                    dot.innerHTML = `<i class="fas fa-check"></i> ${i + 1}`;
                } else {
                    dot.classList.add('btn-outline-secondary');
                    dot.innerHTML = `${i + 1}`;
                }

                dot.setAttribute('data-status', answeredQuestions.has(i) ? 'answered' : 'unanswered');
            }
        }

        function updateStatusCounts() {
            const answeredCount = answeredQuestions.size;
            const unansweredCount = totalQuestions - answeredCount;

            document.getElementById('answeredCount').textContent = answeredCount;
            document.getElementById('unansweredCount').textContent = unansweredCount;
        }

        function filterQuestions(filter) {
            currentFilter = filter;

            document.getElementById('filterAll').classList.remove('active');
            document.getElementById('filterAnswered').classList.remove('active');
            document.getElementById('filterUnanswered').classList.remove('active');

            switch (filter) {
                case 'all':
                    document.getElementById('filterAll').classList.add('active');
                    break;
                case 'answered':
                    document.getElementById('filterAnswered').classList.add('active');
                    break;
                case 'unanswered':
                    document.getElementById('filterUnanswered').classList.add('active');
                    break;
            }

            applyQuestionFilter();
        }

        function applyQuestionFilter() {
            const dots = document.querySelectorAll('.question-dot');

            dots.forEach(dot => {
                const status = dot.getAttribute('data-status');

                switch (currentFilter) {
                    case 'all':
                        dot.style.display = 'inline-flex';
                        dot.style.opacity = '1';
                        break;
                    case 'answered':
                        dot.style.display = 'inline-flex';
                        dot.style.opacity = status === 'answered' ? '1' : '0.3';
                        break;
                    case 'unanswered':
                        dot.style.display = 'inline-flex';
                        dot.style.opacity = status === 'unanswered' ? '1' : '0.3';
                        break;
                }
            });
        }

        function confirmSubmit() {
            if (isSubmitting) return;

            const unanswered = totalQuestions - answeredQuestions.size;
            const allAnswered = unanswered === 0;

            const statusHtml = allAnswered ? `
                <div class="pp-note pp-note--green">
                    <i class="fas fa-check" aria-hidden="true"></i>
                    <div><strong>All Questions Answered</strong>Great job! You've answered all questions.</div>
                </div>` : `
                <div class="pp-note pp-note--amber">
                    <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                    <div><strong>Unanswered Questions</strong>You have ${unanswered} unanswered question(s). These will be marked as incorrect.</div>
                </div>`;

            Swal.fire({
                title: 'Submit Quiz?',
                html: `
                    <div class="pp-swal__counts">
                        <div><strong>${answeredQuestions.size}</strong>Answered</div>
                        <div><strong>${unanswered}</strong>Unanswered</div>
                    </div>
                    ${statusHtml}
                    <div class="pp-note">
                        <i class="fas fa-info-circle" aria-hidden="true"></i>
                        <div><strong>Important Reminder</strong>Once submitted, you cannot change your answers. Please review before submitting.</div>
                    </div>`,
                showCancelButton: true,
                confirmButtonText: 'Submit Quiz',
                cancelButtonText: 'Review Answers',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'pp-swal',
                    confirmButton: `pp-btn ${allAnswered ? 'pp-btn--green' : 'pp-btn--primary'}`,
                    cancelButton: 'pp-btn pp-btn--quiet'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    isSubmitting = true;
                    showSubmittingLoader();
                    setTimeout(() => {
                        document.getElementById('quizForm').submit();
                    }, 1500);
                }
            });
        }

        function showSubmittingLoader() {
            Swal.fire({
                html: `
                    <div class="pp-loader">
                        <div class="pp-loader__ring"></div>
                        <strong>Submitting Your Quiz</strong>
                        Please wait while we evaluate your answers...
                    </div>`,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                customClass: {
                    popup: 'pp-swal'
                }
            });
        }

        function showToast(message, type = 'info') {
            const toastContainer = document.getElementById('toastContainer');
            const toastId = 'toast-' + Date.now();

            const iconClass = type === 'success' ? 'fa-check-circle' :
                type === 'warning' ? 'fa-exclamation-triangle' :
                type === 'error' ? 'fa-times-circle' : 'fa-info-circle';

            const bgClass = type === 'success' ? 'bg-success' :
                type === 'warning' ? 'bg-warning' :
                type === 'error' ? 'bg-danger' : 'bg-info';

            const toastHtml = `
                <div id="${toastId}" class="toast align-items-center text-white ${bgClass} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas ${iconClass} me-2"></i>${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            `;

            toastContainer.insertAdjacentHTML('beforeend', toastHtml);

            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement, {
                delay: 3000,
                animation: true
            });

            toast.show();

            toastElement.addEventListener('hidden.bs.toast', function() {
                toastElement.remove();
            });
        }

        function announceToScreenReader(message) {
            const announcer = document.getElementById('screenReaderAnnouncement');
            announcer.textContent = '';
            setTimeout(() => {
                announcer.textContent = message;
            }, 50);
        }

        // Answers are kept in this browser until the quiz is submitted, so a closed page can be continued.
        const answersKey = 'pepsol-attempt-{{ $attempt->id }}';

        function keepAnswers() {
            const chosen = Array.from(document.querySelectorAll('.option-radio:checked')).map(radio => radio.id);
            try {
                localStorage.setItem(answersKey, JSON.stringify(chosen));
            } catch (error) {
                // Storage is blocked. The quiz still works.
            }
        }

        function restoreAnswers() {
            // After an error the page already shows what was sent.
            if (!document.querySelector('.option-radio:checked')) {
                try {
                    JSON.parse(localStorage.getItem(answersKey) || '[]').forEach(id => {
                        const radio = document.getElementById(id);
                        if (radio) radio.checked = true;
                    });
                } catch (error) {
                    // Nothing usable was kept.
                }
            }

            document.querySelectorAll('.option-radio:checked').forEach(radio => {
                answeredQuestions.add(parseInt(radio.dataset.question));
            });
        }

        document.querySelectorAll('.option-radio').forEach(radio => {
            radio.addEventListener('change', function() {
                keepAnswers();
                const questionIndex = parseInt(this.dataset.question);
                const wasAnswered = answeredQuestions.has(questionIndex);

                answeredQuestions.add(questionIndex);
                updateDots();
                updateStatusCounts();
                applyQuestionFilter();

                if (!wasAnswered) {
                    showToast(`Question ${questionIndex + 1} answered`, 'success');
                }

                if (currentQuestion === questionIndex && currentQuestion < totalQuestions - 1) {
                    setTimeout(() => {
                        navigateQuestion(1);
                    }, 500);
                }
            });
        });

        window.addEventListener('beforeunload', function(e) {
            if (answeredQuestions.size > 0 && !isSubmitting) {
                e.preventDefault();
                e.returnValue = 'You have unsaved progress. Are you sure you want to leave?';
                return e.returnValue;
            }
        });

        document.getElementById('quizForm').addEventListener('submit', function() {
            window.removeEventListener('beforeunload', arguments.callee);
        });

        restoreAnswers();
        updateNavigation();
        updateProgress();
        updateDots();
        updateStatusCounts();
    </script>
@endpush
