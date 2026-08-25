import { defineConfig } from 'vitest/config';

export default defineConfig({
    resolve: {
        alias: {
            '@': new URL('./resources/js', import.meta.url).pathname,
        },
    },
    test: {
        include: ['tests/js/**/*.test.ts'],
        environment: 'node',
    },
});
