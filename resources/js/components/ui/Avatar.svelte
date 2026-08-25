<script lang="ts">
    import { cn } from '@/lib/utils/cn';

    interface Props {
        name: string;
        size?: 'sm' | 'md' | 'lg';
        class?: string;
    }

    let { name, size = 'md', class: className = '' }: Props = $props();

    const initials = $derived(
        name
            .split(/\s+/)
            .filter(Boolean)
            .slice(0, 2)
            .map((part) => part.charAt(0).toUpperCase())
            .join(''),
    );

    const sizes: Record<NonNullable<Props['size']>, string> = {
        sm: 'size-6 text-[10px]',
        md: 'size-8 text-xs',
        lg: 'size-12 text-sm',
    };
</script>

<span
    class={cn(
        'inline-flex shrink-0 items-center justify-center rounded-md border-2 border-subtle bg-surface-3 font-semibold text-text-secondary',
        sizes[size],
        className,
    )}
    title={name}
>
    {initials || '?'}
</span>
