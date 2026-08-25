<script lang="ts">
    import { page, router } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';

    interface WorkspaceItem {
        id: number;
        name: string;
        type: string;
        is_current: boolean;
    }

    interface Props {
        title?: string;
        children: Snippet;
    }

    let { title, children }: Props = $props();

    let isSidebarOpen = $state(true);
    let isWorkspaceDropdownOpen = $state(false);
    let isProfileDropdownOpen = $state(false);
    let searchQuery = $state('');

    const workspace = $derived(page.props.workspace as {
        current: { id: number; name: string; type: string; is_personal: boolean } | null;
        list: WorkspaceItem[];
        capabilities: Record<string, boolean> | null;
    } | null);

    const user = $derived(page.props.auth?.user as { name: string; email: string } | null);

    const navItems = [
        { label: 'Hari Ini', href: '/', icon: 'calendar_today' },
        { label: 'Tugas Saya', href: '/tasks', icon: 'check_circle' },
        { label: 'Proyek', href: '/projects', icon: 'account_tree' },
        { label: 'Kalender', href: '/calendar', icon: 'event' },
        { label: 'Notifikasi', href: '/notifications', icon: 'notifications' },
    ];

    const projects = [
        { name: 'Internal Ops', color: 'bg-status-active', href: '/projects/internal-ops' },
        { name: 'Client Redesign', color: 'bg-status-completed', href: '/projects/client-redesign' },
    ];

    function switchWorkspace(workspaceId: number): void {
        isWorkspaceDropdownOpen = false;
        router.post('/workspaces/switch', { workspace_id: String(workspaceId) }, {
            preserveScroll: true,
        });
    }

    function toggleSidebar(): void {
        isSidebarOpen = !isSidebarOpen;
    }

    function handleLogout(e: Event): void {
        e.preventDefault();
        router.post('/logout');
    }

    // Tutup dropdown jika klik di luar
    function handleClickOutside(e: MouseEvent): void {
        const target = e.target as HTMLElement;
        if (!target.closest('#workspace-dropdown-container')) {
            isWorkspaceDropdownOpen = false;
        }
        if (!target.closest('#profile-dropdown-container')) {
            isProfileDropdownOpen = false;
        }
    }
</script>

<svelte:window onclick={handleClickOutside} />

