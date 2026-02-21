import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true, // Gunakan true saja agar otomatis mengawasi resources/views/**
        }),
        tailwindcss(),
    ],
    // Hapus bagian server host yang error tadi, biarkan default localhost:5173
    server: {
        watch: {
            usePolling: true,
        },
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        allowedHosts: ['.ngrok-free.app'], // Allow ngrok domains
        hmr: {
            host: 'localhost',
        },
        cors: true,
    },
});