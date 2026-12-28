(function () {
    'use strict';

    // Hide or show the left menu, and remember the choice on this computer.
    var key = 'staff-menu-hidden';
    var toggle = document.querySelector('.staff-menu-toggle');

    function apply(hidden) {
        document.body.classList.toggle('staff-menu-hidden', hidden);
        if (toggle) toggle.setAttribute('aria-expanded', String(!hidden));
    }

    try {
        apply(localStorage.getItem(key) === '1');
    } catch (error) {
        apply(false);
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            var hidden = !document.body.classList.contains('staff-menu-hidden');
            apply(hidden);
            try {
                localStorage.setItem(key, hidden ? '1' : '0');
            } catch (error) {
                // Storage is blocked. The menu still works for this page.
            }
            window.dispatchEvent(new Event('resize'));
        });
    }

    // A form saves once, even when its button is clicked twice.
    document.addEventListener('submit', function (event) {
        var form = event.target;

        if (event.defaultPrevented || form.method !== 'post' || !form.closest('.main_content_iner')) return;

        if (form.dataset.sending) {
            event.preventDefault();
            return;
        }

        form.dataset.sending = '1';
        form.querySelectorAll('button[type="submit"]').forEach(function (button) {
            button.dataset.label = button.innerHTML;
            button.disabled = true;
            button.textContent = 'Saving...';
        });
    });

    // Going back to a form makes it usable again.
    window.addEventListener('pageshow', function (event) {
        if (!event.persisted) return;

        document.querySelectorAll('form[data-sending]').forEach(function (form) {
            delete form.dataset.sending;
            form.querySelectorAll('button[type="submit"]').forEach(function (button) {
                button.disabled = false;
                if (button.dataset.label) button.innerHTML = button.dataset.label;
            });
        });
    });
})();
