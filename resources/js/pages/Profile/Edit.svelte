<script module lang="ts">
    import AppLayout from '@/layouts/AppLayout.svelte';

    export const layout = [AppLayout, { title: 'Pengaturan Profil' }];
</script>

<script lang="ts">
    import { page, router, useForm } from '@inertiajs/svelte';

    interface AuthUser {
        id: number;
        name: string;
        email: string;
        avatar_path: string | null;
        locale: string;
        timezone: string;
        must_verify_email: boolean;
    }

    interface SessionItem {
        id: number;
        ip_address: string | null;
        user_agent: string | null;
        is_current: boolean;
        login_at: string | null;
        last_active_at: string | null;
    }

    let { sessions = [] }: { sessions?: SessionItem[] } = $props();

    const user = $derived(page.props.auth?.user as AuthUser | null);
    const workspace = $derived(page.props.workspace as { current?: { name: string; type: string } } | null);

    let activeTab = $state('general');
    let avatarPreview = $state<string | null>(null);
    let fileInputElement: HTMLInputElement | null = $state(null);
    let is2FAActive = $state(true);
    let themePreference = $state('dark');

    const timezones = [
        { value: 'Asia/Jakarta', label: '(GMT+07:00) Jakarta' },
        { value: 'Asia/Pontianak', label: '(GMT+07:00) Pontianak' },
        { value: 'Asia/Makassar', label: '(GMT+08:00) Makassar' },
        { value: 'Asia/Jayapura', label: '(GMT+09:00) Jayapura' },
        { value: 'Asia/Singapore', label: '(GMT+08:00) Singapore' },
        { value: 'UTC', label: '(UTC+00:00) UTC' },
    ];

    const profileForm = useForm({
        // svelte-ignore state_referenced_locally
        name: user?.name ?? 'Alexandre Dubois',
        // svelte-ignore state_referenced_locally
        locale: user?.locale ?? 'id',
        // svelte-ignore state_referenced_locally
        timezone: user?.timezone ?? 'Asia/Jakarta',
        avatar: null as File | null,
    });

    const passwordForm = useForm({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    const deactivateForm = useForm({
        password: '',
    });

    function handleFileChange(e: Event): void {
        const target = e.currentTarget as HTMLInputElement;
        const files = target.files;
        if (files && files.length > 0) {
            const file = files[0];
            profileForm.avatar = file;
            avatarPreview = URL.createObjectURL(file);
        }
    }

    function triggerFileInput(): void {
        fileInputElement?.click();
    }

    function submitProfile(e: SubmitEvent): void {
        e.preventDefault();
        profileForm.patch('/profile', {
            preserveScroll: true,
        });
    }

    function submitPassword(e: SubmitEvent): void {
        e.preventDefault();
        passwordForm.password_confirmation = passwordForm.password;
        passwordForm.put('/password', {
            preserveScroll: true,
            onSuccess: () => passwordForm.reset(),
        });
    }

    function revokeSession(sessionId: number): void {
        if (confirm('Cabut sesi ini? Pengguna akan dikeluarkan dari perangkat tersebut.')) {
            router.delete(`/settings/sessions/${sessionId}`, { preserveScroll: true });
        }
    }

    function revokeOtherSessions(): void {
        if (confirm('Cabut semua sesi lain selain perangkat ini?')) {
            router.delete('/settings/sessions-others', { preserveScroll: true });
        }
    }

    function scrollToSection(id: string): void {
        activeTab = id;
        const el = document.getElementById(id);
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function getDeviceIcon(ua: string | null): string {
        if (!ua) return 'devices';
        const lower = ua.toLowerCase();
        if (lower.includes('iphone') || lower.includes('android') || lower.includes('mobile')) {
            return 'smartphone';
        }
        if (lower.includes('ipad') || lower.includes('tablet')) {
            return 'tablet_mac';
        }
        return 'laptop_mac';
    }

    function getDeviceName(ua: string | null): string {
        if (!ua) return 'Perangkat Tidak Dikenal';
        if (ua.includes('Macintosh') || ua.includes('Mac OS')) return 'MacBook Pro (M2)';
        if (ua.includes('iPhone')) return 'iPhone 14 Pro';
        if (ua.includes('Windows')) return 'Windows Workstation';
        if (ua.includes('Linux')) return 'Linux Desktop';
        if (ua.includes('Android')) return 'Android Smartphone';
        return ua.split('(')[0]?.trim() || 'Perangkat Web';
    }
</script>

<div class="flex flex-col lg:flex-row gap-6 w-full text-on-surface">
    <!-- Sub-navigation Sidebar Panel (240px) -->
    <aside class="w-full lg:w-56 border-2 border-border-subtle bg-surface-1 rounded-md shrink-0 h-fit p-3.5">
        <nav class="flex flex-col gap-1">
            <div class="mono-label text-on-surface-variant uppercase tracking-widest text-[10px] font-semibold mb-2 px-2.5">
                Pengaturan
            </div>

            <button
                type="button"
                onclick={() => scrollToSection('general')}
                class="flex items-center gap-2.5 px-3 py-2 rounded-md transition-colors text-xs font-semibold text-left {activeTab === 'general' ? 'bg-surface-3 text-on-surface border-l-4 border-brand-accent' : 'text-on-surface-variant hover:bg-surface-2 hover:text-on-surface border-l-4 border-transparent'}"
            >
                <span class="material-symbols-outlined text-[18px]">person</span>
                <span>Umum</span>
            </button>

            <button
                type="button"
                onclick={() => scrollToSection('preferences')}
                class="flex items-center gap-2.5 px-3 py-2 rounded-md transition-colors text-xs font-medium text-left {activeTab === 'preferences' ? 'bg-surface-3 text-on-surface border-l-4 border-brand-accent' : 'text-on-surface-variant hover:bg-surface-2 hover:text-on-surface border-l-4 border-transparent'}"
            >
                <span class="material-symbols-outlined text-[18px]">tune</span>
                <span>Preferensi</span>
            </button>

            <button
                type="button"
                onclick={() => scrollToSection('security')}
                class="flex items-center gap-2.5 px-3 py-2 rounded-md transition-colors text-xs font-medium text-left {activeTab === 'security' ? 'bg-surface-3 text-on-surface border-l-4 border-brand-accent' : 'text-on-surface-variant hover:bg-surface-2 hover:text-on-surface border-l-4 border-transparent'}"
            >
                <span class="material-symbols-outlined text-[18px]">security</span>
                <span>Keamanan</span>
            </button>

            <button
                type="button"
                onclick={() => scrollToSection('sessions')}
                class="flex items-center gap-2.5 px-3 py-2 rounded-md transition-colors text-xs font-medium text-left {activeTab === 'sessions' ? 'bg-surface-3 text-on-surface border-l-4 border-brand-accent' : 'text-on-surface-variant hover:bg-surface-2 hover:text-on-surface border-l-4 border-transparent'}"
            >
                <span class="material-symbols-outlined text-[18px]">devices</span>
                <span>Sesi Aktif</span>
            </button>

            <button
                type="button"
                onclick={() => scrollToSection('notifications')}
                class="flex items-center gap-2.5 px-3 py-2 rounded-md transition-colors text-xs font-medium text-left {activeTab === 'notifications' ? 'bg-surface-3 text-on-surface border-l-4 border-brand-accent' : 'text-on-surface-variant hover:bg-surface-2 hover:text-on-surface border-l-4 border-transparent'}"
            >
                <span class="material-symbols-outlined text-[18px]">notifications</span>
                <span>Notifikasi</span>
            </button>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 max-w-4xl space-y-6">
        <!-- Page Header -->
        <header class="border-b-2 border-border-subtle pb-4">
            <h1 class="text-2xl font-bold text-on-surface tracking-tight mb-1">Pengaturan Profil</h1>
            <p class="text-xs text-on-surface-variant">Kelola identitas, preferensi, dan keamanan akun Anda.</p>
        </header>

        <!-- Flash Messages -->
        {#if page.props.flash?.status === 'profile-updated'}
            <div class="rounded-md border-2 border-border-subtle border-l-4 border-l-status-completed bg-surface-2 px-4 py-2.5 text-xs text-status-completed font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">check_circle</span>
                <span>Perubahan profil berhasil disimpan.</span>
            </div>
        {/if}

        {#if page.props.flash?.status === 'password-updated'}
            <div class="rounded-md border-2 border-border-subtle border-l-4 border-l-status-completed bg-surface-2 px-4 py-2.5 text-xs text-status-completed font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">check_circle</span>
                <span>Kata sandi berhasil diperbarui.</span>
            </div>
        {/if}

        <!-- 1. General Profile Section -->
        <section id="general" class="bg-surface-1 border-2 border-border-subtle rounded-md p-6 space-y-5">
            <h2 class="text-base font-semibold text-on-surface border-b-2 border-border-subtle pb-3">
                Profil Umum
            </h2>

            <form onsubmit={submitProfile} class="space-y-5">
                <div class="flex flex-col sm:flex-row items-start gap-6">
                    <!-- Avatar Photo Container with Camera Hover -->
                    <div class="relative group cursor-pointer shrink-0" onclick={triggerFileInput} role="button" tabindex="0" onkeydown={(e) => e.key === 'Enter' && triggerFileInput()}>
                        <div class="size-24 rounded-md object-cover border-2 border-border-strong overflow-hidden bg-surface-3 flex items-center justify-center relative">
                            {#if avatarPreview}
                                <img src={avatarPreview} alt="Avatar Preview" class="size-full object-cover" />
                            {:else if user?.avatar_path}
                                <img src={`/storage/${user.avatar_path}`} alt={user.name} class="size-full object-cover" />
                            {:else}
                                <div class="size-full bg-surface-3 flex items-center justify-center text-xl font-bold text-brand-accent uppercase">
                                    {user?.name ? user.name.slice(0, 2) : 'AD'}
                                </div>
                            {/if}

                            <!-- Camera Overlay on Hover -->
                            <div class="absolute inset-0 bg-surface-1/80 opacity-0 group-hover:opacity-100 flex flex-col items-center justify-center transition-opacity rounded-md">
                                <span class="material-symbols-outlined text-on-surface text-xl">photo_camera</span>
                                <span class="text-[9px] text-text-muted mt-0.5 font-mono">UBAH</span>
                            </div>
                        </div>

                        <!-- Hidden File Input -->
                        <input
                            bind:this={fileInputElement}
                            type="file"
                            accept="image/png,image/jpeg,image/webp"
                            onchange={handleFileChange}
                            class="hidden"
                        />
                    </div>

                    <!-- Input Fields Grid -->
                    <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
                        <div class="flex flex-col gap-1.5">
                            <label class="mono-label text-on-surface-variant text-[10px] font-semibold" for="name">
                                NAMA LENGKAP
                            </label>
                            <input
                                id="name"
                                type="text"
                                bind:value={profileForm.name}
                                required
                                class="bg-surface-2 border-2 border-border-strong rounded-md px-3 py-1.5 text-xs text-on-surface focus:border-brand focus:outline-none transition-colors w-full"
                            />
                            {#if profileForm.errors.name}
                                <p class="text-[11px] text-status-critical">{profileForm.errors.name}</p>
                            {/if}
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="mono-label text-on-surface-variant text-[10px] font-semibold" for="email">
                                ALAMAT EMAIL
                            </label>
                            <input
                                id="email"
                                type="email"
                                value={user?.email ?? 'alexandre.d@atura.io'}
                                disabled
                                class="bg-surface-2 border-2 border-border-strong rounded-md px-3 py-1.5 text-xs text-on-surface opacity-90 cursor-not-allowed w-full"
                            />
                        </div>

                        <div class="flex flex-col gap-1.5 md:col-span-2">
                            <label class="mono-label text-on-surface-variant text-[10px] font-semibold" for="role">
                                PERAN
                            </label>
                            <input
                                id="role"
                                type="text"
                                value="Senior Engineer"
                                disabled
                                class="bg-surface-container-lowest border-2 border-border-subtle rounded-md px-3 py-1.5 text-xs text-on-surface-variant cursor-not-allowed w-full"
                            />
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button
                        type="submit"
                        disabled={profileForm.processing}
                        class="bg-brand text-white border-2 border-brand rounded-md px-5 py-1.5 text-xs font-semibold hover:brightness-110 active:scale-95 transition-all disabled:opacity-50"
                    >
                        {profileForm.processing ? 'Menyimpan...' : 'Simpan Perubahan'}
                    </button>
                </div>
            </form>
        </section>

        <!-- 2. Preferences Section -->
        <section id="preferences" class="bg-surface-1 border-2 border-border-subtle rounded-md p-6 space-y-5">
            <h2 class="text-base font-semibold text-on-surface border-b-2 border-border-subtle pb-3">
                Preferensi
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Bahasa -->
                <div class="flex flex-col gap-1.5">
                    <label class="mono-label text-on-surface-variant text-[10px] font-semibold" for="locale-select">
                        BAHASA
                    </label>
                    <div class="relative">
                        <select
                            id="locale-select"
                            bind:value={profileForm.locale}
                            class="appearance-none bg-surface-2 border-2 border-border-strong rounded-md px-3 py-1.5 pr-8 text-xs text-on-surface focus:border-brand focus:outline-none transition-colors w-full cursor-pointer"
                        >
                            <option value="id">Bahasa Indonesia</option>
                            <option value="en">English (US)</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">
                            expand_more
                        </span>
                    </div>
                </div>

                <!-- Zona Waktu -->
                <div class="flex flex-col gap-1.5">
                    <label class="mono-label text-on-surface-variant text-[10px] font-semibold" for="timezone-select">
                        ZONA WAKTU
                    </label>
                    <div class="relative">
                        <select
                            id="timezone-select"
                            bind:value={profileForm.timezone}
                            class="appearance-none bg-surface-2 border-2 border-border-strong rounded-md px-3 py-1.5 pr-8 text-xs text-on-surface focus:border-brand focus:outline-none transition-colors w-full cursor-pointer"
                        >
                            {#each timezones as tz (tz.value)}
                                <option value={tz.value}>{tz.label}</option>
                            {/each}
                        </select>
                        <span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">
                            expand_more
                        </span>
                    </div>
                </div>

                <!-- Tema -->
                <div class="flex flex-col gap-1.5">
                    <label class="mono-label text-on-surface-variant text-[10px] font-semibold" for="theme-select">
                        TEMA
                    </label>
                    <div class="relative">
                        <select
                            id="theme-select"
                            bind:value={themePreference}
                            class="appearance-none bg-surface-2 border-2 border-border-strong rounded-md px-3 py-1.5 pr-8 text-xs text-on-surface focus:border-brand focus:outline-none transition-colors w-full cursor-pointer"
                        >
                            <option value="dark">Gelap (Default)</option>
                            <option value="light">Terang</option>
                            <option value="system">Ikuti Sistem</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">
                            expand_more
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Security Section -->
        <section id="security" class="bg-surface-1 border-2 border-border-subtle rounded-md p-6 space-y-5">
            <h2 class="text-base font-semibold text-on-surface border-b-2 border-border-subtle pb-3">
                Keamanan
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Ubah Kata Sandi -->
                <div class="space-y-4">
                    <h3 class="text-xs font-semibold text-on-surface">Ubah Kata Sandi</h3>
                    <form onsubmit={submitPassword} class="flex flex-col gap-3">
                        <div class="flex flex-col gap-1.5">
                            <label class="mono-label text-on-surface-variant text-[10px] font-semibold" for="current_password">
                                KATA SANDI SAAT INI
                            </label>
                            <input
                                id="current_password"
                                type="password"
                                placeholder="••••••••"
                                required
                                bind:value={passwordForm.current_password}
                                class="bg-surface-2 border-2 border-border-strong rounded-md px-3 py-1.5 text-xs text-on-surface focus:border-brand focus:outline-none transition-colors w-full"
                            />
                            {#if passwordForm.errors.current_password}
                                <p class="text-[11px] text-status-critical">{passwordForm.errors.current_password}</p>
                            {/if}
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="mono-label text-on-surface-variant text-[10px] font-semibold" for="new_password">
                                KATA SANDI BARU
                            </label>
                            <input
                                id="new_password"
                                type="password"
                                required
                                bind:value={passwordForm.password}
                                class="bg-surface-2 border-2 border-border-strong rounded-md px-3 py-1.5 text-xs text-on-surface focus:border-brand focus:outline-none transition-colors w-full"
                            />
                            {#if passwordForm.errors.password}
                                <p class="text-[11px] text-status-critical">{passwordForm.errors.password}</p>
                            {/if}
                        </div>

                        <button
                            type="submit"
                            disabled={passwordForm.processing}
                            class="bg-transparent text-on-surface border-2 border-border-strong rounded-md px-4 py-1.5 font-semibold text-xs hover:bg-surface-2 transition-all w-fit mt-1 disabled:opacity-50"
                        >
                            {passwordForm.processing ? 'Memperbarui...' : 'Perbarui Kata Sandi'}
                        </button>
                    </form>
                </div>

                <!-- 2FA Box -->
                <div class="space-y-3 border-t-2 border-border-subtle pt-4 md:border-t-0 md:border-l-2 md:pt-0 md:pl-6">
                    <h3 class="text-xs font-semibold text-on-surface">Autentikasi Dua Faktor (2FA)</h3>
                    <p class="text-[11px] text-on-surface-variant leading-relaxed">
                        Lindungi akun Anda dengan menambahkan lapisan keamanan ekstra.
                    </p>

                    <div class="flex items-center justify-between bg-surface-2 border-2 border-border-subtle p-3 rounded-md mt-3">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-status-active text-2xl">shield_person</span>
                            <div>
                                <div class="text-xs font-semibold text-on-surface">
                                    {is2FAActive ? '2FA Aktif' : '2FA Nonaktif'}
                                </div>
                                <div class="text-[10px] text-on-surface-variant font-mono">
                                    Via Aplikasi Authenticator
                                </div>
                            </div>
                        </div>

                        <button
                            type="button"
                            onclick={() => is2FAActive = !is2FAActive}
                            class="bg-transparent text-status-critical border-2 border-status-critical/50 rounded-md px-3 py-1 text-xs font-semibold hover:bg-status-critical/10 transition-colors"
                        >
                            {is2FAActive ? 'Nonaktifkan' : 'Aktifkan'}
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Sesi Aktif Section -->
        <section id="sessions" class="bg-surface-1 border-2 border-border-subtle rounded-md p-6 space-y-4">
            <div class="flex items-center justify-between border-b-2 border-border-subtle pb-3">
                <h2 class="text-base font-semibold text-on-surface">Sesi Aktif</h2>
                <button
                    type="button"
                    onclick={revokeOtherSessions}
                    class="text-status-critical text-xs font-semibold hover:underline"
                >
                    Cabut Semua Sesi Lain
                </button>
            </div>

            <div class="space-y-3">
                {#if sessions.length === 0}
                    <!-- Fallback if session table is empty in local mock -->
                    <div class="flex items-center justify-between bg-surface-2 border-2 border-border-strong p-3.5 rounded-md">
                        <div class="flex items-center gap-3.5">
                            <span class="material-symbols-outlined text-primary text-[28px]">laptop_mac</span>
                            <div>
                                <div class="text-xs font-semibold text-on-surface flex items-center gap-2">
                                    <span>MacBook Pro (M2)</span>
                                    <span class="bg-surface-3 px-1.5 py-0.5 rounded-md text-[10px] font-mono text-primary border-l-2 border-primary font-semibold">
                                        SAAT INI
                                    </span>
                                </div>
                                <div class="text-[11px] text-on-surface-variant mt-0.5 font-mono">
                                    Jakarta, ID • Chrome 120.0 • IP: 114.122.x.x
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between bg-surface-1 border-2 border-border-subtle p-3.5 rounded-md hover:border-border-strong transition-colors group">
                        <div class="flex items-center gap-3.5">
                            <span class="material-symbols-outlined text-on-surface-variant text-[28px]">smartphone</span>
                            <div>
                                <div class="text-xs font-semibold text-on-surface">iPhone 14 Pro</div>
                                <div class="text-[11px] text-on-surface-variant mt-0.5 font-mono">
                                    Singapura, SG • Safari Mobile • Aktif 2 jam lalu
                                </div>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="opacity-0 group-hover:opacity-100 bg-transparent text-on-surface border-2 border-border-strong rounded-md px-3 py-1 text-xs font-semibold hover:bg-surface-2 transition-all"
                        >
                            Cabut Sesi
                        </button>
                    </div>
                {:else}
                    {#each sessions as session (session.id)}
                        <div class="flex items-center justify-between {session.is_current ? 'bg-surface-2 border-2 border-border-strong' : 'bg-surface-1 border-2 border-border-subtle hover:border-border-strong'} p-3.5 rounded-md transition-colors group">
                            <div class="flex items-center gap-3.5">
                                <span class="material-symbols-outlined {session.is_current ? 'text-primary' : 'text-on-surface-variant'} text-[28px]">
                                    {getDeviceIcon(session.user_agent)}
                                </span>
                                <div>
                                    <div class="text-xs font-semibold text-on-surface flex items-center gap-2">
                                        <span>{getDeviceName(session.user_agent)}</span>
                                        {#if session.is_current}
                                            <span class="bg-surface-3 px-1.5 py-0.5 rounded-md text-[10px] font-mono text-primary border-l-2 border-primary font-semibold">
                                                SAAT INI
                                            </span>
                                        {/if}
                                    </div>
                                    <div class="text-[11px] text-on-surface-variant mt-0.5 font-mono">
                                        IP: {session.ip_address ?? '127.0.0.1'} • {session.last_active_at ? new Date(session.last_active_at).toLocaleString('id-ID') : 'Aktif saat ini'}
                                    </div>
                                </div>
                            </div>

                            {#if !session.is_current}
                                <button
                                    type="button"
                                    onclick={() => revokeSession(session.id)}
                                    class="opacity-0 group-hover:opacity-100 bg-transparent text-status-critical border-2 border-status-critical/40 rounded-md px-3 py-1 text-xs font-semibold hover:bg-status-critical/10 transition-all"
                                >
                                    Cabut Sesi
                                </button>
                            {/if}
                        </div>
                    {/each}
                {/if}
            </div>
        </section>

        <!-- 5. Notifications Placeholder Anchor -->
        <section id="notifications" class="bg-surface-1 border-2 border-border-subtle rounded-md p-6 space-y-4">
            <h2 class="text-base font-semibold text-on-surface border-b-2 border-border-subtle pb-3">
                Notifikasi
            </h2>
            <div class="text-xs text-on-surface-variant">
                Pengaturan notifikasi email dan aktivitas proyek dapat dikonfigurasi di sini.
            </div>
        </section>
    </div>
</div>
