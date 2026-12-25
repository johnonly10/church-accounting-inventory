// Lesson form: create and edit. The parts that differ are in the pages.

let partCounter = 0;

let blockCounter = 0;

const PART_TYPES = [{
        key: 'header',
        label: 'Opening',
        badge: 'info'
    },
    {
        key: 'body',
        label: 'Body',
        badge: ''
    },
    {
        key: 'end',
        label: 'Conclusion',
        badge: 'warning'
    },
    {
        key: 'conclusion',
        label: 'Summary',
        badge: 'secondary'
    }
];

const BLOCK_TYPES = [{
        key: 'heading',
        label: 'Heading',
        icon: 'ti-text'
    },
    {
        key: 'subheading',
        label: 'Subheading',
        icon: 'ti-paragraph'
    },
    {
        key: 'paragraph',
        label: 'Paragraph',
        icon: 'ti-align-left'
    },
    {
        key: 'quote',
        label: 'Quote',
        icon: 'fas fa-quote-left'
    },
    {
        key: 'scripture',
        label: 'Scripture',
        icon: 'fas fa-bible'
    },
    {
        key: 'question',
        label: 'Question',
        icon: 'ti-help-alt'
    },
    {
        key: 'prayer',
        label: 'Prayer',
        icon: 'fas fa-pray'
    },
    {
        key: 'list',
        label: 'List',
        icon: 'ti-list'
    },
    {
        key: 'divider',
        label: 'Divider',
        icon: 'ti-minus'
    }
];

function toggleSection(headerEl) {
    const icon = headerEl.querySelector('[data-open]');
    const isOpen = icon.dataset.open === 'true';
    const body = headerEl.nextElementSibling;
    if (!body) return;
    body.style.display = isOpen ? 'none' : 'block';
    icon.dataset.open = isOpen ? 'false' : 'true';
    headerEl.setAttribute('aria-expanded', !isOpen);
    const iconEl = icon.querySelector('i');
    if (iconEl) iconEl.style.transform = isOpen ? 'rotate(-90deg)' : 'rotate(0deg)';
}

function onLessonTitleChange(val) {
    const trimmed = val.trim();
    const el = document.getElementById('ld-1');
    if (el) el.textContent = trimmed || 'Session 1';
}

function toast(msg, type = 'ok') {
    const r = document.getElementById('toast-region');
    const el = document.createElement('div');
    el.className = 'toastx ' + type;
    el.textContent = msg;
    el.setAttribute('role', 'alert');
    r.appendChild(el);
    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transition = 'opacity .3s';
        setTimeout(() => el.remove(), 300);
    }, 3000);
}

function checkExistingPartTypes() {
    const existingTypes = [];
    const parts = document.getElementById('parts-1');
    if (!parts) return existingTypes;
    const partCards = parts.querySelectorAll('.part-card');
    partCards.forEach(card => {
        const selectedRadio = card.querySelector('input[type="radio"]:checked');
        if (selectedRadio && selectedRadio.value) {
            existingTypes.push(selectedRadio.value);
        }
    });
    return existingTypes;
}

function updatePartTypeButtonsState(partId = null) {
    const existingTypes = checkExistingPartTypes();
    const parts = document.getElementById('parts-1');
    if (!parts) return;
    const allRadios = parts.querySelectorAll('input[type="radio"][name*="[part_key]"]');
    allRadios.forEach(radio => {
        const label = radio.nextElementSibling;
        if (existingTypes.includes(radio.value) && !radio.checked) {
            radio.disabled = true;
            if (label) {
                label.style.opacity = '0.5';
                label.style.cursor = 'not-allowed';
                label.title = 'This section type is already used in another section';
            }
        } else {
            radio.disabled = false;
            if (label) {
                label.style.opacity = '1';
                label.style.cursor = 'pointer';
                label.title = '';
            }
        }
    });
}

function updatePartTypeLabel(partId, typeKey, typeLabel) {
    const tag = document.getElementById('ptag-' + partId);
    const name = document.getElementById('pname-' + partId);
    if (tag) tag.textContent = typeLabel;
    if (name) name.textContent = typeLabel + ' Section';
}

function togglePartCard(partId, e) {
    if (e && e.target.closest('button, input, label, select, textarea, a')) return;
    const collapse = document.getElementById('pcollapse-' + partId);
    const chev = document.getElementById('pchev-' + partId);
    const card = document.getElementById(partId);
    const header = card.querySelector('.part-card-header');
    if (!collapse || !chev || !card) return;
    const isCollapsed = collapse.classList.contains('collapsed');
    if (isCollapsed) {
        collapse.classList.remove('collapsed');
        chev.classList.remove('closed');
        card.classList.remove('is-collapsed');
        header.setAttribute('aria-expanded', 'true');
    } else {
        collapse.classList.add('collapsed');
        chev.classList.add('closed');
        card.classList.add('is-collapsed');
        header.setAttribute('aria-expanded', 'false');
    }
}

