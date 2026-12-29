/*
 * Writes resources/css/base/theme.css: the part of Bootstrap and the theme (public/css) that the public
 * pages use. "npm run build" runs this first, so a Bootstrap class added to a public page just works.
 */
import { existsSync, readdirSync, readFileSync, writeFileSync } from 'node:fs';
import postcss from 'postcss';

const sources = ['public/css/bootstrap.min.css', 'public/css/style.css'];

const filesIn = (folder) => !existsSync(folder) ? [] : readdirSync(folder, { withFileTypes: true }).flatMap((entry) =>
    entry.isDirectory() ? filesIn(`${folder}/${entry.name}`) : `${folder}/${entry.name}`);

const pages = [
    ...['views/auth', 'views/guest', 'views/member', 'views/includes/guest', 'views/components/auth',
        'views/components/navigation', 'views/components/shared', 'js/layouts', 'js/pages']
        .flatMap((folder) => filesIn(`resources/${folder}`)),
    'resources/views/components/hero-section.blade.php',
    'resources/views/components/sweet-alert.blade.php',
    ...filesIn('public/js/pepsol'),
    ...filesIn('public/js/components'),
];

const words = new Set(pages.flatMap((file) => readFileSync(file, 'utf8').match(/[\w-]+/g) ?? []));

// Classes that Bootstrap's own script adds to popups, tooltips and messages.
const added = /^(modal|tooltip|bs-tooltip|toast|show|showing|hide|fade|collaps)/;

const isUsed = (selector) =>
    (selector.replace(/\[[^\]]*\]/g, '').match(/[.#]-?[a-zA-Z_][\w-]*/g) ?? [])
        .every((name) => words.has(name.slice(1)) || added.test(name.slice(1)));

let css = '';
const animations = new Set();

for (const file of sources) {
    const root = postcss.parse(readFileSync(file, 'utf8'));

    root.walkComments((comment) => comment.remove());
    root.walkAtRules(/^(import|charset|font-face)$/, (rule) => rule.remove());
    root.walkRules((rule) => {
        if (/keyframes/.test(rule.parent.name ?? '')) return;

        const used = rule.selectors.filter(isUsed);
        used.length ? (rule.selectors = used) : rule.remove();
    });
    root.walkDecls(/animation/, (decl) => decl.value.split(/[\s,]+/).forEach((name) => animations.add(name)));
    root.walkAtRules(/keyframes/, (rule) => { if (!animations.has(rule.params)) rule.remove(); });
    root.walkAtRules((rule) => { if (rule.nodes?.length === 0) rule.remove(); });

    css += root.toString().trim() + '\n';
}

writeFileSync('resources/css/base/theme.css', `/* Made by scripts/guest-theme.mjs from ${sources.join(' and ')}. Do not edit. */\n${css}`);
