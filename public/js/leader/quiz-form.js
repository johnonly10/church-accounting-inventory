// Quiz form: create and edit. The parts that differ are in the pages.

function toggleSection(headerEl) {
    const icon = headerEl.querySelector('[data-open]');
    const isOpen = icon.dataset.open === 'true';
    const body = headerEl.nextElementSibling;
    if (!body) return;
    body.style.display = isOpen ? 'none' : 'block';
    icon.dataset.open = isOpen ? 'false' : 'true';
    headerEl.setAttribute('aria-expanded', String(!isOpen));
    const iconEl = icon.querySelector('i');
    if (iconEl) iconEl.style.transform = isOpen ? 'rotate(-90deg)' : 'rotate(0deg)';
}

function toast(msg, type = 'ok') {
    const r = document.getElementById('toast-region');
    const el = document.createElement('div');
    el.className = 'toastx ' + type;
    el.textContent = msg;
    el.setAttribute('role', 'alert');
    r.appendChild(el);
    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transition = 'opacity .3s';
        setTimeout(() => el.remove(), 300);
    }, 3000);
}

function refreshEmptyState() {
    const container = document.getElementById('questions-container');
    const emptyState = document.getElementById('questions-empty-state');
    emptyState.classList.toggle('d-none-important', container.children.length > 0);
}

function updateQuizSummary() {
    const questions = document.querySelectorAll('#questions-container .question-card');
    let totalPoints = 0;
    questions.forEach(q => {
        const pointsInput = q.querySelector('input[name*="[points]"]');
        const val = pointsInput ? parseInt(pointsInput.value, 10) : 0;
        totalPoints += isNaN(val) ? 0 : val;
    });
    document.getElementById('summary-question-count').textContent = questions.length;
    document.getElementById('summary-point-total').textContent = totalPoints;
}

function clearFieldError(el) {
    if (el) el.classList.remove('is-invalid');
}

function markFieldError(el) {
    if (el) el.classList.add('is-invalid');
}

function updateQuestionPreview(questionId, text) {
    const card = document.getElementById(questionId);
    if (!card) return;
    const preview = card.querySelector('[data-role="preview"]');
    if (!preview) return;
    const trimmed = text.trim();
    preview.textContent = trimmed ? `— ${trimmed}` : '';
}

function refreshOptionRemoveState(questionId) {
    const options = document.querySelectorAll(`#options-${questionId} .option-item`);
    const removeButtons = document.querySelectorAll(`#options-${questionId} [data-action="remove-option"]`);
    const atMinimum = options.length <= 2;
    removeButtons.forEach(btn => {
        btn.disabled = atMinimum;
        btn.title = atMinimum ? 'At least 2 options are required' : '';
    });
}

function toggleQuestionCard(questionId) {
    const card = document.getElementById(questionId);
    if (!card) return;
    const collapse = card.querySelector('.card-body-collapse');
    const header = card.querySelector('.question-card-header');
    if (!collapse || !header) return;

    const isCollapsed = collapse.classList.contains('collapsed');
    collapse.classList.toggle('collapsed', !isCollapsed);
    header.setAttribute('aria-expanded', String(isCollapsed));
}

function toggleCollapseAll() {
    const cards = document.querySelectorAll('#questions-container .question-card');
    const btn = document.getElementById('collapseAllBtn');
    if (!cards.length) {
        toast('Add a question first.', 'bad');
        return;
    }

    const anyExpanded = Array.from(cards).some(card => {
        const collapse = card.querySelector('.card-body-collapse');
        return collapse && !collapse.classList.contains('collapsed');
    });
    const shouldCollapse = anyExpanded;

    cards.forEach(card => {
        const collapse = card.querySelector('.card-body-collapse');
        const header = card.querySelector('.question-card-header');
        if (!collapse || !header) return;
        collapse.classList.toggle('collapsed', shouldCollapse);
        header.setAttribute('aria-expanded', String(!shouldCollapse));
    });

    btn.innerHTML = shouldCollapse ?
        '<i class="fas fa-expand mr-1"></i> Expand All' :
        '<i class="fas fa-compress mr-1"></i> Collapse All';
}

