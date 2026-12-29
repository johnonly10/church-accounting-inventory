// Every pop-up of the website: dialogs, questions and small messages in the corner
import Swal from 'sweetalert2';
import '../../css/components/alerts.css';

const ICONS = { success: 'success', error: 'error', warning: 'warning', info: 'info' };
const classes = (popup, danger) => ({
    popup: `ew-alert ${popup ?? ''}`,
    confirmButton: `ew-alert__button ${danger ? 'is-danger' : 'is-primary'}`,
    cancelButton: 'ew-alert__button',
});

// Only one pop-up fits on the screen, so small messages wait for each other and for open dialogs
const waiting = [];
let toastOpen = false;
let dialogOpen = false;

function nextToast() {
    if (toastOpen || dialogOpen || !waiting.length) return;

    toastOpen = true;
    const { options, done } = waiting.shift();
    Swal.fire(options).then((result) => {
        toastOpen = false;
        done(result);
        nextToast();
    });
}

function toast(options) {
    return new Promise((done) => {
        waiting.push({
            done,
            options: {
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                showCloseButton: true,
                timer: 5000,
                timerProgressBar: true,
                buttonsStyling: false,
                ...options,
                customClass: classes('ew-toast'),
                didOpen: (popup) => {
                    popup.addEventListener('mouseenter', Swal.stopTimer);
                    popup.addEventListener('mouseleave', Swal.resumeTimer);
                },
            },
        });
        nextToast();
    });
}

export function fire({ danger = false, customClass = {}, ...options }) {
    dialogOpen = true;

    return Swal.fire({
        buttonsStyling: false,
        reverseButtons: true,
        confirmButtonText: 'OK',
        cancelButtonText: 'Cancel',
        ...options,
        customClass: { ...classes('', danger), ...customClass },
        didClose: () => {
            dialogOpen = false;
            nextToast();
        },
    });
}

const dialog = (icon, title) => (message, options = {}) => {
    const { title: ownTitle, ...rest } = options;

    // titleText and text never run HTML
    return fire({ icon, titleText: ownTitle || title, text: String(message || ''), ...rest });
};

export const showError = dialog('error', 'This could not be done');
export const showWarning = dialog('warning', 'Please check this');
export const showInfo = dialog('info', 'Good to know');

export function showToast(message, level = 'success', options = {}) {
    return toast({ icon: ICONS[level] ?? 'info', titleText: String(message), ...options });
}

export const showSuccess = (message, options) => showToast(message || 'Saved', 'success', options);

// Resolves to true or false
export async function showConfirmation({ title, text = '', button = 'Yes', cancel = 'Cancel', danger = false, ...options }) {
    const result = await fire({
        icon: danger ? 'warning' : 'question',
        titleText: title,
        text,
        danger,
        showCancelButton: true,
        focusCancel: danger,
        confirmButtonText: button,
        cancelButtonText: cancel,
        ...options,
    });

    return result.isConfirmed;
}

export function showLoading(title = 'Please wait') {
    return fire({
        titleText: title,
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => Swal.showLoading(),
    });
}

// Something new in the bell
export async function showNotification({ title, message = '', level = 'info', url = null }) {
    const result = await toast({
        icon: ICONS[level] ?? 'info',
        titleText: title,
        text: message.length > 140 ? `${message.slice(0, 140).trimEnd()}…` : message,
        showConfirmButton: Boolean(url),
        confirmButtonText: 'Open',
        timer: 8000,
    });

    if (result.isConfirmed && url) window.location.assign(url);
}

// Archive, restore and delete buttons in the lists
const QUESTIONS = {
    archive: (what) => ({ title: `Archive this ${what}?`, note: 'It leaves this list and moves to Archived. You can restore it later.', button: 'Archive' }),
    restore: (what) => ({ title: `Restore this ${what}?`, note: 'It goes back to the active list.', button: 'Restore' }),
    'force-delete': (what) => ({ title: `Delete this ${what} permanently?`, note: 'It cannot be recovered after this.', button: 'Delete permanently', danger: true }),
};

export function bindRecordButtons(entity) {
    const what = String(entity || 'record').toLowerCase();

    document.addEventListener('click', async (event) => {
        const kind = Object.keys(QUESTIONS).find((name) => event.target.closest(`form .${name}`));
        if (!kind) return;

        event.preventDefault();
        const button = event.target.closest(`.${kind}`);
        const row = button.closest('tr');
        const name = row?.dataset.label || row?.querySelector('.name')?.textContent.trim();
        const { title, note, ...question } = QUESTIONS[kind](what);

        if (await showConfirmation({ title, text: name ? `${name}\n\n${note}` : note, ...question })) {
            showLoading();
            button.closest('form').submit();
        }
    });
}

export { Swal };
