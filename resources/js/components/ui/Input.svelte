<script lang="ts">
    import { cn } from '@/lib/utils/cn';

    interface Props {
        label?: string;
        value?: string | number;
        type?: HTMLInputTypeAttribute;
        error?: string;
        required?: boolean;
        placeholder?: string;
        class?: string;
    }

    type HTMLInputTypeAttribute =
        | 'text'
        | 'email'
        | 'password'
        | 'number'
        | 'date'
        | 'url'
        | 'search';

    let {
        label,
        value = $bindable(''),
        type = 'text',
        error,
        required = false,
        placeholder,
        class: className = '',
    }: Props = $props();

    const inputId = $props.id();
</script>

{#if label}
    <label for={inputId} class="mono-label mb-2 block text-text-muted">
        {label}{#if required}<span class="ml-1 text-status-critical">*</span>{/if}
    </label>
{/if}

<input
    id={inputId}
    {type}
    bind:value
    {required}
    {placeholder}
    aria-invalid={error ? 'true' : undefined}
    class={cn(
        'h-9 w-full rounded-md border-2 bg-surface-2 px-3 text-sm text-text-primary placeholder:text-text-muted',
        error ? 'border-status-critical' : 'border-strong focus:border-brand',
        className,
    )}
/>

{#if error}
    <p class="mt-1.5 text-xs text-status-critical">{error}</p>
{/if}
