import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Existing Assets
                'resources/sass/app.scss',
                'resources/js/app.js',

                // Custom Admin Assets
                'resources/scss/admin/admin.scss',
                'resources/js/admin/admin.js',
            ],
            refresh: true,
        }),
        react(),
    ],
});