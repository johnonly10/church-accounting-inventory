// Menu and forms of the public pages

// Makes the main font part of the build, so the page can load it early.
import.meta.glob('../../fonts/plus-jakarta-sans-latin.woff2');

const mobileToggle = document.getElementById('mobileToggle');
const mobileMenu = document.getElementById('mobileMenu');
const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
const mobileMenuClose = document.getElementById('mobileMenuClose');

function openMobileMenu() {
    mobileMenu.classList.add('active');
    mobileMenuOverlay.classList.add('active');
    document.body.classList.add('menu-open');
    mobileToggle.setAttribute('aria-expanded', 'true');
}

function closeMobileMenu() {
    mobileMenu.classList.remove('active');
    mobileMenuOverlay.classList.remove('active');
    document.body.classList.remove('menu-open');
    mobileToggle.setAttribute('aria-expanded', 'false');
}

function toggleMobileMenu() {
    if (mobileMenu.classList.contains('active')) {
        closeMobileMenu();
    } else {
        openMobileMenu();
    }
}

if (mobileToggle) {
    mobileToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleMobileMenu();
    });
}

if (mobileMenuClose) {
    mobileMenuClose.addEventListener('click', closeMobileMenu);
}

if (mobileMenuOverlay) {
    mobileMenuOverlay.addEventListener('click', closeMobileMenu);
}

document.querySelectorAll('.mobile-nav-link, .mobile-action-btn, .mobile-quick-action').forEach(
    function(link) {
        link.addEventListener('click', function() {
            if (link.tagName === 'BUTTON' && link.closest('form')) {
                return;
            }
            setTimeout(closeMobileMenu, 200);
        });
    });

// Search opens over the page. The link itself goes to the search page, for when this script cannot load.
document.querySelectorAll('[data-search-open]').forEach(function(link) {
    link.addEventListener('click', function(e) {
        if (e.ctrlKey || e.metaKey || e.shiftKey) return;

        e.preventDefault();
        closeMobileMenu();
        import('../components/search.js')
            .then((search) => search.openSearch())
            .catch(() => { window.location.href = link.href; });
    });
});

let lastScroll = 0;
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    const currentScroll = window.pageYOffset;

    if (currentScroll > 50) {
        navbar.style.transform = 'translateY(-5px)';
        navbar.style.boxShadow =
            '0 1px 3px rgba(0, 0, 0, 0.08), 0 20px 60px -15px rgba(0, 0, 0, 0.15)';
    } else {
        navbar.style.transform = 'translateY(0)';
        navbar.style.boxShadow =
            '0 1px 3px rgba(0, 0, 0, 0.05), 0 10px 40px -10px rgba(0, 0, 0, 0.08)';
    }

    lastScroll = currentScroll;
});

document.querySelectorAll('a[href="#"]').forEach(function(link) {
    link.addEventListener('click', function(e) {
        e.preventDefault();
    });
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
        closeMobileMenu();
    }
});

window.addEventListener('resize', function() {
    if (window.innerWidth > 900 && mobileMenu.classList.contains('active')) {
        closeMobileMenu();
    }
});

if (mobileMenu) {
    mobileMenu.addEventListener('click', function(e) {
        e.stopPropagation();
    });
}

let touchStartX = 0;
let touchEndX = 0;

document.addEventListener('touchstart', function(e) {
    touchStartX = e.changedTouches[0].screenX;
}, false);

document.addEventListener('touchend', function(e) {
    touchEndX = e.changedTouches[0].screenX;
    const swipeThreshold = 100;
    const swipeDistance = touchEndX - touchStartX;

    if (mobileMenu.classList.contains('active') && swipeDistance > swipeThreshold &&
        touchStartX > window.innerWidth * 0.7) {
        closeMobileMenu();
    }
}, false);

document.querySelectorAll('.mobile-action-btn, .cta-button').forEach(function(button) {
    button.addEventListener('click', function() {
        if (this.classList.contains('primary') && !this.closest('form')) {
            this.style.opacity = '0.7';
            this.style.pointerEvents = 'none';

            setTimeout(function() {
                this.style.opacity = '1';
                this.style.pointerEvents = 'auto';
            }.bind(this), 1000);
        }
    });
});

document.querySelectorAll('form:not([data-search-form])').forEach(function(form) {
    form.addEventListener('submit', function() {
        const submitButton = this.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> Loading...';
        }
    });
});
