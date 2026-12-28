// Pepsol quiz intro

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
