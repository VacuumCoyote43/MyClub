import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/css/public.css',
                'resources/js/app.js',
                'resources/js/openstreetmap-picker.js',
            ],
            refresh: true,
        }),
    ],
    server: {
        https: process.env.NODE_ENV === 'production',
        host: '0.0.0.0',
        hmr: {
            host: 'localhost',
        },
    },
    build: {
        // Asegurar que los assets se sirvan con HTTPS en producción
        assetsDir: 'assets',
        rollupOptions: {
            output: {
                assetFileNames: 'assets/[name].[hash][extname]',
                chunkFileNames: 'assets/[name].[hash].js',
                entryFileNames: 'assets/[name].[hash].js',
            },
        },
    },
});