<div class="min-h-screen bg-bg text-on-surface flex flex-col font-sans">
    <!-- Top App Bar -->
    <header class="fixed top-0 left-0 right-0 h-12 bg-surface-1 border-b-2 border-border-subtle z-50 px-4 flex items-center justify-between">
        <!-- Brand & Workspace Switcher -->
        <div class="flex items-center gap-4">
            <a href="/" class="flex items-center gap-2 hover:opacity-90 transition-opacity">
                <img src="/images/logo.png" alt="ATURA Logo" class="h-6 w-auto object-contain" onerror={(e) => {
                    const target = e.currentTarget as HTMLImageElement;
                    target.src = '/images/logo-icon.png';
                }} />
            </a>

            <!-- Workspace Switcher Button & Dropdown -->
            <div id="workspace-dropdown-container" class="relative">
                <button
                    type="button"
                    onclick={(e) => { e.stopPropagation(); isWorkspaceDropdownOpen = !isWorkspaceDropdownOpen; }}
                    class="flex items-center gap-2 px-3 py-1 bg-surface-2 border-2 border-border-subtle rounded-md cursor-pointer hover:border-border-strong transition-colors text-xs font-semibold text-text-primary"
                >
                    <span class="max-w-[140px] truncate">{workspace?.current?.name ?? 'Workspace Alpha'}</span>
                    <span class="material-symbols-outlined text-[16px] text-on-surface-variant">unfold_more</span>
                </button>

                {#if isWorkspaceDropdownOpen}
                    <div class="absolute left-0 top-full mt-1.5 w-60 bg-surface-2 border-2 border-border-subtle rounded-md shadow-2xl z-50 py-1.5 overflow-hidden">
                        <div class="px-3 py-1.5 border-b border-border-subtle mb-1">
                            <span class="mono-label text-text-muted text-[10px]">Pilih Workspace</span>
                        </div>

                        {#if workspace?.list && workspace.list.length > 0}
                            <div class="max-h-48 overflow-y-auto">
                                {#each workspace.list as item (item.id)}
                                    <button
                                        type="button"
                                        onclick={() => switchWorkspace(item.id)}
                                        class="w-full text-left px-3 py-1.5 text-xs flex items-center justify-between hover:bg-surface-3 transition-colors {item.is_current ? 'text-brand-accent font-semibold bg-surface-3/50' : 'text-text-primary'}"
                                    >
                                        <span class="truncate">{item.name}</span>
                                        <span class="text-[10px] text-text-muted ml-2 shrink-0 capitalize">{item.type === 'personal' ? 'Personal' : 'Tim'}</span>
                                    </button>
                                {/each}
                            </div>
                        {:else}
                            <div class="px-3 py-2 text-xs text-text-muted">Belum ada workspace lain.</div>
                        {/if}

                        <div class="border-t border-border-subtle mt-1.5 pt-1.5 px-2">
                            <a
                                href="/onboarding"
                                class="flex items-center gap-2 px-2 py-1 text-xs text-brand-accent hover:bg-surface-3 rounded-md transition-colors"
                            >
                                <span class="material-symbols-outlined text-sm">add</span>
                                <span>Buat workspace baru</span>
                            </a>
                        </div>
                    </div>
                {/if}
            </div>
        </div>

        <!-- Global Search Bar -->
        <div class="flex-1 max-w-xl mx-6">
            <div class="relative flex items-center w-full">
                <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-[18px]">search</span>
                <input
                    bind:value={searchQuery}
                    type="text"
                    placeholder="Search task, project, or teammate..."
                    class="w-full bg-surface-2 border-2 border-border-strong rounded-md py-1 pl-9 pr-3 text-xs text-on-surface placeholder:text-text-muted focus:outline-none focus:border-brand transition-colors"
                />
            </div>
        </div>

        <!-- Right Utilities & Profile -->
        <div class="flex items-center gap-3">
            <button
                type="button"
                class="p-1 text-on-surface-variant hover:text-on-surface rounded-md transition-colors"
                title="Bantuan"
            >
                <span class="material-symbols-outlined text-[20px]">help_outline</span>
            </button>

            <!-- Profile Menu Dropdown -->
            <div id="profile-dropdown-container" class="relative">
                <button
                    type="button"
                    onclick={(e) => { e.stopPropagation(); isProfileDropdownOpen = !isProfileDropdownOpen; }}
                    class="flex items-center justify-center size-8 rounded-full bg-surface-3 border-2 border-border-subtle overflow-hidden hover:border-border-strong transition-colors cursor-pointer"
                >
                    <span class="text-xs font-semibold text-text-primary uppercase">
                        {user?.name ? user.name.slice(0, 2) : 'A'}
                    </span>
                </button>

                {#if isProfileDropdownOpen}
                    <div class="absolute right-0 top-full mt-1.5 w-52 bg-surface-2 border-2 border-border-subtle rounded-md shadow-2xl z-50 py-1.5 overflow-hidden">
                        <div class="px-3 py-2 border-b border-border-subtle">
                            <p class="text-xs font-semibold text-on-surface truncate">{user?.name ?? 'User'}</p>
                            <p class="text-[11px] text-text-muted truncate">{user?.email ?? ''}</p>
                        </div>
                        <div class="py-1">
                            <a
                                href="/settings/profile"
                                class="flex items-center gap-2 px-3 py-1.5 text-xs text-text-primary hover:bg-surface-3 transition-colors"
                            >
                                <span class="material-symbols-outlined text-sm text-text-muted">person</span>
                                <span>Pengaturan Profil</span>
                            </a>
                            <a
                                href="/settings/workspace"
                                class="flex items-center gap-2 px-3 py-1.5 text-xs text-text-primary hover:bg-surface-3 transition-colors"
                            >
                                <span class="material-symbols-outlined text-sm text-text-muted">settings</span>
                                <span>Pengaturan Workspace</span>
                            </a>
                            {#if workspace?.capabilities?.canManageMembers}
                                <a
                                    href="/settings/members"
                                    class="flex items-center gap-2 px-3 py-1.5 text-xs text-text-primary hover:bg-surface-3 transition-colors"
                                >
                                    <span class="material-symbols-outlined text-sm text-text-muted">group</span>
                                    <span>Anggota & Tim</span>
                                </a>
                            {/if}
                        </div>
                        <div class="border-t border-border-subtle pt-1">
                            <button
                                type="button"
                                onclick={handleLogout}
                                class="w-full text-left flex items-center gap-2 px-3 py-1.5 text-xs text-status-critical hover:bg-surface-3 transition-colors"
                            >
                                <span class="material-symbols-outlined text-sm">logout</span>
                                <span>Keluar</span>
                            </button>
                        </div>
                    </div>
                {/if}
            </div>
        </div>
    </header>

    <!-- Left Navigation Rail -->
    <aside class="fixed left-0 top-12 h-[calc(100vh-48px)] w-rail bg-surface-container-lowest border-r-2 border-border-subtle z-40 flex flex-col items-center py-3 gap-2">
        <nav class="flex flex-col gap-2 w-full items-center">
            {#each navItems as item (item.href)}
                {@const isActive = (item.href === '/' && page.url === '/') || (item.href !== '/' && page.url.startsWith(item.href))}
                <a
                    href={item.href}
                    class="p-2.5 rounded-md transition-all relative group flex items-center justify-center {isActive ? 'bg-primary-container text-on-primary-container border-l-4 border-primary' : 'text-on-surface-variant hover:bg-surface-3 hover:text-on-surface border-l-4 border-transparent'}"
                    title={item.label}
                    aria-label={item.label}
                >
                    <span class="material-symbols-outlined text-[20px]">{item.icon}</span>
                </a>
            {/each}
        </nav>
    </aside>

    <!-- Sub-Sidebar (Collapsible) -->
    {#if isSidebarOpen}
        <aside class="fixed left-rail top-12 h-[calc(100vh-48px)] w-sidebar bg-surface-container border-r-2 border-border-subtle z-30 overflow-y-auto px-4 py-5 flex flex-col gap-5 transition-all">
            <!-- Sidebar Header -->
            <div class="flex items-center justify-between">
                <span class="mono-label text-on-surface-variant uppercase tracking-widest text-[11px] font-semibold">Navigation</span>
                <button
                    type="button"
                    onclick={toggleSidebar}
                    class="text-on-surface-variant hover:text-on-surface p-1 rounded-md transition-colors"
                    title="Ciutkan Sidebar"
                >
                    <span class="material-symbols-outlined text-[18px]">keyboard_double_arrow_left</span>
                </button>
            </div>

            <!-- Projects Section -->
            <div class="space-y-2">
                <div class="text-xs font-semibold text-on-surface px-1">Projects</div>
                <div class="space-y-1">
                    {#each projects as proj (proj.name)}
                        <a
                            href={proj.href}
                            class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md hover:bg-surface-3 text-on-surface-variant hover:text-on-surface transition-colors text-xs"
                        >
                            <span class="size-2 rounded-full {proj.color}"></span>
                            <span class="truncate">{proj.name}</span>
                        </a>
                    {/each}
                </div>
            </div>

            <!-- Workspace Settings Shortcuts -->
            <div class="space-y-2">
                <div class="text-xs font-semibold text-on-surface px-1">Pengaturan</div>
                <div class="space-y-1">
                    <a
                        href="/settings/workspace"
                        class="flex items-center gap-2 px-2.5 py-1.5 rounded-md hover:bg-surface-3 text-xs {page.url.startsWith('/settings/workspace') ? 'bg-surface-3 text-brand-accent font-medium' : 'text-on-surface-variant hover:text-on-surface'} transition-colors"
                    >
                        <span class="material-symbols-outlined text-[16px]">tune</span>
                        <span>Workspace</span>
                    </a>
                    {#if workspace?.capabilities?.canManageMembers}
                        <a
                            href="/settings/members"
                            class="flex items-center gap-2 px-2.5 py-1.5 rounded-md hover:bg-surface-3 text-xs {page.url.startsWith('/settings/members') ? 'bg-surface-3 text-brand-accent font-medium' : 'text-on-surface-variant hover:text-on-surface'} transition-colors"
                        >
                            <span class="material-symbols-outlined text-[16px]">group</span>
                            <span>Anggota & Tim</span>
                        </a>
                    {/if}
                    <a
                        href="/settings/profile"
                        class="flex items-center gap-2 px-2.5 py-1.5 rounded-md hover:bg-surface-3 text-xs {page.url.startsWith('/settings/profile') ? 'bg-surface-3 text-brand-accent font-medium' : 'text-on-surface-variant hover:text-on-surface'} transition-colors"
                    >
                        <span class="material-symbols-outlined text-[16px]">manage_accounts</span>
                        <span>Profil Saya</span>
                    </a>
                </div>
            </div>

            <!-- Storage Widget -->
            <div class="mt-auto">
                <div class="bg-surface-2 p-3.5 border-2 border-border-subtle rounded-md">
                    <div class="text-[11px] text-on-surface-variant mb-1 font-medium">Storage</div>
                    <div class="h-1 w-full bg-surface-3 rounded-full mb-2 overflow-hidden">
                        <div class="h-full w-[64%] bg-brand-accent rounded-full"></div>
                    </div>
                    <div class="text-[11px] text-on-surface font-mono">64% of 10GB used</div>
                </div>
            </div>
        </aside>
    {:else}
        <!-- Floating Expand Button when Sidebar collapsed -->
        <button
            type="button"
            onclick={toggleSidebar}
            class="fixed left-16 top-14 z-30 p-1.5 bg-surface-2 border-2 border-border-subtle rounded-md text-on-surface-variant hover:text-on-surface hover:border-border-strong transition-colors"
            title="Buka Sidebar"
        >
            <span class="material-symbols-outlined text-[18px]">keyboard_double_arrow_right</span>
        </button>
    {/if}

    <!-- Main Content Area -->
    <div class="{isSidebarOpen ? 'pl-[296px]' : 'pl-rail'} transition-all min-h-screen flex flex-col pt-12">
        <main class="flex-1 bg-bg p-6 lg:p-8">
            {@render children()}
        </main>
    </div>
</div>
