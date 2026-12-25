// The song list of a music event: add, remove and move songs. The order on the page is the order that is saved.
(function () {
    'use strict';

    var list = document.querySelector('[data-lineup]');
    if (!list) return;

    var template = document.querySelector('[data-lineup-template]');
    var empty = document.querySelector('[data-lineup-empty]');
    var known = JSON.parse(document.querySelector('[data-lineup-songs]').textContent);

    // Give every song a new number, so names stay unique and in order.
    function renumber() {
        Array.prototype.forEach.call(list.children, function (row, index) {
            row.querySelectorAll('[data-name]').forEach(function (input) {
                var name = input.getAttribute('data-name');
                input.name = 'songs[' + index + '][' + name + ']';
                input.id = 'song-' + index + '-' + name;
                var label = row.querySelector('[data-label-for="' + name + '"]');
                if (label) label.htmlFor = input.id;
            });
            row.querySelector('[data-song-up]').disabled = index === 0;
        });
        empty.hidden = list.children.length > 0;
    }

    document.querySelector('[data-song-add]').addEventListener('click', function () {
        list.appendChild(template.content.cloneNode(true));
        renumber();
        list.lastElementChild.querySelector('[data-name="title"]').focus();
    });

    list.addEventListener('click', function (event) {
        var button = event.target.closest('button');
        if (!button) return;
        var row = button.closest('.lineup-song');

        if (button.hasAttribute('data-song-remove')) row.remove();
        if (button.hasAttribute('data-song-up') && row.previousElementSibling) list.insertBefore(row, row.previousElementSibling);
        renumber();
    });

    // A song that was used before brings its artist and link.
    list.addEventListener('change', function (event) {
        if (event.target.getAttribute('data-name') !== 'title') return;
        var song = known.find(function (item) {
            return item.title.toLowerCase() === event.target.value.trim().toLowerCase();
        });
        if (!song) return;
        ['artist', 'link'].forEach(function (name) {
            var input = event.target.closest('.lineup-song').querySelector('[data-name="' + name + '"]');
            if (!input.value) input.value = song[name] || '';
        });
    });

    renumber();
})();

// The form of a music event: practices, and who is free at the chosen time.
(function () {
    'use strict';

    var form = document.querySelector('form[data-availability]');
    if (!form) return;

    var list = form.querySelector('[data-practices]');
    var template = form.querySelector('[data-practice-template]');
    var next = list.children.length ? 1000 : 0;

    form.querySelector('[data-practice-add]').addEventListener('click', function () {
        list.insertAdjacentHTML('beforeend', template.innerHTML.replace(/__i__/g, next++));
        var row = list.lastElementChild;
        var before = row.previousElementSibling;

        // Practices are mostly at the same hour and place, so only the date is left to choose.
        if (before) {
            ['from', 'to', 'location'].forEach(function (name) {
                row.querySelector('.practice-' + name + ' input').value = before.querySelector('.practice-' + name + ' input').value;
            });
        }
        row.querySelector('input').focus();
    });

    list.addEventListener('click', function (event) {
        var button = event.target.closest('[data-practice-remove]');
        if (button) button.closest('.practice-row').remove();
    });

    var start = form.querySelector('[name="starts_at"]');
    var end = form.querySelector('[name="ends_at"]');
    var note = form.querySelector('[data-availability-note]');
    var selects = Array.prototype.slice.call(form.querySelectorAll('[data-team]'));
    var latest = 0;
    var busy = {};

    // One person plays one instrument and is one of the singers, so a name that is chosen cannot be chosen again there.
    function chosenAs(select, person) {
        var other = selects.find(function (item) {
            return item !== select && item.dataset.team === select.dataset.team && item.value === person;
        });
        return other ? form.querySelector('label[for="' + other.id + '"]').textContent.trim().toLowerCase() : '';
    }

    // Returns the names that had to be taken out of the team.
    function refresh() {
        var removed = [];

        selects.forEach(function (select) {
            Array.prototype.forEach.call(select.options, function (option) {
                if (!option.value) return;
                option.dataset.name = option.dataset.name || option.textContent.trim();
                var reason = busy[option.value];
                if (reason && option.selected) {
                    select.value = '';
                    removed.push(option.dataset.name);
                }
            });
        });

        selects.forEach(function (select) {
            Array.prototype.forEach.call(select.options, function (option) {
                if (!option.value) return;
                var reason = busy[option.value];
                var role = reason || option.selected ? '' : chosenAs(select, option.value);
                option.disabled = !!(reason || role);
                option.textContent = option.dataset.name + (reason ? ', not available: ' + reason : role ? ', already ' + role : '');
            });
        });
        return removed;
    }

    function apply(answer) {
        busy = answer;
        var removed = refresh();
        note.textContent = removed.length
            ? 'Taken out of the team, not available at this time: ' + removed.join(', ') + '.'
            : 'People who are not available at this time cannot be chosen.';
    }

    function check() {
        if (!start.value || !end.value || end.value <= start.value) return;
        var request = ++latest;

        fetch(form.dataset.availability + '?' + new URLSearchParams({ starts_at: start.value, ends_at: end.value, event: form.dataset.event || '' }), {
            headers: { Accept: 'application/json' }
        }).then(function (response) {
            if (!response.ok) throw new Error(response.status);
            return response.json();
        }).then(function (data) {
            // A slower answer for an earlier time does not count.
            if (request === latest) apply(data.busy);
        }).catch(function () {
            if (request === latest) note.textContent = 'Could not check who is available. It is checked again when you post.';
        });
    }

    selects.forEach(function (select) {
        select.addEventListener('change', refresh);
    });
    refresh();
    start.addEventListener('change', check);
    end.addEventListener('change', check);
    check();
})();