function toggleBlockCard(blockId, e) {
    if (e && e.target.closest('button, input, label, select, textarea, a')) return;
    const collapse = document.getElementById('bcollapse-' + blockId);
    const chev = document.getElementById('bchev-' + blockId);
    const card = document.getElementById(blockId);
    const header = card.querySelector('.block-card-header');
    if (!collapse || !chev || !card) return;
    const isCollapsed = collapse.classList.contains('collapsed');
    if (isCollapsed) {
        collapse.classList.remove('collapsed');
        chev.classList.remove('closed');
        card.classList.remove('is-collapsed');
        header.setAttribute('aria-expanded', 'true');
    } else {
        collapse.classList.add('collapsed');
        chev.classList.add('closed');
        card.classList.add('is-collapsed');
        header.setAttribute('aria-expanded', 'false');
    }
}

function removePart(partId, e) {
    if (e) e.stopPropagation();
    Swal.fire({
        title: 'Remove this section?',
        text: 'This section and all of its content blocks will be deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, remove it',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (!result.isConfirmed) return;
        const el = document.getElementById(partId);
        if (el) el.remove();
        updatePartTypeButtonsState();
        Swal.fire({
            title: 'Removed',
            text: 'The section was removed successfully.',
            icon: 'success',
            timer: 1400,
            showConfirmButton: false
        });
    });
}

function removeBlock(blockId, partId, e) {
    if (e) e.stopPropagation();
    Swal.fire({
        title: 'Remove this block?',
        text: 'This block will be deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, remove it',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (!result.isConfirmed) return;
        const el = document.getElementById(blockId);
        if (el) el.remove();
        updatePartBlockCount(partId);
        updateBlockSortOrders(partId);
        Swal.fire({
            title: 'Removed',
            text: 'The block was removed successfully.',
            icon: 'success',
            timer: 1400,
            showConfirmButton: false
        });
    });
}

function updatePartBlockCount(partId) {
    const container = document.getElementById('blocks-' + partId);
    const count = container ? container.children.length : 0;
    const badge = document.getElementById('pbc-' + partId);
    if (badge) {
        badge.textContent = `${count} block${count === 1 ? '' : 's'}`;
        badge.setAttribute('aria-label', `${count} block${count === 1 ? '' : 's'}`);
    }
}

function updateBlockSortOrders(partId) {
    const container = document.getElementById('blocks-' + partId);
    if (!container) return;
    const blocks = container.children;
    for (let i = 0; i < blocks.length; i++) {
        const sortInput = blocks[i].querySelector('input[name*="[sort_order]"]');
        if (sortInput) {
            sortInput.value = i;
        }
    }
}

document.getElementById('pepsolForm').addEventListener('submit', function(e) {
    const title = document.getElementById('lesson-title-1');
    const checks = [
        [title, 'Please enter a session title.'],
        [document.getElementById('pepsol-name'), 'Please select a name for this session.'],
        [document.getElementById('pepsol-topic'), 'Please select a topic for this session.']
    ];
    let firstInvalid = null;

    document.getElementById('err-lesson-title').style.setProperty('display', title.value.trim() ? 'none' : 'block', 'important');

    checks.forEach(([field, message]) => {
        const missing = !field.value.trim();
        field.classList.toggle('is-invalid', missing);
        if (!missing) return;
        toast(message, 'bad');
        firstInvalid = firstInvalid || field;
    });

    // A section without a type cannot be saved.
    document.querySelectorAll('#parts-1 .part-card').forEach(card => {
        if (card.querySelector('.part-type-pills input:checked')) return;
        toast('Please choose a type for ' + card.querySelector('[id^="pname-"]').textContent + '.', 'bad');
        const collapse = card.querySelector('.card-body-collapse');
        if (collapse.classList.contains('collapsed')) card.querySelector('.part-card-header').click();
        firstInvalid = firstInvalid || card;
    });

    if (!firstInvalid) return;

    e.preventDefault();

    const lessonsBody = document.getElementById('body-lessons');
    if (lessonsBody.style.display === 'none') lessonsBody.previousElementSibling.click();
    firstInvalid.scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });
});

// Put back sections typed before the page came back with an error.
function restoreBlocks(partId, blocks) {
    Object.values(blocks || {}).forEach(block => {
        if (!BLOCK_TYPES.some(type => type.key === block.block_type)) return;
        addBlock(partId, block.block_type);
        const card = document.getElementById('blocks-' + partId).lastElementChild;
        const content = card.querySelector('[name$="[content]"]');
        const reference = card.querySelector('[name$="[reference]"]');
        if (content) content.value = block.content || '';
        if (reference) reference.value = block.reference || '';
    });
}
