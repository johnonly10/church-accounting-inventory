(function () {
    'use strict';

    const rows = document.getElementById('revenue-rows');
    const template = document.getElementById('revenue-row').innerHTML;
    const count = document.getElementById('row-count');
    const total = document.getElementById('row-total');
    const peso = new Intl.NumberFormat('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    let nextIndex = Number(rows.dataset.next);

    function refresh() {
        let centavos = 0;

        Array.from(rows.children).forEach(function (row, position) {
            row.querySelector('[data-number]').textContent = position + 1;
            row.querySelector('[data-remove]').disabled = rows.children.length === 1;
            centavos += Math.round((parseFloat(row.querySelector('[data-amount]').value) || 0) * 100);
        });

        count.textContent = rows.children.length + (rows.children.length === 1 ? ' entry, total ' : ' entries, total ');
        total.textContent = '₱' + peso.format(centavos / 100);
    }

    function addRow() {
        rows.insertAdjacentHTML('beforeend', template.replaceAll('__INDEX__', nextIndex++));
        rows.lastElementChild.querySelector('[data-name]').focus();
        refresh();
    }

    document.getElementById('add-row').addEventListener('click', addRow);
    rows.addEventListener('input', refresh);

    rows.addEventListener('click', function (event) {
        const button = event.target.closest('[data-remove]');
        if (!button) return;

        button.closest('[data-row]').remove();
        refresh();
    });

    // Enter moves through the rows and never saves the form by accident.
    rows.addEventListener('keydown', function (event) {
        if (event.key !== 'Enter' || !event.target.matches('input')) return;

        event.preventDefault();
        const row = event.target.closest('[data-row]');

        if (event.target.matches('[data-name]')) {
            row.querySelector('[data-amount]').focus();
        } else if (row.nextElementSibling) {
            row.nextElementSibling.querySelector('[data-name]').focus();
        } else if (event.target.value !== '') {
            addRow();
        }
    });

    // Ctrl+Shift+Plus adds a row, Ctrl+Shift+Minus removes the last one.
    document.addEventListener('keydown', function (event) {
        if (!event.ctrlKey || !event.shiftKey) return;

        if (event.key === '+' || event.key === '=') {
            event.preventDefault();
            addRow();
        } else if (event.key === '-' || event.key === '_') {
            event.preventDefault();
            if (rows.children.length === 1) return;
            rows.lastElementChild.remove();
            refresh();
        }
    });

    // The mouse wheel must not change an amount.
    rows.addEventListener('wheel', function (event) {
        if (event.target.matches('[data-amount]') && event.target === document.activeElement) event.target.blur();
    }, { passive: true });

    refresh();
})();
