import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite'; // Ensure you have this plugin for Tailwind v4
import { globSync } from 'glob';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // This automatically finds all css files in your pages folder
                ...globSync('resources/css/pages/*.css'), 
                ...globSync('resources/js/pages/*.js'),
            ],
            refresh: true,
        }),
        tailwindcss(), 
    ],
});