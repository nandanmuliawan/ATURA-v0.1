<script lang="ts">
    import { cn } from '@/lib/utils/cn';

    interface Props {
        label: string;
        checked?: boolean;
        error?: string;
        class?: string;
    }

    let {
        label,
        checked = $bindable(false),
        error,
        class: className = '',
    }: Props = $props();

    const inputId = $props.id();
</script>

<div class={cn('flex flex-col gap-1', className)}>
    <label
        for={inputId}
        class="flex min-h-6 cursor-pointer items-center gap-2 text-sm text-text-primary"
    >
        <input
            id={inputId}
            type="checkbox"
            bind:checked
            aria-invalid={error ? 'true' : undefined}
            class="size-4 shrink-0 appearance-none border-2 border-strong bg-surface-2 checked:border-brand checked:bg-brand"
        />
        {label}
    </label>
    {#if error}
        <p class="text-xs text-status-critical">{error}</p>
    {/if}
</div>
