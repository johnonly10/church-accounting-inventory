// Pepsol quiz take

let currentQuestion = 0;
const totalQuestions = window.pageData.totalQuestions;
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
const answersKey = window.pageData.answersKey;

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
