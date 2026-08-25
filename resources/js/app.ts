import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/svelte';
import { mount } from 'svelte';

import { resolvePageComponent } from '@/core/inertia/resolve';

const appName = import.meta.env.VITE_APP_NAME || 'ATURA';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    progress: { color: '#479ef5' },
    resolve: (name) => resolvePageComponent(name),
    setup({ el, App, props }) {
        mount(App, { target: el ?? document.body, props });
    },
});
