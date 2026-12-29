document.addEventListener('DOMContentLoaded', function() {
    animateStatCards();

    animateProgressBar();

    const startQuizBtn = document.querySelector('.start-quiz-btn');

    // Enter on a link or button only does its own job
    const isOnControl = (e) => e.target.closest('a, button, input, select, textarea') !== null;

    if (startQuizBtn) {
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !isOnControl(e) && !document.querySelector('.swal2-container')) startQuizBtn.click();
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
