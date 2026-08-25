<script lang="ts">
    import type { Snippet } from 'svelte';

    import { cn } from '@/lib/utils/cn';

    interface Props {
        variant?: 'primary' | 'secondary' | 'danger' | 'ghost';
        type?: 'button' | 'submit' | 'reset';
        size?: 'sm' | 'md';
        disabled?: boolean;
        class?: string;
        children: Snippet;
        onclick?: (event: MouseEvent) => void;
    }

    let {
        variant = 'primary',
        type = 'button',
        size = 'md',
        disabled = false,
        class: className = '',
        children,
        onclick,
    }: Props = $props();

    const base =
        'inline-flex items-center justify-center gap-2 rounded-md font-semibold transition-[filter,background-color] duration-100 disabled:pointer-events-none disabled:opacity-50 active:inset-ring-2 inset-ring-white/20';

    const variants: Record<NonNullable<Props['variant']>, string> = {
        primary: 'border-2 border-brand bg-brand text-white hover:brightness-125',
        secondary:
            'border-2 border-strong bg-transparent text-text-primary hover:bg-surface-2',
        danger:
            'border-2 border-status-critical bg-status-critical/10 text-status-critical hover:bg-status-critical/25',
        ghost:
            'border-2 border-transparent bg-transparent text-text-secondary hover:bg-surface-2 hover:text-text-primary',
    };

    const sizes: Record<NonNullable<Props['size']>, string> = {
        sm: 'h-7 px-3 text-xs',
        md: 'h-9 px-4 text-sm',
    };
</script>

<button
    {type}
    {disabled}
    {onclick}
    class={cn(base, variants[variant], sizes[size], className)}
>
    {@render children()}
</button>
