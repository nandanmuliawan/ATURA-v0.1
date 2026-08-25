<script lang="ts">
    import { cn } from '@/lib/utils/cn';

    interface Props {
        label?: string;
        value?: string;
        rows?: number;
        placeholder?: string;
        error?: string;
        required?: boolean;
        class?: string;
    }

    let {
        label,
        value = $bindable(''),
        rows = 4,
        placeholder,
        error,
        required = false,
        class: className = '',
    }: Props = $props();

    const inputId = $props.id();
</script>

{#if label}
    <label for={inputId} class="mono-label mb-2 block text-text-muted">
        {label}{#if required}<span class="ml-1 text-status-critical">*</span>{/if}
    </label>
{/if}

<textarea
    id={inputId}
    bind:value
    {rows}
    {placeholder}
    {required}
    aria-invalid={error ? 'true' : undefined}
    class={cn(
        'w-full resize-y border-2 bg-surface-2 px-3 py-2 text-sm text-text-primary placeholder:text-text-muted',
        error ? 'border-status-critical' : 'border-strong focus:border-brand',
        className,
    )}
></textarea>

{#if error}
    <p class="mt-1.5 text-xs text-status-critical">{error}</p>
{/if}
