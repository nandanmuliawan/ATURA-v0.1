<script lang="ts">
    import { cn } from '@/lib/utils/cn';
    import type { Snippet } from 'svelte';

    interface Props {
        class?: string;
        children: Snippet;
    }

    let { class: className = '', children }: Props = $props();
</script>

<div
    class={cn(
        'rounded-md overflow-hidden border-2 border-subtle bg-surface-1 transition-colors duration-100',
        className,
    )}
>
    {@render children()}
</div>
