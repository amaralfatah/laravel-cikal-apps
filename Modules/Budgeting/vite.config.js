const dotenvExpand = require('dotenv-expand');
dotenvExpand(require('dotenv').config({ path: '../../.env'/*, debug: true*/ }));

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    build: {
        outDir: '../../public/build-budgeting',
        emptyOutDir: true,
        manifest: true,
    },
    plugins: [
        laravel({
            publicDirectory: '../../public',
            buildDirectory: 'build-budgeting',
            input: [
                __dirname + '/Resources/assets/sass/app.scss',
                __dirname + '/Resources/assets/css/app.css',
                __dirname + '/Resources/assets/css/main.css',
                __dirname + '/Resources/assets/js/app.js',
                __dirname + '/Resources/assets/js/main.js',
            ],
            refresh: true,
        }),
    ],
});