function removeQuestion(questionId) {
    Swal.fire({
        title: 'Remove this question?',
        text: 'This question and all its options will be deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, remove it',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (!result.isConfirmed) return;
        const el = document.getElementById(questionId);
        if (el) el.remove();
        updateQuestionNumbers();
        refreshEmptyState();
        updateQuizSummary();
        Swal.fire({
            title: 'Removed',
            text: 'The question was removed successfully.',
            icon: 'success',
            timer: 1400,
            showConfirmButton: false
        });
    });
}

function updateQuestionNumbers() {
    const questions = document.querySelectorAll('#questions-container .question-card');
    questions.forEach((question, index) => {
        const badge = question.querySelector('.badge');
        const title = question.querySelector('.font-weight-bold');
        if (badge) badge.textContent = `Q${index + 1}`;
        if (title) title.textContent = `Question ${index + 1}`;

        const sortInput = question.querySelector('input[name*="[sort_order]"]');
        if (sortInput) sortInput.value = index;
    });
    updateQuizSummary();
}

const questionsContainer = document.getElementById('questions-container');

questionsContainer.addEventListener('click', function(e) {
    const removeQuestionBtn = e.target.closest('[data-action="remove-question"]');
    if (removeQuestionBtn) {
        e.stopPropagation();
        const card = removeQuestionBtn.closest('.question-card');
        if (card) removeQuestion(card.id);
        return;
    }

    const removeOptionBtn = e.target.closest('[data-action="remove-option"]');
    if (removeOptionBtn) {
        e.stopPropagation();
        const optionItem = removeOptionBtn.closest('.option-item');
        const questionCard = removeOptionBtn.closest('.question-card');
        if (optionItem) optionItem.remove();
        if (questionCard) refreshOptionRemoveState(questionCard.id);
        return;
    }

    const addOptionBtn = e.target.closest('[data-action="add-option"]');
    if (addOptionBtn) {
        e.stopPropagation();
        const questionCard = addOptionBtn.closest('.question-card');
        if (questionCard) addOption(questionCard.id, questionCard.dataset.questionNum);
        return;
    }

    const header = e.target.closest('.question-card-header');
    if (header && !e.target.closest('button, input, label, select, textarea, a')) {
        const card = header.closest('.question-card');
        if (card) toggleQuestionCard(card.id);
    }
});

questionsContainer.addEventListener('keydown', function(e) {
    if (e.key !== 'Enter' && e.key !== ' ') return;
    const header = e.target.closest('.question-card-header');
    if (!header) return;
    if (e.target.closest('button, input, label, select, textarea, a')) return;
    e.preventDefault();
    const card = header.closest('.question-card');
    if (card) toggleQuestionCard(card.id);
});

questionsContainer.addEventListener('change', function(e) {
    if (e.target.classList.contains('correct-radio')) {
        const optionsContainer = e.target.closest('.options-container');
        if (!optionsContainer) return;
        optionsContainer.querySelectorAll('.correct-hidden').forEach(input => input.value = '0');
        optionsContainer.querySelectorAll('.option-item').forEach(item => item.classList.remove(
            'is-correct'));
        const optionItem = e.target.closest('.option-item');
        const hiddenInput = optionItem.querySelector('.correct-hidden');
        if (hiddenInput) hiddenInput.value = '1';
        optionItem.classList.add('is-correct');
        return;
    }
    if (e.target.matches('input[name*="[points]"]')) {
        updateQuizSummary();
    }
});

questionsContainer.addEventListener('input', function(e) {
    if (e.target.matches('textarea[name*="[question_text]"]')) {
        const card = e.target.closest('.question-card');
        if (card) updateQuestionPreview(card.id, e.target.value);
        clearFieldError(e.target);
    }
    if (e.target.matches('.option-item input[type="text"]')) {
        clearFieldError(e.target);
    }
    if (e.target.matches('input[name*="[points]"]')) {
        updateQuizSummary();
    }
});

document.getElementById('lesson-select').addEventListener('change', function() {
    clearFieldError(this);
});

document.getElementById('quiz-title').addEventListener('input', function() {
    clearFieldError(this);
});

document.querySelectorAll('#status-pills input[name="status"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('#status-pills .status-pill-label').forEach(label => {
            label.classList.remove('is-active');
        });
        const label = this.closest('.status-pill-label');
        if (label) label.classList.add('is-active');
    });
});

refreshEmptyState();

updateQuizSummary();
