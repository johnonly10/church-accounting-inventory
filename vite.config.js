import { readdirSync } from 'node:fs'
import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'

const filesIn = (folder) => readdirSync(folder)
    .filter((name) => /\.(css|js)$/.test(name))
    .map((name) => `${folder}/${name}`)

export default defineConfig({
    plugins: [
        laravel({
            // Every layout, page and stand-alone component file can be used with @vite().
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/base/fonts-auth.css',
                'resources/css/components/page-hero.css',
                'resources/css/components/notifications.css',
                ...['css/layouts', 'css/pages', 'js/layouts', 'js/pages', 'js/components']
                    .flatMap((folder) => filesIn(`resources/${folder}`)),
            ],
            refresh: true,
        }),
    ],
})
