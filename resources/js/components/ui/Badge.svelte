<script lang="ts">
    import { cn } from '@/lib/utils/cn';
    import type { Snippet } from 'svelte';

    export type BadgeTone =
        | 'neutral'
        | 'planning'
        | 'active'
        | 'paused'
        | 'completed'
        | 'critical';

    interface Props {
        tone?: BadgeTone;
        class?: string;
        children: Snippet;
    }

    let { tone = 'neutral', class: className = '', children }: Props = $props();

    const tones: Record<BadgeTone, string> = {
        neutral: 'border-l-text-muted',
        planning: 'border-l-status-planning',
        active: 'border-l-status-active',
        paused: 'border-l-status-paused',
        completed: 'border-l-status-completed',
        critical: 'border-l-status-critical',
    };
</script>

<span
    class={cn(
        'inline-flex items-center gap-1 rounded-md border-2 border-l-2 border-subtle bg-surface-3 px-2 py-0.5 mono-label text-text-secondary',
        tones[tone],
        className,
    )}
>
    {@render children()}
</span>
