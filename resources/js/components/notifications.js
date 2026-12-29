// The bell: the number, the list and live updates
const bell = document.querySelector('[data-bell]');
const { latest, readAll, token, user, reverb } = JSON.parse(bell.dataset.bell);
const button = bell.querySelector('.nt-bell');
const badge = bell.querySelector('.nt-badge');
const panel = bell.querySelector('.nt-panel');
const list = bell.querySelector('.nt-list');
const readAllButton = bell.querySelector('.nt-read-all');
const spoken = bell.querySelector('.nt-spoken');
const isOpen = () => panel.classList.contains('is-open');

let live = false;
let stopped = false;
let items = null;

async function ask(url, method = 'GET') {
    const response = await fetch(url, {
        method,
        headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token },
        credentials: 'same-origin',
    });

    // Signed out in another tab, so there is nothing more to ask
    if ([401, 419].includes(response.status)) stopped = true;
    if (!response.ok) throw new Error(`Notifications: ${response.status}`);

    return response.json();
}

// What this browser already told about, so a new page or tab does not repeat it
const seenKey = `notifications-seen-${user}`;
let seen = null;
try {
    seen = JSON.parse(localStorage.getItem(seenKey));
} catch {
    // Storage is blocked. Then only this page remembers
}

function remember(time, ids) {
    seen = { time, ids };
    try {
        localStorage.setItem(seenKey, JSON.stringify(seen));
    } catch {
        // Same as above
    }
}

function showNumber(unread) {
    badge.textContent = unread > 99 ? '99+' : unread;
    badge.hidden = !unread;
    readAllButton.hidden = !unread;
    button.setAttribute('aria-label', unread ? `Notifications, ${unread} unread` : 'Notifications');
}

const make = (tag, className, text) => {
    const element = document.createElement(tag);
    if (className) element.className = className;
    if (text) element.textContent = text;
    return element;
};

// Text only goes in with textContent, so nothing in it can run
function showItem(item) {
    const row = make('li', `nt-item is-${item.level}${item.read ? '' : ' is-unread'}`);
    const link = make('a', 'nt-item__link');
    link.href = item.url;

    const icon = make('span', 'nt-item__icon');
    icon.append(bell.querySelector(`#nt-${item.icon}`).content.cloneNode(true));

    const copy = make('span', 'nt-item__copy');
    copy.append(make('strong', '', item.title), make('span', 'nt-item__text', item.message), make('small', '', `${item.category} · ${item.when}`));
    if (!item.read) copy.firstChild.prepend(make('span', 'nt-sr', 'Unread: '));

    const remove = make('button', 'nt-item__delete');
    remove.type = 'button';
    remove.setAttribute('aria-label', `Delete: ${item.title}`);
    remove.append(bell.querySelector('#nt-close').content.cloneNode(true));
    remove.addEventListener('click', () => change(item.delete, 'DELETE'));

    link.append(icon, copy);
    row.append(link, remove);
    return row;
}

function showList() {
    if (!items) return;
    list.replaceChildren(...items.map(showItem));
    if (!items.length) list.append(make('li', 'nt-empty', 'Nothing here yet. We will tell you when there is news.'));
}

async function announce(data) {
    // A hidden tab waits, so only the tab in front speaks
    if (document.visibilityState !== 'visible' || !data.items.length) return;

    const time = Math.max(...data.items.map((item) => item.time));
    const ids = data.items.filter((item) => item.time === time).map((item) => item.id);
    const fresh = seen ? data.items.filter((item) => !item.read && (item.time > seen.time || (item.time === seen.time && !seen.ids.includes(item.id)))) : [];

    if (!seen || time >= seen.time) remember(time, ids);
    // The page itself already tells about what someone just did
    const news = fresh.filter((item) => !item.quiet);
    if (!news.length) return;

    bell.classList.remove('is-ringing');
    void bell.offsetWidth;
    bell.classList.add('is-ringing');
    spoken.textContent = news.length === 1 ? `New notification: ${news[0].title}` : `${news.length} new notifications`;
    if (isOpen()) return;

    const { showNotification } = await import('../alerts/kit.js');
    showNotification(news.length === 1 ? news[0] : {
        title: `You have ${news.length} new notifications`,
        message: news.slice(0, 3).map((item) => item.title).join('\n'),
        url: button.href,
    });
}

