import type { ResolvedComponent } from '@inertiajs/svelte';
import type { Component } from 'svelte';

const pages = import.meta.glob<{ default: Component }>(
    '../../pages/**/*.svelte',
);

export async function resolvePageComponent(
    name: string,
): Promise<ResolvedComponent> {
    const loader = pages[`../../pages/${name}.svelte`];

    if (!loader) {
        throw new Error(`Halaman Inertia "${name}" tidak ditemukan.`);
    }

    return await loader();
}
