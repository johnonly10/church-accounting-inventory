// Menu and forms of the public pages

import { closeMenu } from '../components/navbar.js';

// Makes the main font part of the build, so the page can load it early.
import.meta.glob('../../fonts/plus-jakarta-sans-latin.woff2');

// Search opens over the page. The link itself goes to the search page, for when this script cannot load.
document.querySelectorAll('[data-search-open]').forEach(function(link) {
    link.addEventListener('click', function(e) {
        if (e.ctrlKey || e.metaKey || e.shiftKey) return;

        e.preventDefault();
        closeMenu();
        import('../components/search.js')
            .then((search) => search.openSearch())
            .catch(() => { window.location.href = link.href; });
    });
});

document.querySelectorAll('a[href="#"]').forEach(function(link) {
    link.addEventListener('click', function(e) {
        e.preventDefault();
    });
});

// A form is sent once, even when its button is clicked twice.
document.querySelectorAll('form:not([data-search-form])').forEach(function(form) {
    form.addEventListener('submit', function(event) {
        // For example Cancel in "Cancel this registration?"
        if (event.defaultPrevented) return;

        if (form.dataset.sending) {
            event.preventDefault();
            return;
        }

        const button = event.submitter || form.querySelector('button[type="submit"]');
        form.dataset.sending = '1';
        if (!button) return;

        // After the form has read its values: a disabled button would not send its own.
        setTimeout(function() {
            button.dataset.label = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Loading...';
        });
    });
});

// Going back to a form makes it usable again.
window.addEventListener('pageshow', function(event) {
    if (!event.persisted) return;

    document.querySelectorAll('form[data-sending]').forEach(function(form) {
        delete form.dataset.sending;
        form.querySelectorAll('button[data-label]').forEach(function(button) {
            button.disabled = false;
            button.innerHTML = button.dataset.label;
        });
    });
});
