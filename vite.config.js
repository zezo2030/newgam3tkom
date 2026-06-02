import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/filament/admin/theme.css',
                'resources/js/app.js',
                'resources/js/play.js',
                'resources/js/live-room.js',
            ],
            refresh: true,
        }),
    ],
    server: {
        proxy: {
            '/img': process.env.APP_URL ?? 'http://127.0.0.1:8000',
        },
    },
    build: {
        rollupOptions: {
            output: {
                manualChunks: undefined,
            },
        },
    },
});
