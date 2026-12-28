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

    // The menu of phones and tablets. custom.js opens it with the button and closes it with a tap next to it.
    var menu = document.getElementById('office-menu');
    var menuButton = document.querySelector('.staff-menu-open');

    if (menu && menuButton) {
        new MutationObserver(function () {
            var open = menu.classList.contains('active_sidebar');
            if (open === document.body.classList.contains('has-open-menu')) return;

            document.body.classList.toggle('has-open-menu', open);
            menuButton.setAttribute('aria-expanded', String(open));
            (open ? menu.querySelector('.staff-menu-close') : menuButton).focus({ preventScroll: true });
        }).observe(menu, { attributes: true, attributeFilter: ['class'] });

        menu.querySelector('.staff-menu-close').addEventListener('click', function () {
            menu.classList.remove('active_sidebar');
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') menu.classList.remove('active_sidebar');
        });
    }

    // Lists are shown as cards on phones (mobile.css). Each cell gets the heading of its column.
    // Tables with fields in them, and those that already have cards of their own, stay as they are.
    var ownLayout = '.staff-entry-table, .staff-count-table, .seating-cards .table, .ministry-table--cards .table, details .table';

    function makeCards() {
        document.querySelectorAll('.main_content_iner .table:not(.staff-cards)').forEach(function (table) {
            if (table.matches(ownLayout) || !table.tHead) return;

            var headings = Array.from(table.tHead.rows[0].cells, function (cell) {
                return cell.textContent.trim();
            });

            table.classList.add('staff-cards');
            table.querySelectorAll('tbody > tr, tfoot > tr').forEach(function (row) {
                var column = 0;
                var title = row.querySelector(':scope > .name') || row.cells[0];

                Array.from(row.cells).forEach(function (cell) {
                    var heading = headings[column];
                    column += cell.colSpan;

                    if (cell.matches('.staff-actions, .staff-empty')) return;
                    if (cell === title) {
                        cell.classList.add('staff-cards__title');
                    } else if (!cell.textContent.trim() && !cell.querySelector('img, input, select, button, a')) {
                        cell.classList.add('is-blank');
                    } else if (heading && !cell.dataset.title) {
                        cell.dataset.title = heading;
                    } else if (!heading) {
                        cell.classList.add('staff-cards__wide');
                    }
                });
            });
        });
    }

    makeCards();
    // Searching and the page numbers bring new lists (filters.js).
    var content = document.querySelector('.main_content_iner');
    if (content) new MutationObserver(makeCards).observe(content, { childList: true, subtree: true });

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
