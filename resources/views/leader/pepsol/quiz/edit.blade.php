@extends('layouts.leader')

@push('styles')
    @vite('resources/css/pages/leader-quiz-form.css')
@endpush

@section('content')
    <main class="container-fluid page-shell px-3 px-md-4 py-4">
        <x-page-title title="Edit Quiz" active="Edit Quiz" home="Quizzes" :home-route="route('leader.pepsol-quiz.index')" />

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

        <form id="quizForm" action="{{ route('leader.pepsol-quiz.update', $pepsol_quiz) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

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
                                        {{ old('pepsol_lesson_id', $pepsol_quiz->pepsol_lesson_id) == $lesson->id ? 'selected' : '' }}>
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
                                placeholder="e.g. Understanding the Holy Spirit Quiz"
                                value="{{ old('title', $pepsol_quiz->title) }}" required>
                            <div class="invalid-feedback-text">Please enter a quiz title.</div>
                        </div>

                        <div class="col-12 mb-4">
                            <label for="quiz-description" class="form-label">
                                Description <span class="text-optional">— optional</span>
                            </label>
                            <textarea id="quiz-description" name="description" class="form-control" maxlength="255" rows="3"
                                placeholder="Brief description of this quiz...">{{ old('description', $pepsol_quiz->description) }}</textarea>
                        </div>

                        <div class="col-12 mb-4">
                            <label for="quiz-instructions" class="form-label">
                                Instructions <span class="text-optional">— optional</span>
                            </label>
                            <textarea id="quiz-instructions" name="instructions" class="form-control" maxlength="255" rows="3"
                                placeholder="Instructions for taking this quiz...">{{ old('instructions', $pepsol_quiz->instructions) }}</textarea>
                        </div>

                        <div class="col-md-6 mb-6">
                            <label for="passing-score" class="form-label">
                                Passing Score (%) <span class="text-danger" aria-label="required">*</span>
                            </label>
                            <input type="number" id="passing-score" name="passing_score" class="form-control"
                                min="0" max="100"
                                value="{{ old('passing_score', $pepsol_quiz->passing_score) }}" required>
                        </div>

                        <div class="col-md-6 mb-6">
                            <label for="max-attempts" class="form-label">
                                Max Attempts <span class="text-optional">— optional</span>
                            </label>
                            <input type="number" id="max-attempts" name="max_attempts" class="form-control" min="1"
                                placeholder="Leave empty for unlimited"
                                value="{{ old('max_attempts', $pepsol_quiz->max_attempts) }}">
                        </div>

                        <div class="col-md-6 mb-4">
                            <div class="form-check">
                                <input type="checkbox" id="allow-retake" name="allow_retake" class="form-check-input"
                                    value="1" {{ old('allow_retake', $pepsol_quiz->allow_retake) ? 'checked' : '' }}>
                                <label class="form-check-label" for="allow-retake">Allow Retake</label>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <fieldset>
                                <legend class="form-label">Status</legend>
                                <div class="status-pills" id="status-pills">
                                    <label class="status-pill-label" for="status-published" data-status="published">
                                        <input type="radio" id="status-published" name="status" value="published"
                                            {{ old('status', $pepsol_quiz->status) === 'published' ? 'checked' : '' }}>
                                        <span class="status-dot" aria-hidden="true"></span>
                                        Published
                                    </label>
                                    <label class="status-pill-label" for="status-draft" data-status="draft">
                                        <input type="radio" id="status-draft" name="status" value="draft"
                                            {{ old('status', $pepsol_quiz->status) === 'draft' ? 'checked' : '' }}>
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
                <x-buttons.form-action primaryTitle="Update Quiz" primaryId="updateQuizBtn" :cancel-route="route('leader.pepsol-quiz.index')" />
            </footer>
        </form>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('js/leader/quiz-form.js') }}?v={{ @filemtime(public_path('js/leader/quiz-form.js')) }}"></script>
    <script>
        // Initialize counters higher than existing IDs to avoid conflicts
        let questionCounter = {{ $pepsol_quiz->questions->count() }};

        let optionCounter = {{ $pepsol_quiz->questions->sum(function ($q) {return $q->options->count();}) }};

        // Quotes and signs such as < must not break the fields they are placed in.
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text === null || text === undefined ? '' : text;
            return div.innerHTML.replace(/"/g, '&quot;');
        }

        // Members have answered these, so removing them would erase those answers.
        const answeredQuestionIds = new Set(@json($answeredQuestionIds));

        const answeredOptionIds = new Set(@json($answeredOptionIds));

        const lockedButton =
            '<button type="button" class="btn btn-outline-secondary btn-sm" disabled title="Members have answered this, so it cannot be removed"><i class="fas fa-lock mr-1" aria-hidden="true"></i> Answered</button>';

        function addQuestion(questionData = null) {
            questionCounter++;
            const questionNum = questionData ? questionData.num : questionCounter;
            const questionId = `question_${questionNum}`;
            const container = document.getElementById('questions-container');

            const questionText = questionData ? escapeHtml(questionData.question_text) : '';
            const explanation = questionData ? escapeHtml(questionData.explanation) : '';
            const reference = questionData ? escapeHtml(questionData.reference) : '';
            const points = questionData ? questionData.points : 1;
            const sortOrder = questionData ? questionData.sort_order : (container.children.length);
            const existingId = questionData ? questionData.id : '';

            const questionHtml = `
                <div class="question-card" id="${questionId}" data-question-num="${questionNum}">
                    ${existingId ? `<input type="hidden" name="questions[${questionNum}][id]" value="${existingId}">` : ''}
                    <header class="question-card-header d-flex align-items-center justify-content-between" role="button" tabindex="0" aria-expanded="true">
                        <div class="question-card-title-group">
                            <span class="badge bg-primary">Q${questionNum}</span>
                            <span class="font-weight-bold">Question ${questionNum}</span>
                            <span class="question-card-preview" data-role="preview">${questionText ? `— ${questionText}` : ''}</span>
                        </div>
                        <div class="d-flex align-items-center" style="gap:8px;">
                            <span class="ewm-toggle-icon" style="width:30px;height:30px;" aria-hidden="true">
                                <i class="fas fa-angle-down"></i>
                            </span>
                            ${answeredQuestionIds.has(Number(existingId)) ? lockedButton : `<button type="button" class="btn btn-outline-danger btn-sm" data-action="remove-question" aria-label="Remove question ${questionNum}">
                                <i class="fas fa-trash mr-1"></i> Remove
                            </button>`}
                        </div>
                    </header>
                    <div class="card-body-collapse">
                        <div class="question-card-body">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="question-text-${questionId}" class="form-label">
                                        Question Text <span class="text-danger">*</span>
                                    </label>
                                    <textarea id="question-text-${questionId}" name="questions[${questionNum}][question_text]" class="form-control" rows="3" placeholder="Enter your question..." required>${questionText}</textarea>
                                    <div class="invalid-feedback-text">Question text is required.</div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="question-explanation-${questionId}" class="form-label">
                                        Explanation <span class="text-optional">— optional</span>
                                    </label>
                                    <textarea id="question-explanation-${questionId}" name="questions[${questionNum}][explanation]" class="form-control" rows="2" placeholder="Explanation shown after answering...">${explanation}</textarea>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="question-reference-${questionId}" class="form-label">
                                        Scripture Reference <span class="text-optional">— optional</span>
                                    </label>
                                    <input type="text" id="question-reference-${questionId}" name="questions[${questionNum}][reference]" class="form-control" maxlength="255" placeholder="e.g. John 3:16" value="${reference}">
                                </div>

                                <div class="col-md-2 mb-3">
                                    <label for="question-points-${questionId}" class="form-label">
                                        Points <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" id="question-points-${questionId}" name="questions[${questionNum}][points]" class="form-control" min="1" value="${points}" required>
                                </div>

                                <div class="col-12">
                                    <input type="hidden" name="questions[${questionNum}][sort_order]" value="${sortOrder}">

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

            if (questionData && questionData.options) {
                questionData.options.forEach(option => {
                    addOption(questionId, questionNum, option);
                });
            } else {
                addOption(questionId, questionNum);
                addOption(questionId, questionNum);
            }

            updateQuestionNumbers();
            refreshEmptyState();
            updateQuizSummary();
        }

        function addOption(questionId, questionNum, optionData = null) {
            optionCounter++;
            const optionNum = optionData ? optionData.num : optionCounter;
            const optionId = `option_${optionNum}`;
            const container = document.getElementById(`options-${questionId}`);
            const optionCount = container.children.length;

            const optionText = optionData ? escapeHtml(optionData.option_text) : '';
            const isCorrect = optionData ? optionData.is_correct : false;
            const sortOrder = optionData ? optionData.sort_order : optionCount;
            const existingId = optionData ? optionData.id : '';

            const optionHtml = `
                <div class="option-item ${isCorrect ? 'is-correct' : ''}" id="${optionId}">
                    ${existingId ? `<input type="hidden" name="questions[${questionNum}][options][${optionNum}][id]" value="${existingId}">` : ''}
                    <div class="row align-items-end">
                        <div class="col-md-7 mb-2 mb-md-0">
                            <label for="option-text-${optionId}" class="form-label">Option Text <span class="text-danger">*</span></label>
                            <input type="text" id="option-text-${optionId}" name="questions[${questionNum}][options][${optionNum}][option_text]" class="form-control" placeholder="Enter option text..." value="${optionText}" required>
                            <input type="hidden" name="questions[${questionNum}][options][${optionNum}][sort_order]" value="${sortOrder}">
                        </div>
                        <div class="col-md-3 mb-2 mb-md-0">
                            <div class="form-check">
                                <input type="radio" id="correct-${optionId}" name="questions[${questionNum}][correct_option]" value="${optionNum}" class="form-check-input correct-radio" ${isCorrect ? 'checked' : ''}>
                                <label class="form-check-label" for="correct-${optionId}">
                                    <span class="correct-badge">Correct Answer</span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            ${answeredOptionIds.has(Number(existingId)) ? lockedButton : `<button type="button" class="btn btn-outline-danger btn-sm w-100" data-action="remove-option">
                                <i class="fas fa-trash"></i> Remove
                            </button>`}
                        </div>
                    </div>
                    <input type="hidden" name="questions[${questionNum}][options][${optionNum}][is_correct]" value="${isCorrect ? '1' : '0'}" class="correct-hidden">
                </div>
            `;

            container.insertAdjacentHTML('beforeend', optionHtml);
            refreshOptionRemoveState(questionId);
        }

        // Populate existing questions
        function populateExistingQuestions() {
            @if ($errors->any())
                // The page came back with an error: show what was typed, not what is saved.
                const questions = Object.values(@json(old('questions', []))).map(question => ({
                    ...question,
                    options: Object.values(question.options || {}).map(option => ({
                        ...option,
                        is_correct: option.is_correct == 1
                    }))
                }));
                questionCounter = questions.length;
                optionCounter = questions.reduce((total, question) => total + question.options.length, 0);
            @else
                const questions = @json($pepsol_quiz->questions);
            @endif
            questions.forEach((question, index) => {
                const questionData = {
                    num: index + 1,
                    id: question.id || '',
                    question_text: question.question_text,
                    explanation: question.explanation,
                    reference: question.reference,
                    points: question.points,
                    sort_order: question.sort_order,
                    options: question.options.map((option, optIndex) => ({
                        num: optIndex + 1 + optionCounter,
                        id: option.id || '',
                        option_text: option.option_text,
                        is_correct: option.is_correct,
                        sort_order: option.sort_order
                    }))
                };
                addQuestion(questionData);
            });
        }

        // Set initial active status pill
        document.addEventListener('DOMContentLoaded', function() {
            const checkedRadio = document.querySelector('#status-pills input[name="status"]:checked');
            if (checkedRadio) {
                const label = checkedRadio.closest('.status-pill-label');
                if (label) label.classList.add('is-active');
            }
        });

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

            const submitBtn = document.getElementById('updateQuizBtn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Updating Quiz...';
            }

            return true;
        });

        // Initialize the page
        populateExistingQuestions();
    </script>
@endpush
