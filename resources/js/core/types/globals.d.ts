import type { PageProps } from '@inertiajs/core';

export interface SharedProps extends PageProps {
    auth: { user: { id: number; name: string } | null };
}

declare global {
    interface Window {
        Echo: import('laravel-echo').default;
        Pusher: typeof import('pusher-js').default;
    }
}
