(function () {
    'use strict';

    function iso(date) {
        var month = String(date.getMonth() + 1).padStart(2, '0');
        var day = String(date.getDate()).padStart(2, '0');
        return date.getFullYear() + '-' + month + '-' + day;
    }

    // First and last day of each quick period. Weeks start on Monday, like the dashboard
    function periods() {
        var now = new Date();
        var year = now.getFullYear();
        var month = now.getMonth();
        var monday = now.getDate() - ((now.getDay() + 6) % 7);

        return {
            'all': ['', ''],
            'today': [iso(now), iso(now)],
            'last-7': [iso(new Date(year, month, now.getDate() - 6)), iso(now)],
            'last-30': [iso(new Date(year, month, now.getDate() - 29)), iso(now)],
            'this-week': [iso(new Date(year, month, monday)), iso(new Date(year, month, monday + 6))],
            'this-month': [iso(new Date(year, month, 1)), iso(new Date(year, month + 1, 0))],
            'last-month': [iso(new Date(year, month - 1, 1)), iso(new Date(year, month, 0))],
            'this-year': [iso(new Date(year, 0, 1)), iso(new Date(year, 11, 31))]
        };
    }

    document.querySelectorAll('[data-staff-filters]').forEach(function (form) {
        var resultsId = form.dataset.results;
        var from = form.querySelector('[data-date="from"]');
        var to = form.querySelector('[data-date="to"]');
        var period = form.querySelector('[data-period]');
        var clear = form.querySelector('[data-clear]');
        var dateError = form.querySelector('[data-date-error]');
        var toggle = form.querySelector('[data-toggle-filters]');
        var others = form.querySelectorAll('.staff-filters__item:not(.staff-filters__item--search)');
        var keepEmptyDates = 'keepEmptyDates' in form.dataset;
        var request = null;
        var timer = null;

        function results() {
            return document.getElementById(resultsId);
        }

        function query() {
            var params = new URLSearchParams();

            new FormData(form).forEach(function (value, name) {
                var isDate = (from && name === from.name) || (to && name === to.name);
                value = value.trim();
                if (value !== '' || (keepEmptyDates && isDate)) params.append(name, value);
            });

            return params;
        }

        // Show how many filters are on
        function showCount() {
            // The two dates count as one filter
            var dates = [from, to].filter(Boolean);
            var used = dates.some(function (date) { return date.value !== ''; }) ? 1 : 0;

            others.forEach(function (item) {
                var field = item.querySelector('[name]');
                if (field && dates.indexOf(field) === -1 && field.value !== '') used++;
            });
            toggle.querySelector('[data-filter-count]').textContent = 'Filters' + (used ? ' (' + used + ' on)' : '');
        }

        function showState() {
            showCount();

            if (period && from && to) {
                var ranges = periods();
                period.value = Object.keys(ranges).find(function (name) {
                    return period.querySelector('option[value="' + name + '"]') && ranges[name][0] === from.value && ranges[name][1] === to.value;
                }) || 'custom';
            }

            clear.hidden = !Array.from(form.elements).some(function (field) {
                return field.name && field.value !== '';
            });
        }

        function datesAreValid() {
            var wrong = Boolean(from && to && from.value && to.value && from.value > to.value);
            dateError.hidden = !wrong;
            return !wrong;
        }

        function load(url) {
            if (request) request.abort();

            var current = request = new AbortController();
            var box = results();

            if (!box) {
                window.location.assign(url);
                return;
            }

            box.classList.add('staff-loading');
            box.setAttribute('aria-busy', 'true');

            fetch(url, { signal: current.signal, credentials: 'same-origin' })
                .then(function (response) {
                    if (!response.ok) throw new Error(String(response.status));
                    return response.text();
                })
                .then(function (html) {
                    var fresh = new DOMParser().parseFromString(html, 'text/html').getElementById(resultsId);

                    // No results in the answer, for example the login page after signing out
                    if (!fresh) throw new Error('No results in the answer');

                    // The page keeps its own scripts. Only the results are replaced
                    fresh.querySelectorAll('script').forEach(function (script) {
                        script.remove();
                    });
                    box.replaceWith(document.importNode(fresh, true));
                    history.replaceState(null, '', url);
                })
                .catch(function (error) {
                    if (error.name !== 'AbortError') window.location.assign(url);
                });
        }

        function update() {
            clearTimeout(timer);
            showState();
            if (!datesAreValid()) return;

            var params = query().toString();
            load(window.location.pathname + (params ? '?' + params : ''));
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            update();
        });

        form.addEventListener('input', function (event) {
            if (event.target.type !== 'search') return;
            clearTimeout(timer);
            timer = setTimeout(update, 350);
        });

        form.addEventListener('change', function (event) {
            if (event.target === period) {
                var range = periods()[period.value];
                from.value = range[0];
                to.value = range[1];
            }
            if (event.target.type !== 'search') update();
        });

        form.classList.toggle('is-folding', others.length > 0);
        toggle.addEventListener('click', function () {
            toggle.setAttribute('aria-expanded', String(form.classList.toggle('is-open')));
        });

        clear.addEventListener('click', function () {
            Array.from(form.elements).forEach(function (field) {
                if (field.name) field.value = '';
            });
            update();
        });

        // Page numbers load in place too
        document.addEventListener('click', function (event) {
            var link = event.target.closest('#' + CSS.escape(resultsId) + ' .pagination a[href]');
            if (!link || event.ctrlKey || event.metaKey || event.shiftKey) return;

            event.preventDefault();
            load(link.href);
            form.scrollIntoView({ block: 'nearest' });
        });

        showState();
    });
})();
