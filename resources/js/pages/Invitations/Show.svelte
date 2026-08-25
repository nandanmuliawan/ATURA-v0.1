<script module lang="ts">
    import AuthLayout from '@/layouts/AuthLayout.svelte';

    export const layout = [AuthLayout, { title: 'Undangan Workspace' }];
</script>

<script lang="ts">
    import { router } from '@inertiajs/svelte';

    import Badge from '@/components/ui/Badge.svelte';
    import Button from '@/components/ui/Button.svelte';
    import Card from '@/components/ui/Card.svelte';

    interface Props {
        invitation: {
            workspace_name: string;
            workspace_type: string;
            inviter_name: string;
            role: string;
            email: string;
            matches_current_user: boolean;
        };
        token: string;
    }

    let { invitation, token }: Props = $props();

    const roleLabels: Record<string, string> = {
        admin: 'Admin',
        member: 'Member',
        viewer: 'Viewer',
    };
</script>

<Card class="p-6">
    <p class="mono-label mb-2 text-text-muted">Undangan Workspace</p>
    <h2 class="text-lg font-semibold">{invitation.workspace_name}</h2>
    <div class="mt-2 flex items-center gap-2">
        <Badge tone={invitation.workspace_type === 'team' ? 'active' : 'planning'}>
            {invitation.workspace_type === 'team' ? 'Tim' : 'Personal'}
        </Badge>
        <Badge tone="neutral">{roleLabels[invitation.role] ?? invitation.role}</Badge>
    </div>

    <p class="mt-4 text-sm text-text-secondary">
        <strong>{invitation.inviter_name}</strong> mengundang Anda untuk bergabung ke workspace ini.
    </p>

    {#if !invitation.matches_current_user}
        <p class="mt-4 border-2 border-subtle border-l-4 border-l-status-paused bg-surface-3 px-4 py-2 text-sm">
            Undangan ini ditujukan untuk <strong>{invitation.email}</strong>.
            Masuk dengan email tersebut untuk menerimanya.
        </p>
    {/if}

    <div class="mt-6 flex gap-3">
        {#if invitation.matches_current_user}
            <Button onclick={() => router.post(`/invitations/${token}/accept`)}>Terima Undangan</Button>
            <Button variant="danger" onclick={() => router.post(`/invitations/${token}/reject`)}>Tolak</Button>
        {:else}
            <Button variant="secondary" onclick={() => router.visit('/home')}>Kembali</Button>
        {/if}
    </div>
</Card>
