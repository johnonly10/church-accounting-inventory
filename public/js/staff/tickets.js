// Ask before a ticket is resolved, closed or opened again
(function () {
    'use strict';

    var questions = {
        resolved: ['Mark as resolved?', 'The person who reported it gets an email to check the fix.'],
        closed: ['Close this ticket?', 'Nobody can reply until it is opened again.'],
        open: ['Open this ticket again?', 'It goes back to the open tickets.']
    };

    // First in line, so the button is not disabled by staff.js while asking
    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!form.dataset.askBefore || form.dataset.sure) return;

        var status = form.elements.status.value;
        if (form.dataset.askBefore.split(' ').indexOf(status) === -1) return;

        event.preventDefault();
        event.stopPropagation();

        window.SwalKit.fire({
            titleText: questions[status][0],
            text: questions[status][1],
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (!result.isConfirmed) return;
            form.dataset.sure = '1';
            form.requestSubmit();
        });
    }, true);
})();