// A list of people with a "Select all" box. People who are not available stay out.
(function () {
    'use strict';

    document.querySelectorAll('[data-check-group]').forEach(function (group) {
        var all = group.querySelector('[data-check-all]');
        if (!all) return;
        var boxes = Array.prototype.slice.call(group.querySelectorAll('[name="people[]"]:not(:disabled)'));

        function show() {
            var count = boxes.filter(function (box) { return box.checked; }).length;
            all.checked = count > 0 && count === boxes.length;
            all.indeterminate = count > 0 && count < boxes.length;
        }

        group.addEventListener('change', function (event) {
            if (event.target === all) {
                boxes.forEach(function (box) { box.checked = all.checked; });
            }
            show();
        });
        all.disabled = boxes.length === 0;
        show();
    });
})();

// The attendance sheet of an event: find a child, fill in the others, and count before saving.
(function () {
    'use strict';

    var sheet = document.querySelector('[data-attendance]');
    var form = sheet && sheet.querySelector('[data-attendance-form]');
    if (!form) return;

    var rows = Array.prototype.slice.call(sheet.querySelectorAll('[data-find]'));
    var search = sheet.querySelector('[data-attendance-search]');
    var none = sheet.querySelector('[data-attendance-none]');
    var rest = sheet.querySelector('[data-attendance-rest]');
    var count = sheet.querySelector('[data-attendance-count]');
    var save = sheet.querySelector('[type="submit"][form="mark"]');

    function chosen(status) {
        return sheet.querySelectorAll('[form="mark"][value="' + status + '"]:checked').length;
    }

    function show() {
        if (!count) return;
        count.textContent = chosen('present') + ' in the event, ' + chosen('absent') + ' not in the event';
        save.disabled = chosen('present') + chosen('absent') === 0;
    }

    search.addEventListener('input', function () {
        var words = search.value.trim().toLowerCase();
        rows.forEach(function (row) { row.hidden = row.dataset.find.indexOf(words) === -1; });
        none.hidden = rows.some(function (row) { return !row.hidden; });
    });

    // Children without permission stay open, because they may be there but cannot be checked in yet.
    if (rest) rest.addEventListener('click', function () {
        rows.forEach(function (row) {
            var here = row.querySelector('[form="mark"][value="present"]');
            var away = row.querySelector('[form="mark"][value="absent"]');
            if (here && !here.disabled && !here.checked) away.checked = true;
        });
        show();
    });

    sheet.addEventListener('change', show);
    form.addEventListener('reset', function () { setTimeout(show); });
    form.addEventListener('submit', function (event) {
        if (!confirm('Save and email the parents? ' + count.textContent + '.')) event.preventDefault();
    });
    show();
})();
