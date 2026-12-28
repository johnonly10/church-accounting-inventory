// Pepsol quiz result

// The answers kept while taking the quiz are no longer needed.
try {
    localStorage.removeItem(window.pageData.answersKey);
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
        window.pageData.shareText;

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
