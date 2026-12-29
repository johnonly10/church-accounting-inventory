// The parts of a page that need a pop-up. The pop-ups themselves load only when they are needed
const kit = () => import('./kit.js');

// <form data-confirm="Question?" data-confirm-text="..." data-confirm-button="Yes" data-confirm-danger>
document.addEventListener('submit', async (event) => {
    const form = event.target;
    const { confirm: title, confirmText: text, confirmButton: button, confirmDanger: danger } = form.dataset;

    if (!title) return;

    if (form.dataset.sure) {
        delete form.dataset.sure;
        return;
    }

    // First in line, so nothing else handles the form while we ask
    event.preventDefault();
    event.stopPropagation();
    const submitter = event.submitter;
    let sure;

    // The phone menu is above everything, so it has to close first
    form.closest('dialog[open]')?.close();

    try {
        sure = await (await kit()).showConfirmation({ title, text, button, danger: danger !== undefined });
    } catch {
        // The pop-up could not load. Only harmless actions go on without asking
        sure = danger === undefined;
    }

    if (sure) {
        form.dataset.sure = '1';
        form.requestSubmit(submitter);
    }
}, true);

// Messages from the server, see includes/shared/flash.blade.php
const flash = document.getElementById('flash');

if (flash) {
    const { success, error, notice, entity } = JSON.parse(flash.textContent);

    kit().then(({ showSuccess, showError, showToast }) => {
        if (error) showError(error);
        if (notice) showToast(notice, 'warning', { timer: 15000 });
        if (success) showSuccess(success);
    }).catch(() => {});
}
