// The menu bar of the public pages, its account dropdown and the phone menu

const navbar = document.getElementById('navbar');
const drawer = document.getElementById('navDrawer');
const toggle = document.getElementById('navToggle');

// Glass after the first few pixels. The browser tells when, so nothing runs on every scroll.
new IntersectionObserver(([top]) => navbar.classList.toggle('is-scrolled', !top.isIntersecting))
    .observe(document.getElementById('navTop'));

// The line below the current page follows the pointer and the keyboard, then goes back
const links = document.getElementById('navLinks');
const line = document.getElementById('navLine');
const current = links.querySelector('[aria-current]');

function putLine(link) {
    const space = parseFloat(getComputedStyle(link).paddingLeft);

    line.style.setProperty('--line-x', `${link.offsetLeft + space}px`);
    line.style.setProperty('--line-width', link.offsetWidth - 2 * space);
}

function slideTo(link) {
    if (!links.classList.contains('is-sliding')) {
        // Starts from the current page
        putLine(current ?? link);
        line.getBoundingClientRect();
        links.classList.add('is-sliding');
    }

    putLine(link);
}

function slideBack() {
    if (!links.classList.contains('is-sliding')) return;

    current ? putLine(current) : links.classList.remove('is-sliding');
}

links.addEventListener('pointerover', (event) => {
    const link = event.target.closest('.nav-link');
    if (link && event.pointerType === 'mouse') slideTo(link);
});
links.addEventListener('pointerleave', slideBack);
links.addEventListener('focusin', (event) => {
    if (event.target.matches(':focus-visible')) slideTo(event.target);
});
links.addEventListener('focusout', slideBack);
// The links change place with the width of the page. Their own line is always right.
window.addEventListener('resize', () => links.classList.remove('is-sliding'));

// The office pages do not fade in. Without this, Chrome writes that as an error in their console.
window.addEventListener('pageswap', (event) => {
    const page = event.activation?.entry?.url;

    if (page && navbar.dataset.office.split(' ').includes(new URL(page).pathname.split('/')[1])) {
        event.viewTransition?.skipTransition();
    }
});

// Account dropdown
const account = document.getElementById('navAccount');

if (account) {
    const button = document.getElementById('navAccountButton');
    const panel = document.getElementById('navAccountPanel');
    const isOpen = () => panel.classList.contains('is-open');

    const show = (open) => {
        panel.classList.toggle('is-open', open);
        button.setAttribute('aria-expanded', String(open));
    };

    button.addEventListener('click', () => show(!isOpen()));

    document.addEventListener('click', (event) => {
        if (isOpen() && !account.contains(event.target)) show(false);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !isOpen()) return;

        show(false);
        button.focus();
    });

    // Tab past the last item, or a click on one of them
    account.addEventListener('focusout', (event) => {
        if (event.relatedTarget && !account.contains(event.relatedTarget)) show(false);
    });
    panel.addEventListener('click', (event) => {
        if (event.target.closest('a')) show(false);
    });
}

// Phone menu. A modal dialog keeps the focus inside and closes with Escape by itself.
export function closeMenu() {
    if (drawer.open) drawer.close();
}

toggle.addEventListener('click', () => {
    drawer.showModal();
    toggle.setAttribute('aria-expanded', 'true');
});
drawer.addEventListener('close', () => toggle.setAttribute('aria-expanded', 'false'));
document.getElementById('navClose').addEventListener('click', closeMenu);

drawer.addEventListener('click', (event) => {
    // A click on the dialog itself, left of its edge, is a click on the dark area.
    if (event.target.closest('a') || (event.target === drawer && event.clientX < drawer.getBoundingClientRect().left)) closeMenu();
});

let touchStart = null;
drawer.addEventListener('touchstart', (event) => { touchStart = event.changedTouches[0]; }, { passive: true });
drawer.addEventListener('touchend', (event) => {
    const touch = event.changedTouches[0];
    const right = touch.clientX - touchStart.clientX;

    if (right > 80 && right > 2 * Math.abs(touch.clientY - touchStart.clientY)) closeMenu();
}, { passive: true });

// The menu does not exist on a wide screen.
matchMedia('(min-width: 821px)').addEventListener('change', closeMenu);

// Going back to a page shows it with everything closed.
window.addEventListener('pageshow', (event) => {
    if (event.persisted) closeMenu();
});
