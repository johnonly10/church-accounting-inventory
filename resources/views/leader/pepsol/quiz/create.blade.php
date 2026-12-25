@extends('layouts.leader')

@push('styles')
    @vite('resources/css/pages/leader-quiz-form.css')
@endpush

@section('content')
    <main class="container-fluid page-shell px-3 px-md-4 py-4">
        <x-page-title title="Create Quiz" active="Create Quiz" home="Quizzes" :home-route="route('leader.pepsol-quiz.index')" />

        @if ($errors->any())
            <aside class="alert alert-danger mb-4" role="alert">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </aside>
        @endif

        <output id="toast-region" aria-live="polite"></output>

        <form id="quizForm" action="{{ route('leader.pepsol-quiz.store') }}" method="POST" novalidate>
            @csrf

            <section class="ewm-card" aria-labelledby="quiz-info-heading">
                <header class="ewm-card-header d-flex align-items-center justify-content-between"
                    onclick="toggleSection(this)"
                    onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();toggleSection(this);}"
                    role="button" tabindex="0" aria-expanded="true">
                    <div>
                        <h2 class="ewm-card-title" id="quiz-info-heading">Quiz Information</h2>
                        <p class="ewm-card-subtitle">Basic quiz settings and configuration</p>
                    </div>
                    <span class="ewm-toggle-icon" data-open="true" aria-hidden="true">
                        <i class="fas fa-angle-down"></i>
                    </span>
                </header>

                <div class="ewm-card-body">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="lesson-select" class="form-label">
                                Lesson <span class="text-danger" aria-label="required">*</span>
                            </label>
                            <select id="lesson-select" name="pepsol_lesson_id" class="form-select" required>
                                <option value="">Select a lesson</option>
                                @foreach ($lessons as $lesson)
                                    <option value="{{ $lesson->id }}"
                                        {{ old('pepsol_lesson_id') == $lesson->id ? 'selected' : '' }}>
                                        {{ $lesson->title }}
                                        @if ($lesson->pepsol)
                                            ({{ $lesson->pepsol->description ? Str::limit($lesson->pepsol->description, 30) : '' }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback-text">Please select a lesson.</div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="quiz-title" class="form-label">
                                Quiz Title <span class="text-danger" aria-label="required">*</span>
                            </label>
                            <input type="text" id="quiz-title" name="title" class="form-control"
                                placeholder="e.g. Understanding the Holy Spirit Quiz" value="{{ old('title') }}" required>
                            <div class="invalid-feedback-text">Please enter a quiz title.</div>
                        </div>

                        <div class="col-12 mb-4">
                            <label for="quiz-description" class="form-label">
                                Description <span class="text-optional">— optional</span>
                            </label>
                            <textarea id="quiz-description" name="description" class="form-control" maxlength="255" rows="3"
                                placeholder="Brief description of this quiz...">{{ old('description') }}</textarea>
                        </div>

                        <div class="col-12 mb-4">
                            <label for="quiz-instructions" class="form-label">
                                Instructions <span class="text-optional">— optional</span>
                            </label>
                            <textarea id="quiz-instructions" name="instructions" class="form-control" maxlength="255" rows="3"
                                placeholder="Instructions for taking this quiz...">{{ old('instructions') }}</textarea>
                        </div>

                        <div class="col-md-6 mb-6">
                            <label for="passing-score" class="form-label">
                                Passing Score (%) <span class="text-danger" aria-label="required">*</span>
                            </label>
                            <input type="number" id="passing-score" name="passing_score" class="form-control"
                                min="0" max="100" value="{{ old('passing_score', 70) }}" required>
                        </div>

                        {{-- <div class="col-md-4 mb-4">
                            <label for="time-limit" class="form-label">
                                Time Limit (minutes) <span class="text-optional">— optional</span>
                            </label>
                            <input type="number" id="time-limit" name="time_limit" class="form-control" min="1"
                                placeholder="Leave empty for no limit" value="{{ old('time_limit') }}">
                        </div> --}}

                        <div class="col-md-6 mb-6">
                            <label for="max-attempts" class="form-label">
                                Max Attempts <span class="text-optional">— optional</span>
                            </label>
                            <input type="number" id="max-attempts" name="max_attempts" class="form-control" min="1"
                                placeholder="Leave empty for unlimited" value="{{ old('max_attempts') }}">
                        </div>

                        <div class="col-md-6 mb-4">
                            <div class="form-check">
                                <input type="checkbox" id="allow-retake" name="allow_retake" class="form-check-input"
                                    value="1" {{ old('allow_retake', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="allow-retake">Allow Retake</label>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <fieldset>
                                <legend class="form-label">Status</legend>
                                <div class="status-pills" id="status-pills">
                                    <label class="status-pill-label" for="status-published" data-status="published">
                                        <input type="radio" id="status-published" name="status" value="published"
                                            {{ old('status', 'draft') === 'published' ? 'checked' : '' }}>
                                        <span class="status-dot" aria-hidden="true"></span>
                                        Published
                                    </label>
                                    <label class="status-pill-label" for="status-draft" data-status="draft">
                                        <input type="radio" id="status-draft" name="status" value="draft"
                                            {{ old('status', 'draft') === 'draft' ? 'checked' : '' }}>
                                        <span class="status-dot" aria-hidden="true"></span>
                                        Draft
                                    </label>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                </div>
            </section>

            <section class="ewm-card" aria-labelledby="questions-heading">
                <header class="ewm-card-header d-flex align-items-center justify-content-between"
                    onclick="toggleSection(this)"
                    onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();toggleSection(this);}"
                    role="button" tabindex="0" aria-expanded="true">
                    <div>
                        <h2 class="ewm-card-title" id="questions-heading">Questions</h2>
                        <p class="ewm-card-subtitle">Add questions with multiple choice options</p>
                    </div>
                    <span class="ewm-toggle-icon" data-open="true" aria-hidden="true">
                        <i class="fas fa-angle-down"></i>
                    </span>
                </header>

                <div class="ewm-card-body">
                    <div class="quiz-summary-bar" id="quiz-summary" aria-live="polite">
                        <span class="summary-item"><i class="fas fa-circle-question"></i> <span
                                id="summary-question-count">0</span> questions</span>
                        <span class="summary-item"><i class="fas fa-star"></i> <span id="summary-point-total">0</span>
                            points total</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4"
                        style="gap:10px; flex-wrap: wrap;">
                        <h4 class="mb-0">Question List</h4>
                        <div class="d-flex" style="gap:8px;">
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="collapseAllBtn"
                                onclick="toggleCollapseAll()">
                                <i class="fas fa-compress mr-1"></i> Collapse All
                            </button>
                            <button type="button" class="btn btn-primary btn-sm" onclick="addQuestion()">
                                <i class="fas fa-plus mr-1"></i> Add Question
                            </button>
                        </div>
                    </div>

                    <div id="questions-empty-state" class="questions-empty-state">
                        <i class="fas fa-list-check" aria-hidden="true"></i>
                        <p>No questions yet. Click "Add Question" to get started.</p>
                    </div>

                    <div id="questions-container"></div>
                </div>
            </section>

            <footer class="mt-4">
                <x-buttons.form-action primaryTitle="Create Quiz" primaryId="createQuizBtn" :cancel-route="route('leader.pepsol-quiz.index')" />
            </footer>
        </form>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('js/leader/quiz-form.js') }}?v={{ @filemtime(public_path('js/leader/quiz-form.js')) }}"></script>
    <script>
        let questionCounter = 0;

        let optionCounter = 0;

        function addQuestion() {
            questionCounter++;
            const questionId = `question_${questionCounter}`;
            const container = document.getElementById('questions-container');

            const questionHtml = `
                <div class="question-card" id="${questionId}" data-question-num="${questionCounter}">
                    <header class="question-card-header d-flex align-items-center justify-content-between" role="button" tabindex="0" aria-expanded="true">
                        <div class="question-card-title-group">
                            <span class="badge bg-primary">Q${questionCounter}</span>
                            <span class="font-weight-bold">Question ${questionCounter}</span>
                            <span class="question-card-preview" data-role="preview"></span>
                        </div>
                        <div class="d-flex align-items-center" style="gap:8px;">
                            <span class="ewm-toggle-icon" style="width:30px;height:30px;" aria-hidden="true">
                                <i class="fas fa-angle-down"></i>
                            </span>
                            <button type="button" class="btn btn-outline-danger btn-sm" data-action="remove-question" aria-label="Remove question ${questionCounter}">
                                <i class="fas fa-trash mr-1"></i> Remove
                            </button>
                        </div>
                    </header>
                    <div class="card-body-collapse">
                        <div class="question-card-body">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="question-text-${questionId}" class="form-label">
                                        Question Text <span class="text-danger">*</span>
                                    </label>
                                    <textarea id="question-text-${questionId}" name="questions[${questionCounter}][question_text]" class="form-control" rows="3" placeholder="Enter your question..." required></textarea>
                                    <div class="invalid-feedback-text">Question text is required.</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="question-explanation-${questionId}" class="form-label">
                                        Explanation <span class="text-optional">— optional</span>
                                    </label>
                                    <textarea id="question-explanation-${questionId}" name="questions[${questionCounter}][explanation]" class="form-control" rows="2" placeholder="Explanation shown after answering..."></textarea>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="question-reference-${questionId}" class="form-label">
                                        Scripture Reference <span class="text-optional">— optional</span>
                                    </label>
                                    <input type="text" id="question-reference-${questionId}" name="questions[${questionCounter}][reference]" class="form-control" maxlength="255" placeholder="e.g. John 3:16">
                                </div>

                                <div class="col-md-2 mb-3">
                                    <label for="question-points-${questionId}" class="form-label">
                                        Points <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" id="question-points-${questionId}" name="questions[${questionCounter}][points]" class="form-control" min="1" value="1" required>
                                </div>

                                <div class="col-12">
                                    <input type="hidden" name="questions[${questionCounter}][sort_order]" value="${questionCounter - 1}">

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0">Options</h5>
                                        <button type="button" class="btn btn-outline-primary btn-sm" data-action="add-option">
                                            <i class="fas fa-plus mr-1"></i> Add Option
                                        </button>
                                    </div>
                                    <div id="options-${questionId}" class="options-container"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', questionHtml);

            addOption(questionId, questionCounter);
            addOption(questionId, questionCounter);

            updateQuestionNumbers();
            refreshEmptyState();
            updateQuizSummary();
        }

        function addOption(questionId, questionNum) {
            optionCounter++;
            const optionId = `option_${optionCounter}`;
            const container = document.getElementById(`options-${questionId}`);
            const optionCount = container.children.length;

            const optionHtml = `
                <div class="option-item" id="${optionId}">
                    <div class="row align-items-end">
                        <div class="col-md-7 mb-2 mb-md-0">
                            <label for="option-text-${optionId}" class="form-label">Option Text <span class="text-danger">*</span></label>
                            <input type="text" id="option-text-${optionId}" name="questions[${questionNum}][options][${optionCounter}][option_text]" class="form-control" placeholder="Enter option text..." required>
                            <input type="hidden" name="questions[${questionNum}][options][${optionCounter}][sort_order]" value="${optionCount}">
                        </div>
                        <div class="col-md-3 mb-2 mb-md-0">
                            <div class="form-check">
                                <input type="radio" id="correct-${optionId}" name="questions[${questionNum}][correct_option]" value="${optionCounter}" class="form-check-input correct-radio">
                                <label class="form-check-label" for="correct-${optionId}">
                                    <span class="correct-badge">Correct Answer</span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-danger btn-sm w-100" data-action="remove-option">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="questions[${questionNum}][options][${optionCounter}][is_correct]" value="0" class="correct-hidden">
                </div>
            `;

            container.insertAdjacentHTML('beforeend', optionHtml);
            refreshOptionRemoveState(questionId);
        }

        document.getElementById('quizForm').addEventListener('submit', function(e) {
            const lessonSelect = document.getElementById('lesson-select');
            const quizTitleInput = document.getElementById('quiz-title');
            const lessonId = lessonSelect.value;
            const quizTitle = quizTitleInput.value.trim();
            const questions = document.querySelectorAll('#questions-container .question-card');

            document.querySelectorAll('.is-invalid').forEach(el => clearFieldError(el));

            let firstInvalidEl = null;
            let hasError = false;

            if (!lessonId) {
                e.preventDefault();
                toast('Please select a lesson.', 'bad');
                markFieldError(lessonSelect);
                firstInvalidEl = firstInvalidEl || lessonSelect;
                hasError = true;
            }

            if (!quizTitle) {
                e.preventDefault();
                toast('Please enter a quiz title.', 'bad');
                markFieldError(quizTitleInput);
                firstInvalidEl = firstInvalidEl || quizTitleInput;
                hasError = true;
            }

            if (questions.length === 0) {
                e.preventDefault();
                toast('Please add at least one question.', 'bad');
                hasError = true;
            }

            questions.forEach((question, index) => {
                const questionTextEl = question.querySelector('textarea[name*="[question_text]"]');
                const questionText = questionTextEl.value.trim();
                const options = question.querySelectorAll('.option-item');
                const correctSelected = question.querySelector('.correct-radio:checked');

                if (!questionText) {
                    e.preventDefault();
                    toast(`Question ${index + 1} text is required.`, 'bad');
                    markFieldError(questionTextEl);
                    firstInvalidEl = firstInvalidEl || questionTextEl;
                    hasError = true;
                }

                if (options.length < 2) {
                    e.preventDefault();
                    toast(`Question ${index + 1} must have at least 2 options.`, 'bad');
                    hasError = true;
                }

                if (!correctSelected) {
                    e.preventDefault();
                    toast(`Please select the correct answer for question ${index + 1}.`, 'bad');
                    hasError = true;
                }

                options.forEach(option => {
                    const optionTextEl = option.querySelector('input[type="text"]');
                    const optionText = optionTextEl.value.trim();
                    if (!optionText) {
                        e.preventDefault();
                        toast(`All options in question ${index + 1} must have text.`, 'bad');
                        markFieldError(optionTextEl);
                        firstInvalidEl = firstInvalidEl || optionTextEl;
                        hasError = true;
                    }
                });
            });

            if (hasError) {
                if (firstInvalidEl) {
                    const parentCard = firstInvalidEl.closest('.question-card');
                    if (parentCard) {
                        const collapse = parentCard.querySelector('.card-body-collapse');
                        const header = parentCard.querySelector('.question-card-header');
                        if (collapse && collapse.classList.contains('collapsed')) {
                            collapse.classList.remove('collapsed');
                            if (header) header.setAttribute('aria-expanded', 'true');
                        }
                    }
                    firstInvalidEl.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    firstInvalidEl.focus({
                        preventScroll: true
                    });
                }
                return false;
            }

            const submitBtn = document.getElementById('createQuizBtn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Creating Quiz...';
            }

            return true;
        });

        // Put back questions typed before the page came back with an error.
        Object.values(@json(old('questions', []))).forEach(question => {
            addQuestion();
            const card = questionsContainer.lastElementChild;
            const options = Object.values(question.options || {});

            for (let i = 2; i < options.length; i++) addOption(card.id, card.dataset.questionNum);

            ['question_text', 'explanation', 'reference', 'points'].forEach(field => {
                card.querySelector(`[name$="[${field}]"]`).value = question[field] || '';
            });
            updateQuestionPreview(card.id, question.question_text || '');

            card.querySelectorAll('.option-item').forEach((item, index) => {
                const option = options[index] || {};
                item.querySelector('input[type="text"]').value = option.option_text || '';
                if (option.is_correct == 1) {
                    const radio = item.querySelector('.correct-radio');
                    radio.checked = true;
                    radio.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));
                }
            });
        });
    </script>
@endpush
