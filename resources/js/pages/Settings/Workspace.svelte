<script module lang="ts">
    import AppLayout from '@/layouts/AppLayout.svelte';

    export const layout = [AppLayout, { title: 'Pengaturan Workspace' }];
</script>

<script lang="ts">
    import { page, router, useForm } from '@inertiajs/svelte';

    import Badge from '@/components/ui/Badge.svelte';
    import Button from '@/components/ui/Button.svelte';
    import Card from '@/components/ui/Card.svelte';

    interface MemberItem {
        id: number;
        name: string;
        user_id: number;
        role: string;
        is_owner: boolean;
    }

    interface WorkspaceInfo {
        id: number;
        name: string;
        type: string;
        owner_id: number;
    }

    let {
        workspace = { id: 0, name: '', type: 'personal', owner_id: 0 },
        members = [],
    }: {
        workspace?: WorkspaceInfo;
        members?: MemberItem[];
    } = $props();

    const user = $derived(page.props.auth?.user as { id: number } | null);
    const isOwner = $derived(workspace.owner_id === user?.id);
    const isPersonal = $derived(workspace.type === 'personal');

    const renameForm = useForm({
        // svelte-ignore state_referenced_locally
        name: workspace.name,
    });
    const transferForm = useForm({ member_id: '' });
    const convertErrors = $derived(page.props.errors as Record<string, string>);

    const otherMembers = $derived(members.filter((m) => !m.is_owner));

    function rename(e: SubmitEvent): void {
        e.preventDefault();
        renameForm.patch('/settings/workspace');
    }

    function transfer(e: SubmitEvent): void {
        e.preventDefault();
        if (!confirm('Transfer kepemilikan workspace? Anda akan menjadi Admin.')) {
            return;
        }
        transferForm.post('/settings/workspace/transfer-ownership', {
            onSuccess: () => transferForm.reset(),
        });
    }

    function convert(): void {
        const target = isPersonal ? 'Tim' : 'Personal';
        if (!confirm(`Konversi workspace ini menjadi workspace ${target}?`)) {
            return;
        }
        router.post('/settings/workspace/convert', {}, { preserveScroll: true });
    }
</script>

<div class="flex max-w-2xl flex-col gap-6">
    <Card class="p-5">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="mono-label text-text-muted">Workspace aktif</p>
                <p class="mt-1 text-lg font-semibold">{workspace.name}</p>
            </div>
            <Badge tone={isPersonal ? 'planning' : 'active'}>
                {isPersonal ? 'Personal' : 'Tim'}
            </Badge>
        </div>
    </Card>

    <section aria-labelledby="nama-heading">
        <h2 id="nama-heading" class="mono-label mb-3 text-text-muted">Nama Workspace</h2>
        <Card class="p-5">
            <form class="flex flex-col gap-4 sm:flex-row sm:items-end" onsubmit={rename}>
                <div class="flex-1">
                    <label class="mono-label mb-2 block text-text-muted" for="workspace-name">Nama</label>
                    <input
                        id="workspace-name"
                        type="text"
                        required
                        bind:value={renameForm.name}
                        aria-invalid={renameForm.errors.name ? 'true' : undefined}
                        class="h-10 w-full rounded-md border-2 bg-surface-2 px-3 text-sm {renameForm.errors.name
                            ? 'border-status-critical'
                            : 'border-strong focus:border-brand'}"
                    />
                    {#if renameForm.errors.name}
                        <p class="mt-1.5 text-xs text-status-critical">{renameForm.errors.name}</p>
                    {/if}
                </div>
                <Button type="submit" disabled={renameForm.processing || !renameForm.isDirty}>
                    {renameForm.processing ? 'Menyimpan...' : 'Simpan'}
                </Button>
            </form>
        </Card>
    </section>

    {#if !isPersonal && otherMembers.length > 0 && isOwner}
        <section aria-labelledby="transfer-heading">
            <h2 id="transfer-heading" class="mono-label mb-3 text-text-muted">Transfer Kepemilikan</h2>
            <Card class="p-5">
                <p class="mb-4 text-sm text-text-secondary">
                    Owner baru akan mendapat kontrol penuh; Anda menjadi Admin.
                </p>
                <form class="flex flex-col gap-4 sm:flex-row sm:items-end" onsubmit={transfer}>
                    <div class="flex-1">
                        <label class="mono-label mb-2 block text-text-muted" for="member_id">Anggota baru</label>
                        <select
                            id="member_id"
                            bind:value={transferForm.member_id}
                            class="h-10 w-full rounded-md border-2 border-strong bg-surface-2 px-2 text-sm focus:border-brand"
                        >
                            <option value="" disabled>Pilih anggota...</option>
                            {#each otherMembers as member (member.id)}
                                <option value={String(member.id)}>{member.name} ({member.role})</option>
                            {/each}
                        </select>
                        {#if transferForm.errors.member_id}
                            <p class="mt-1.5 text-xs text-status-critical">{transferForm.errors.member_id}</p>
                        {/if}
                    </div>
                    <Button type="submit" variant="secondary" disabled={transferForm.processing || transferForm.member_id === ''}>
                        {transferForm.processing ? 'Memproses...' : 'Transfer'}
                    </Button>
                </form>
            </Card>
        </section>
    {/if}

    <section aria-labelledby="konversi-heading" class="rounded-md border-2 border-subtle bg-surface-1 p-5 border-l-4 border-l-status-paused">
        <h2 id="konversi-heading" class="mono-label mb-3 text-text-muted">Konversi Tipe Workspace</h2>
        <p class="mb-4 text-sm text-text-secondary">
            {#if isPersonal}
                Konversi ke workspace <strong>Tim</strong> mengaktifkan undangan anggota, peran, dan fitur kolaborasi.
                Semua data proyek tetap tersedia.
            {:else}
                Konversi ke workspace <strong>Personal</strong> hanya bisa jika tersisa satu anggota aktif
                dan tidak ada undangan yang menunggu.
            {/if}
        </p>
        {#if convertErrors?.convert}
            <p class="mb-3 rounded-md border-2 border-subtle border-l-4 border-l-status-critical bg-surface-3 px-4 py-2 text-sm text-status-critical">
                {convertErrors.convert}
            </p>
        {/if}
        {#if isOwner}
            <Button variant="secondary" onclick={convert} disabled={page.props.processing as boolean}>
                Konversi ke {isPersonal ? 'Tim' : 'Personal'}
            </Button>
        {:else}
            <p class="text-xs text-text-muted">Hanya owner yang dapat mengonversi workspace.</p>
        {/if}
    </section>
</div>
