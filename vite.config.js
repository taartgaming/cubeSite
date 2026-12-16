import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    worker: {
        format: 'es',
    },
    optimizeDeps: {
        exclude: ['cubing']
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    build: {
        target: 'esnext',
        rollupOptions: {
            output: {
                manualChunks(id) {
                    if (id.includes('node_modules/cubing')) {
                        return 'cubing';
                    }
                }
            }
        }
    }
});
