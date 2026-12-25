// Search box of the public pages. guest.js loads this file the first time the search icon is used.
import '../../css/pages/search.css';

const dialog = document.getElementById('searchDialog');
const input = dialog.querySelector('input');
const results = dialog.querySelector('[data-search-results]');

let timer = null;
let request = null;
let shown = null;

async function showResults() {
    const text = input.value.trim();
    if (text === shown) return;

    request?.abort();
    const current = request = new AbortController();
    results.setAttribute('aria-busy', 'true');

    try {
        const response = await fetch(`${dialog.dataset.url}?q=${encodeURIComponent(text)}`, { signal: current.signal });
        if (!response.ok) throw new Error(response.status);

        const html = await response.text();
        if (current.signal.aborted) return;

        results.innerHTML = html;
        results.scrollTop = 0;
        shown = text;
    } catch (error) {
        if (error.name === 'AbortError') return;

        shown = null;
        results.innerHTML = '<p class="sr-status" role="status">Results could not be loaded. Press Enter to search.</p>';
    }

    results.removeAttribute('aria-busy');
}

input.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(showResults, 250);
});

// The arrow keys move through the results.
dialog.addEventListener('keydown', (event) => {
    if (event.key !== 'ArrowDown' && event.key !== 'ArrowUp') return;

    const stops = [input, ...results.querySelectorAll('.sr-item')];
    const next = stops.indexOf(document.activeElement) + (event.key === 'ArrowDown' ? 1 : -1);

    if (stops[next]) {
        event.preventDefault();
        stops[next].focus();
    }
});

dialog.addEventListener('click', (event) => {
    // A click on the dialog itself is a click on the dark area around the box.
    if (event.target === dialog || event.target.closest('[data-search-close]')) dialog.close();

    // The events are on the homepage, so the page may not change.
    if (event.target.closest('a[href*="#"]')) dialog.close();
});

dialog.addEventListener('close', () => document.documentElement.classList.remove('search-open'));

export function openSearch() {
    if (!dialog.open) dialog.showModal();
    document.documentElement.classList.add('search-open');
    input.focus();
    input.select();
    showResults();
}
