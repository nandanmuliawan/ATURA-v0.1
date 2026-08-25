<script module lang="ts">
    import AuthLayout from '@/layouts/AuthLayout.svelte';

    export const layout = [AuthLayout, { title: 'Atur Ulang Kata Sandi' }];
</script>

<script lang="ts">
    import { useForm } from '@inertiajs/svelte';

    import Button from '@/components/ui/Button.svelte';

    interface Props {
        token: string;
        email: string | null;
    }

    let { token, email = '' }: Props = $props();

    const form = useForm({
        // svelte-ignore state_referenced_locally
        token,
        // svelte-ignore state_referenced_locally
        email: email ?? '',
        password: '',
        password_confirmation: '',
    });
</script>

<form
    class="flex flex-col gap-5"
    onsubmit={(e) => {
        e.preventDefault();
        form.post('/reset-password');
    }}
>
    <div>
        <label class="mono-label mb-2 block text-text-muted" for="email">Alamat Email</label>
        <input
            id="email"
            type="email"
            required
            bind:value={form.email}
            aria-invalid={form.errors.email ? 'true' : undefined}
            class="h-10 w-full border-2 bg-surface-3 px-3 text-sm {form.errors.email
                ? 'border-status-critical'
                : 'border-strong focus:border-brand'}"
        />
        {#if form.errors.email}
            <p class="mt-1.5 text-xs text-status-critical">{form.errors.email}</p>
        {/if}
    </div>

    <div>
        <label class="mono-label mb-2 block text-text-muted" for="password">Kata Sandi Baru</label>
        <input
            id="password"
            type="password"
            required
            autocomplete="new-password"
            bind:value={form.password}
            aria-invalid={form.errors.password ? 'true' : undefined}
            class="h-10 w-full border-2 bg-surface-3 px-3 text-sm {form.errors.password
                ? 'border-status-critical'
                : 'border-strong focus:border-brand'}"
        />
        {#if form.errors.password}
            <p class="mt-1.5 text-xs text-status-critical">{form.errors.password}</p>
        {/if}
    </div>

    <div>
        <label class="mono-label mb-2 block text-text-muted" for="password_confirmation">Ulangi Kata Sandi Baru</label>
        <input
            id="password_confirmation"
            type="password"
            required
            autocomplete="new-password"
            bind:value={form.password_confirmation}
            class="h-10 w-full border-2 border-strong bg-surface-3 px-3 text-sm focus:border-brand"
        />
    </div>

    <Button type="submit" disabled={form.processing} class="h-10 w-full">
        {form.processing ? 'Menyimpan...' : 'Simpan Kata Sandi Baru'}
    </Button>
</form>
