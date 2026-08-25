<script module lang="ts">
    import AuthLayout from '@/layouts/AuthLayout.svelte';

    export const layout = [AuthLayout, { title: 'Verifikasi Email' }];
</script>

<script lang="ts">
    import { router, useForm } from '@inertiajs/svelte';

    import Button from '@/components/ui/Button.svelte';

    interface Props {
        status?: string;
    }

    let { status }: Props = $props();

    const form = useForm({});

    function resend(e: SubmitEvent): void {
        e.preventDefault();
        form.post('/email/verification-notification');
    }

    function logout(): void {
        router.post('/logout');
    }
</script>

{#if status === 'verification-link-sent'}
    <div class="mb-6 border-2 border-subtle border-l-4 border-l-status-completed bg-surface-3 px-4 py-2 text-sm">
        Tautan verifikasi baru telah dikirim ke alamat email Anda.
    </div>
{/if}

<p class="text-sm text-text-secondary">
    Sebelum mulai menggunakan ATURA, silakan verifikasi alamat email Anda dengan mengeklik tautan
    yang telah kami kirimkan. Jika Anda tidak menerima email tersebut, kami dapat mengirim ulang.
</p>

<form class="mt-8 flex flex-col gap-4" onsubmit={resend}>
    <Button type="submit" disabled={form.processing} variant="secondary" class="w-full">
        {form.processing ? 'Mengirim...' : 'Kirim Ulang Tautan Verifikasi'}
    </Button>
</form>

<button
    type="button"
    onclick={logout}
    class="mono-label mt-10 w-full text-left text-text-muted hover:text-status-critical"
>
    Keluar dari akun ini
</button>
