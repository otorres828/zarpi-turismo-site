import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    build: { rollupOptions: { preserveEntrySignatures: 'exports-only' } },
    plugins: [laravel({
        input: [
            'resources/css/app.css',
            'resources/css/resultados.css',
            'resources/css/legales.css',
            'resources/css/perfil.css',
            'resources/css/destinos.css',
            'resources/css/agencias.css',
            'resources/css/como-elegir-viaje.css',
            'resources/css/programacion-detalle.css',
            'resources/js/app.js',
            'resources/js/viaje.js',
        ],
        refresh: true,
    })],
});
