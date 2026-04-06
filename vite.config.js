import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { VitePWA } from 'vite-plugin-pwa';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        VitePWA({
            strategies: 'injectManifest',
            srcDir: 'resources/js',
            filename: 'service-worker.js',
            registerType: 'autoUpdate',
            injectRegister: false,
            manifest: false,
            outDir: 'public',
            buildBase: '/',
            scope: '/',
            injectManifest: {
                injectionPoint: 'self.__WB_MANIFEST',
            }
        })
    ],
});
