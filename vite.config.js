import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/admin.css',
                'resources/js/app.js',
                'resources/css/adminlte.css', // Tambahkan ini
                'resources/js/adminlte.js',   // Tambahkan ini
            ],
            refresh: true,
        }),
    ],
});