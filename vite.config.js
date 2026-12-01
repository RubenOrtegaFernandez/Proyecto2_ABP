import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        host: '192.168.12.30',
        port: 5173,
        strictPort: true,
        origin: 'http://192.168.12.30:5173',


        hmr: {
            host: '192.168.12.30',
        },


        cors: {
            origin: [
                'http://192.168.12.30:8000',
                'http://localhost:8000',
                'http://127.0.0.1:8000',
            ],
        },


        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
