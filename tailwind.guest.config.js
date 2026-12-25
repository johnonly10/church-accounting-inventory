import base from './tailwind.config.js';

// Only the classes and icons used by the public pages end up in their stylesheet.
/** @type {import('tailwindcss').Config} */
export default {
    ...base,
    content: [
        './resources/views/{auth,guest,member}/**/*.blade.php',
        './resources/views/includes/guest/*.blade.php',
        './resources/views/components/{auth,navigation,shared}/*.blade.php',
        './resources/views/components/hero-section.blade.php',
        './resources/js/{layouts,pages}/*.js',
        './public/js/pepsol/*.js',
    ],
};
