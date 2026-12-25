// Draws a seating plan, and runs the seat table of its form. The form and the plan page share the same drawing.
(function () {
    'use strict';

    var SECTIONS = { regular: ['main'], side: ['top', 'right', 'bottom'] };
    var FIELDS = ['row_count', 'left_seats', 'left_gap', 'middle_seats', 'right_gap', 'right_seats'];

    var phone = window.matchMedia('(max-width: 767.98px)');

    function el(className, text) {
        var node = document.createElement('div');
        node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    }

    // 0 is A, 25 is Z, 26 is AA.
    function letters(index) {
        var name = '';
        for (var n = index + 1; n > 0; n = Math.floor((n - 1) / 26)) {
            name = String.fromCharCode(65 + (n - 1) % 26) + name;
        }
        return name;
    }

    function seatsInRow(line) {
        return line.left_seats + line.middle_seats + line.right_seats;
    }

    function countSeats(lines) {
        return lines.reduce(function (sum, line) {
            return sum + line.row_count * seatsInRow(line);
        }, 0);
    }

    function gap(chairs) {
        var node = el('seating-gap');
        node.style.setProperty('--chairs', chairs);
        return node;
    }

    function chairButton(name, index, number) {
        var chair = document.createElement('button');
        chair.type = 'button';
        chair.className = 'seating-chair';
        chair.textContent = number;
        chair.dataset.seat = index + '-' + number;
        chair.setAttribute('aria-label', 'Row ' + name + ', seat ' + number + ', occupied');
        chair.setAttribute('aria-pressed', 'false');
        return chair;
    }

    // The rows below each other with big chairs, for phones.
    function drawList(target, plan) {
        var index = 0;

        SECTIONS[plan.setup].forEach(function (section) {
            var lines = plan.sections[section] || [];
            if (!lines.length) return;

            var heading = document.createElement('h3');
            heading.className = 'seating-list__section';
            heading.textContent = plan.labels[section];
            target.append(heading);

            var sides = section === 'right' ? ['Upper', 'Middle', 'Lower'] : ['Left', 'Middle', 'Right'];

            lines.forEach(function (line) {
                for (var i = 0; i < line.row_count; i++) {
                    var name = letters(index);
                    var row = el('seating-list__row');
                    var head = el('seating-list__head');
                    var groups = el('seating-list__groups');
                    var number = 0;
                    var counts = [line.left_seats, line.middle_seats, line.right_seats];

                    counts.forEach(function (count, side) {
                        if (!count) return;

                        var group = el('seating-list__group');
                        var chairs = el('seating-list__chairs');
                        if (count < seatsInRow(line)) group.append(el('seating-list__side', sides[side]));
                        for (var n = 0; n < count; n++) chairs.append(chairButton(name, index, ++number));
                        group.append(chairs);
                        groups.append(group);
                    });

                    row.dataset.row = index;
                    row.tabIndex = -1;
                    head.append(el('seating-list__name', 'Row ' + name), el('seating-list__count'));
                    row.append(head, groups);
                    target.append(row);
                    index++;
                }
            });
        });
    }

    // On phones the whole room fits the width of the screen.
    function fit(room) {
        room.style.zoom = '';
        if (phone.matches) room.style.zoom = Math.min(1, room.parentElement.parentElement.clientWidth / room.offsetWidth);
    }

    function fitAll() {
        document.querySelectorAll('.seating-room').forEach(fit);
    }

    window.addEventListener('resize', fitAll);

    // One row: label, left seats, the aisles with the middle seats, right seats.
    function drawRow(line, name, index, live) {
        var number = 0;
        var row = el('seating-row');
        var left = el('seating-block seating-block--left');
        var core = el('seating-block');
        var right = el('seating-block seating-block--right');

        function chairs(block, count) {
            for (var i = 0; i < count; i++) {
                number++;
                block.append(live ? chairButton(name, index, number) : el('seating-chair', number));
                block.lastChild.title = 'Row ' + name + ', seat ' + number;
            }
        }

        var groups = [line.left_seats, line.middle_seats, line.right_seats].filter(Boolean).length;

        // One group of chairs without a gap belongs in the center.
        if (groups === 1 && !line.left_gap && !line.right_gap) {
            chairs(core, seatsInRow(line));
        } else {
            chairs(left, line.left_seats);
            core.append(gap(line.left_gap));
            chairs(core, line.middle_seats);
            core.append(gap(line.right_gap));
            chairs(right, line.right_seats);
        }

        row.append(el('seating-label', name), left, core, right, el('seating-label'));
        return row;
    }

    // On a live drawing every chair is a button that marks it as occupied.
    function draw(target, setup, sections, live) {
        var room = el('seating-room seating-room--' + setup);
        var stage = el('seating-stage');
        var rowNumber = 0;
        var total = 0;

        stage.append(el('seating-team', 'Worship team'), el('seating-podium', 'Podium'));
        room.append(stage);

        SECTIONS[setup].forEach(function (section) {
            var lines = sections[section] || [];
            var area = el('seating-area seating-area--' + section);

            lines.forEach(function (line) {
                for (var i = 0; i < line.row_count; i++) {
                    area.append(drawRow(line, letters(rowNumber), rowNumber, live));
                    rowNumber++;
                }
            });

            total += countSeats(lines);
            room.append(area);
        });

        room.setAttribute('role', live ? 'group' : 'img');
        room.setAttribute('aria-label', 'Room with ' + total + ' seats in ' + rowNumber + ' rows');
        target.replaceChildren(room);
        fit(room);
    }

    document.querySelectorAll('[data-seating-plan]').forEach(function (target) {
        var plan = JSON.parse(target.dataset.seatingPlan);
        var live = target.closest('[data-seating-live]');
        draw(target, plan.setup, plan.sections, Boolean(live));
        if (live) {
            drawList(live.querySelector('[data-seating-list]'), plan);
            follow(live);
        }
    });

    // Marks chairs, and shows what other ushers mark.
    function follow(box) {
        var url = box.dataset.seatingLive;
        var version = Number(box.dataset.version);
        // Every chair is on the drawing and in the list.
        var map = box.querySelector('.seating-room');
        var chairs = Array.from(map.querySelectorAll('[data-seat]'));
        var twins = {};
        box.querySelectorAll('[data-seating-list] [data-seat]').forEach(function (chair) {
            twins[chair.dataset.seat] = chair;
        });
        var problem = box.querySelector('[data-problem]');
        var waiting = 0;
        var taps = 0;

        function set(chair, occupied) {
            [chair, twins[chair.dataset.seat]].forEach(function (button) {
                button.classList.toggle('is-occupied', occupied);
                button.setAttribute('aria-pressed', String(occupied));
            });
        }

        function count() {
            var occupied = chairs.filter(function (chair) {
                return chair.classList.contains('is-occupied');
            }).length;
            box.querySelector('[data-count]').textContent = occupied.toLocaleString() + ' occupied, '
                + (chairs.length - occupied).toLocaleString() + ' free';

            box.querySelectorAll('[data-row]').forEach(function (row) {
                row.querySelector('.seating-list__count').textContent = row.querySelectorAll('.is-occupied').length
                    + ' of ' + row.querySelectorAll('[data-seat]').length + ' occupied';
            });
        }

        function say(message) {
            problem.textContent = message;
            problem.hidden = !message;
        }

        function show(state) {
            if (state.version !== version) {
                window.location.reload();
                return;
            }

            var occupied = new Set(state.occupied);
            chairs.forEach(function (chair) {
                set(chair, occupied.has(chair.dataset.seat));
            });
            count();
        }

        function ask(options) {
            return fetch(url, Object.assign({ credentials: 'same-origin' }, options, {
                headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': box.dataset.token }
            })).then(function (response) {
                if (response.status === 409) window.location.reload();
                if (!response.ok) throw response.status;
                return response.json();
            });
        }

        function explain(status) {
            say([401, 403, 419].includes(status)
                ? 'You cannot mark seats any more. Reload the page, and sign in again if needed.'
                : 'No connection. The last change may not be saved. Please check it when you are online again.');
        }

        function refresh() {
            if (waiting || document.hidden) return;

            var before = taps;
            ask().then(function (state) {
                // A chair was tapped while this was loading, so this answer is already old.
                if (before !== taps) return;
                show(state);
                say('');
            }).catch(explain);
        }

        box.addEventListener('click', function (event) {
            var tapped = event.target.closest('[data-seat]');
            if (!tapped) return;

            // On a phone the chairs of the map are too small to mark, so they lead to their row.
            if (phone.matches && map.contains(tapped)) {
                var row = twins[tapped.dataset.seat].closest('[data-row]');
                row.scrollIntoView({ block: 'center' });
                row.focus({ preventScroll: true });
                return;
            }

            var chair = map.contains(tapped) ? tapped : map.querySelector('[data-seat="' + tapped.dataset.seat + '"]');

            var occupied = !chair.classList.contains('is-occupied');
            var place = chair.dataset.seat.split('-');
            taps++;
            waiting++;
            set(chair, occupied);
            count();

            ask({
                method: 'PUT',
                body: JSON.stringify({ row: Number(place[0]), seat: Number(place[1]), occupied: occupied, version: version })
            }).then(function (state) {
                waiting--;
                if (!waiting) show(state);
                say('');
            }).catch(function (status) {
                waiting--;
                set(chair, !occupied);
                count();
                explain(status);
            });
        });

        // With a keyboard or screen reader, a phone only needs the list.
        function adapt() {
            map.setAttribute('aria-hidden', String(phone.matches));
            chairs.forEach(function (chair) {
                chair.tabIndex = phone.matches ? -1 : 0;
            });
        }

        phone.addEventListener('change', adapt);
        adapt();
        count();
        refresh();
        setInterval(refresh, 5000);
        document.addEventListener('visibilitychange', refresh);
    }

    // A wide or long plan is made smaller to fit on one landscape page.
    window.addEventListener('beforeprint', function () {
        document.querySelectorAll('.seating-print .seating-room').forEach(function (room) {
            room.style.zoom = '';
            room.style.zoom = Math.min(1, 980 / room.offsetWidth, 430 / room.offsetHeight);
        });
    });

    window.addEventListener('afterprint', fitAll);

    document.querySelectorAll('[data-seating-print]').forEach(function (button) {
        button.addEventListener('click', function () {
            window.print();
        });
    });

    var editor = document.querySelector('[data-seating-form]');
    if (!editor) return;

    var form = editor.closest('form');
    var groups = Array.from(editor.querySelectorAll('[data-section]'));
    var max = Number(editor.dataset.max);
    var nextLine = 0;

    function addLine(group, values) {
        var row = group.querySelector('template').content.firstElementChild.cloneNode(true);
        var line = nextLine++;

        row.querySelectorAll('[data-field]').forEach(function (input) {
            var value = values[input.dataset.field];
            input.name = 'sections[' + group.dataset.section + '][' + line + '][' + input.dataset.field + ']';
            input.value = value === null || value === undefined || Number(value) === 0 ? '' : value;
        });

        group.querySelector('tbody').append(row);
        return row;
    }

    // What is typed, kept inside the limits of each field.
    function readLine(row) {
        var line = {};
        FIELDS.forEach(function (field) {
            var input = row.querySelector('[data-field="' + field + '"]');
            var number = Math.floor(Number(input.value)) || 0;
            line[field] = Math.max(0, Math.min(number, Number(input.max)));
        });
        return line;
    }

    function update() {
        var setup = form.elements.setup.value;
        var sections = {};
        var rowNumber = 0;
        var total = 0;

        groups.forEach(function (group) {
            var active = group.dataset.setup === setup;
            group.hidden = !active;
            group.disabled = !active;
            if (!active) return;

            sections[group.dataset.section] = Array.from(group.querySelectorAll('tbody tr')).map(function (row) {
                var line = readLine(row);
                var first = letters(rowNumber);
                rowNumber += line.row_count;

                row.querySelector('[data-letters]').textContent = !line.row_count ? ''
                    : line.row_count === 1 ? first : first + ' to ' + letters(rowNumber - 1);
                row.querySelector('[data-seats]').textContent = countSeats([line]).toLocaleString();
                return line;
            });
            total += countSeats(sections[group.dataset.section]);
        });

        editor.querySelector('[data-total]').textContent = total.toLocaleString() + (total === 1 ? ' seat' : ' seats');
        editor.querySelector('[data-too-many]').hidden = total <= max;

        var drawing = editor.querySelector('[data-drawing]');
        drawing.hidden = total > max;
        if (total <= max) draw(drawing, setup, sections);
    }

    // An event fills in the start and end, but never changes what is already typed.
    var eventField = form.elements.event_id;
    var eventTimes = JSON.parse(eventField.dataset.eventTimes);

    eventField.addEventListener('change', function () {
        var times = eventTimes[eventField.value];
        if (!times || form.elements.starts_at.value || form.elements.ends_at.value) return;

        form.elements.starts_at.value = times[0];
        form.elements.ends_at.value = times[1];
    });

    var people = form.querySelector('[data-facilitators]');
    var nextPerson = Math.max.apply(null, [0].concat(Array.from(people.querySelectorAll('tbody select')).map(function (select) {
        return Number(select.name.match(/\d+/)[0]) + 1;
    })));

    people.addEventListener('click', function (event) {
        if (event.target.closest('[data-remove-person]')) {
            event.target.closest('tr').remove();
            people.querySelector('[data-add-person]').focus();
        } else if (event.target.closest('[data-add-person]')) {
            var row = people.querySelector('template').content.firstElementChild.cloneNode(true);

            row.querySelectorAll('[name]').forEach(function (field) {
                field.name = field.name.replace('__i__', nextPerson);
            });
            nextPerson++;
            people.querySelector('tbody').append(row);
            row.querySelector('select').focus();
        }
    });

    var saved = JSON.parse(editor.dataset.lines);
    groups.forEach(function (group) {
        (saved[group.dataset.section] || []).forEach(function (values) {
            addLine(group, values);
        });
    });

    editor.addEventListener('click', function (event) {
        var button = event.target.closest('button');
        if (!button) return;

        var group = button.closest('[data-section]');

        if (button.matches('[data-remove-line]')) {
            button.closest('tr').remove();
            group.querySelector('[data-add-line]').focus();
        } else if (button.matches('[data-add-line]')) {
            // A new line starts as one more row like the last one.
            var last = group.querySelector('tbody tr:last-child');
            var values = last ? readLine(last) : { left_seats: 4, left_gap: 2, right_seats: 4 };
            values.row_count = 1;
            addLine(group, values).querySelector('input').focus();
        } else {
            return;
        }

        update();
    });

    editor.addEventListener('input', update);
    form.querySelectorAll('[name="setup"]').forEach(function (radio) {
        radio.addEventListener('change', update);
    });

    update();
})();
