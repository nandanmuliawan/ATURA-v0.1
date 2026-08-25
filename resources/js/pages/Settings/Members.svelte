<script module lang="ts">
    import AppLayout from '@/layouts/AppLayout.svelte';

    export const layout = [AppLayout, { title: 'Anggota & Undangan' }];
</script>

<script lang="ts">
    import { router, useForm } from '@inertiajs/svelte';

    import Badge from '@/components/ui/Badge.svelte';
    import Button from '@/components/ui/Button.svelte';
    import Card from '@/components/ui/Card.svelte';

    interface MemberItem {
        id: number;
        user_id: number;
        name: string;
        email: string;
        role: string;
        is_owner: boolean;
    }

    interface InvitationItem {
        id: number;
        email: string;
        role: string;
        sent_at: string | null;
    }

    interface Capabilities {
        canInviteMembers: boolean;
        canManageMembers: boolean;
        canManageRoles: boolean;
    }

    let {
        members = [],
        invitations = [],
        capabilities = { canInviteMembers: false, canManageMembers: false, canManageRoles: false },
        workspaceType = 'team',
        currentUserId = 0,
    }: {
        members?: MemberItem[];
        invitations?: InvitationItem[];
        capabilities?: Capabilities;
        workspaceType?: string;
        currentUserId?: number;
    } = $props();

    const inviteForm = useForm({
        email: '',
        role: 'member',
    });

    const roleLabels: Record<string, string> = {
        owner: 'Owner',
        admin: 'Admin',
        member: 'Member',
        viewer: 'Viewer',
    };

    const roleTones: Record<string, 'neutral' | 'active' | 'planning' | 'paused'> = {
        owner: 'active',
        admin: 'paused',
        member: 'neutral',
        viewer: 'planning',
    };

    function invite(e: SubmitEvent): void {
        e.preventDefault();
        inviteForm.post('/settings/members/invite', {
            onSuccess: () => inviteForm.reset(),
        });
    }

    function changeRole(memberId: number, role: string): void {
        router.patch(`/settings/members/${memberId}`, { role }, { preserveScroll: true });
    }

    function removeMember(member: MemberItem): void {
        if (!confirm(`Keluarkan ${member.name} dari workspace?`)) {
            return;
        }
        router.delete(`/settings/members/${member.id}`, { preserveScroll: true });
    }

    function cancelInvitation(invitationId: number): void {
        router.post(`/settings/invitations/${invitationId}/cancel`, {}, { preserveScroll: true });
    }

    function resendInvitation(invitationId: number): void {
        router.post(`/settings/invitations/${invitationId}/resend`, {}, { preserveScroll: true });
    }
</script>

{#if workspaceType === 'personal'}
    <Card class="max-w-2xl p-5">
        <p class="text-sm text-text-secondary">
            Workspace Personal tidak memiliki fitur anggota. Konversi ke workspace Tim terlebih dahulu di
            <a href="/settings/workspace" class="font-semibold text-brand-accent">pengaturan workspace</a>.
        </p>
    </Card>
{:else}
    <div class="flex max-w-3xl flex-col gap-6">
        {#if capabilities.canInviteMembers}
            <Card class="p-5">
                <h2 class="mono-label mb-4 text-text-muted">Undang Anggota</h2>
                <form class="flex flex-col gap-4 sm:flex-row sm:items-end" onsubmit={invite}>
                    <div class="flex-1">
                        <label class="mono-label mb-2 block text-text-muted" for="email">Alamat Email</label>
                        <input
                            id="email"
                            type="email"
                            required
                            bind:value={inviteForm.email}
                            aria-invalid={inviteForm.errors.email ? 'true' : undefined}
                            class="h-10 w-full rounded-md border-2 bg-surface-2 px-3 text-sm {inviteForm.errors.email
                                ? 'border-status-critical'
                                : 'border-strong focus:border-brand'}"
                        />
                        {#if inviteForm.errors.email}
                            <p class="mt-1.5 text-xs text-status-critical">{inviteForm.errors.email}</p>
                        {/if}
                    </div>
                    <div class="w-full sm:w-40">
                        <label class="mono-label mb-2 block text-text-muted" for="role">Peran</label>
                        <select
                            id="role"
                            bind:value={inviteForm.role}
                            class="h-10 w-full rounded-md border-2 border-strong bg-surface-2 px-2 text-sm focus:border-brand"
                        >
                            <option value="admin">Admin</option>
                            <option value="member">Member</option>
                            <option value="viewer">Viewer</option>
                        </select>
                    </div>
                    <Button type="submit" disabled={inviteForm.processing}>
                        {inviteForm.processing ? 'Mengirim...' : 'Undang'}
                    </Button>
                </form>
            </Card>
        {/if}

        {#if invitations.length > 0}
            <section aria-labelledby="undangan-heading">
                <h2 id="undangan-heading" class="mono-label mb-3 text-text-muted">Undangan Menunggu</h2>
                <Card class="divide-y divide-subtle">
                    {#each invitations as invitation (invitation.id)}
                        <div class="flex items-center justify-between gap-4 p-4">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold">{invitation.email}</p>
                                <p class="mono-label mt-1 text-text-muted">
                                    {roleLabels[invitation.role]}
                                    · Dikirim {invitation.sent_at ? new Date(invitation.sent_at).toLocaleDateString('id-ID') : '-'}
                                </p>
                            </div>
                            {#if capabilities.canManageMembers}
                                <div class="flex shrink-0 gap-2">
                                    <Button size="sm" variant="secondary" onclick={() => resendInvitation(invitation.id)}>
                                        Kirim ulang
                                    </Button>
                                    <Button size="sm" variant="danger" onclick={() => cancelInvitation(invitation.id)}>
                                        Batalkan
                                    </Button>
                                </div>
                            {/if}
                        </div>
                    {/each}
                </Card>
            </section>
        {/if}

        <section aria-labelledby="anggota-heading">
            <h2 id="anggota-heading" class="mono-label mb-3 text-text-muted">Anggota ({members.length})</h2>
            <Card class="divide-y divide-subtle">
                {#each members as member (member.id)}
                    <div class="flex items-center justify-between gap-4 p-4">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold">
                                {member.name}
                                {#if member.user_id === currentUserId}
                                    <span class="mono-label ml-2 text-brand-accent">Anda</span>
                                {/if}
                            </p>
                            <p class="mono-label mt-1 text-text-muted">{member.email}</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            {#if capabilities.canManageRoles && !member.is_owner}
                                <select
                                    aria-label="Ubah peran {member.name}"
                                    value={member.role}
                                    onchange={(e) => changeRole(member.id, (e.currentTarget as HTMLSelectElement).value)}
                                    class="h-8 rounded-md border-2 border-strong bg-surface-2 px-2 text-xs focus:border-brand"
                                >
                                    <option value="admin">Admin</option>
                                    <option value="member">Member</option>
                                    <option value="viewer">Viewer</option>
                                </select>
                            {:else}
                                <Badge tone={roleTones[member.role] ?? 'neutral'}>
                                    {roleLabels[member.role] ?? member.role}
                                </Badge>
                            {/if}
                            {#if capabilities.canManageMembers && !member.is_owner && member.user_id !== currentUserId}
                                <Button size="sm" variant="danger" onclick={() => removeMember(member)}>
                                    Keluarkan
                                </Button>
                            {/if}
                        </div>
                    </div>
                {/each}
            </Card>
        </section>
    </div>
{/if}