function use(data) {
    items = data.items;
    showNumber(data.unread);
    if (isOpen()) showList();
    // The history page shows a line above its list instead of moving it
    document.dispatchEvent(new CustomEvent('notifications:changed', { detail: data }));
    return data;
}

let running = null;
let again = false;

// Many signals at once become one question
function refresh() {
    if (stopped) return Promise.resolve();
    if (running) {
        again = true;
        return running;
    }

    running = ask(latest).then(use).then(announce).catch(() => {}).finally(() => {
        running = null;
        if (again) {
            again = false;
            refresh();
        }
    });

    return running;
}

async function change(url, method) {
    try {
        use(await ask(url, method));
        showList();
    } catch {
        const { showError } = await import('../alerts/kit.js');
        showError('Please check your connection and try again.');
    }
}

function open(show) {
    panel.classList.toggle('is-open', show);
    button.setAttribute('aria-expanded', String(show));
    if (!show) return;

    // The list says the same as the small message
    document.querySelector('.ew-toast .swal2-close')?.click();
    showList();
    refresh().then(() => {
        if (!items) list.replaceChildren(make('li', 'nt-empty', 'The list could not load. Please try again in a moment.'));
    });
}

// Without this script the bell is a link to the full list
button.setAttribute('role', 'button');
button.setAttribute('aria-expanded', 'false');
button.addEventListener('click', (event) => {
    if (event.ctrlKey || event.metaKey || event.shiftKey) return;
    event.preventDefault();
    open(!isOpen());
});
button.addEventListener('keydown', (event) => {
    if (event.key !== ' ') return;
    event.preventDefault();
    button.click();
});
readAllButton.addEventListener('click', () => change(readAll, 'PUT'));

document.addEventListener('click', (event) => {
    // A deleted row is no longer inside the bell
    if (isOpen() && event.target.isConnected && !bell.contains(event.target)) open(false);
});
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape' || !isOpen()) return;
    open(false);
    button.focus();
});
bell.addEventListener('focusout', (event) => {
    if (event.relatedTarget && !bell.contains(event.relatedTarget)) open(false);
});

// Live updates. The signal says nothing, the list always comes from the server
async function connect() {
    const [{ default: Echo }, { default: Pusher }] = await Promise.all([import('laravel-echo'), import('pusher-js')]);
    const echo = new Echo({
        broadcaster: 'reverb',
        Pusher,
        key: reverb.key,
        wsHost: reverb.host,
        wsPort: reverb.port,
        wssPort: reverb.port,
        forceTLS: reverb.scheme === 'https',
        // In Pusher "ws" is also the secure one. With only "wss" it never connects
        enabledTransports: ['ws'],
        authEndpoint: reverb.auth,
        auth: { headers: { 'X-CSRF-TOKEN': token } },
    });

    echo.private(`App.Models.User.${user}`)
        // Also after the connection was lost, because something may have been missed
        .subscribed(() => {
            live = true;
            refresh();
        })
        .listen('.notifications.changed', ({ many }) => setTimeout(refresh, many ? Math.random() * 5000 : 0));

    echo.connector.pusher.connection.bind('state_change', ({ current }) => {
        if (current !== 'connected') live = false;
        bell.dataset.live = current;
    });
}

// Something arrived since the last page
const newest = Number(bell.dataset.newest);
if (!seen) remember(newest, []);
else if (newest > seen.time) refresh();

if (reverb) (window.requestIdleCallback ?? setTimeout)(() => connect().catch(() => {}));

// Without a live connection the bell asks once a minute, only while someone looks at the page
setInterval(() => {
    if (!live && document.visibilityState === 'visible') refresh();
}, 60000);
document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'visible') refresh();
});
