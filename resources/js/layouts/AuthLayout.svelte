<script lang="ts">
    import type { Snippet } from 'svelte';

    interface Props {
        title?: string;
        children: Snippet;
    }

    let { title, children }: Props = $props();
</script>

<div class="flex min-h-screen flex-col items-center justify-center p-6 relative overflow-hidden bg-bg">
    <!-- Ambient background glows -->
    <div class="absolute inset-0 pointer-events-none opacity-20 -z-10">
        <div class="absolute -top-24 -right-12 size-96 rounded-full bg-brand/30 blur-[100px]"></div>
        <div class="absolute -bottom-24 -left-12 size-96 rounded-full bg-brand-accent/20 blur-[100px]"></div>
    </div>

    <div class="mb-8 flex items-center justify-center">
        <a href="/" class="inline-flex items-center">
            <img src="/images/logo.png" alt="ATURA" class="h-9 object-contain drop-shadow" />
        </a>
    </div>

    {#if title}
        <h1 class="mb-6 text-lg font-semibold">{title}</h1>
    {/if}

    <div class="w-full max-w-md rounded-md border-2 border-subtle bg-surface-1 shadow-overlay overflow-hidden">
        {@render children()}
    </div>
</div>
