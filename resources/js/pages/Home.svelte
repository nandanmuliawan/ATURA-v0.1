<script module lang="ts">
    import AppLayout from '@/layouts/AppLayout.svelte';

    export const layout = [AppLayout, { title: 'Hari Ini' }];
</script>

<script lang="ts">
    import { page } from '@inertiajs/svelte';
    import { onMount } from 'svelte';

    interface AuthUser {
        id: number;
        name: string;
        email: string;
        must_verify_email: boolean;
    }

    const user = $derived(page.props.auth?.user as AuthUser | null);

    // Dynamic Greeting based on current time
    let greeting = $state('Selamat Pagi');
    let formattedDate = $state('Rabu, 24 Oktober 2024 — Minggu ke-43');
    let sessionSeconds = $state(134); // starts at 02:14

    function getGreeting(hour: number): string {
        if (hour >= 4 && hour < 11) return 'Selamat Pagi';
        if (hour >= 11 && hour < 15) return 'Selamat Siang';
        if (hour >= 15 && hour < 18) return 'Selamat Sore';
        return 'Selamat Malam';
    }

    function getWeekNumber(d: Date): number {
        const date = new Date(Date.UTC(d.getFullYear(), d.getMonth(), d.getDate()));
        const dayNum = date.getUTCDay() || 7;
        date.setUTCDate(date.getUTCDate() + 4 - dayNum);
        const yearStart = new Date(Date.UTC(date.getUTCFullYear(), 0, 1));
        return Math.ceil((((date.getTime() - yearStart.getTime()) / 86400000) + 1) / 7);
    }

    function formatIndonesianDate(d: Date): string {
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        const dayName = days[d.getDay()];
        const day = d.getDate();
        const monthName = months[d.getMonth()];
        const year = d.getFullYear();
        const week = getWeekNumber(d);

        return `${dayName}, ${day} ${monthName} ${year} — Minggu ke-${week}`;
    }

    function formatTimer(totalSecs: number): string {
        const mins = Math.floor(totalSecs / 60);
        const secs = totalSecs % 60;
        return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    }

    onMount(() => {
        const now = new Date();
        greeting = getGreeting(now.getHours());
        formattedDate = formatIndonesianDate(now);

        const timerInterval = setInterval(() => {
            sessionSeconds += 1;
        }, 1000);

        return () => clearInterval(timerInterval);
    });
</script>

<div class="flex flex-col w-full gap-6">
    <!-- Header Page Section -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between border-b-2 border-border-subtle pb-4 gap-3">
        <div>
            <h1 class="text-2xl font-bold text-on-surface tracking-tight mb-1">
                {greeting}, {user?.name ? user.name.split(' ')[0] : 'Alex'}.
            </h1>
            <p class="text-xs text-on-surface-variant">
                {formattedDate}
            </p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 bg-surface-3 px-3 py-1.5 rounded-md border-2 border-border-subtle hover:border-border-strong transition-colors">
                <span class="size-2 rounded-full bg-status-active animate-pulse"></span>
                <span class="mono-label text-on-surface font-semibold text-[11px]">
                    SESI AKTIF: {formatTimer(sessionSeconds)}
                </span>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Section (Col Span 2) -->
        <div class="lg:col-span-2 flex flex-col gap-6">
            <!-- Fokus Utama Hari Ini -->
            <section class="flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">target</span>
                        <span>Fokus Utama Hari Ini</span>
                    </h2>
                    <button
                        type="button"
                        class="flex items-center gap-1.5 bg-transparent border-2 border-border-strong text-primary px-3 py-1 rounded-md hover:bg-surface-3 transition-colors text-xs font-semibold"
                    >
                        <span class="material-symbols-outlined text-sm">add</span>
                        <span>Tambah Fokus</span>
                    </button>
                </div>

                <!-- Focus Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Prio 1 Card -->
                    <div class="bg-surface-1 border-2 border-border-subtle rounded-md p-4 hover:border-border-strong transition-colors group cursor-pointer relative overflow-hidden flex flex-col h-full min-h-[140px]">
                        <div class="absolute top-0 left-0 w-1 h-full bg-brand-accent group-hover:w-2 transition-all"></div>
                        <div class="pl-2 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="mono-label text-brand-accent uppercase tracking-wider bg-brand/15 px-2 py-0.5 rounded-md text-[10px] font-semibold">
                                        Prio 1
                                    </span>
                                    <span class="material-symbols-outlined text-on-surface-variant text-sm group-hover:text-brand-accent transition-colors">
                                        open_in_new
                                    </span>
                                </div>
                                <h3 class="text-xs font-semibold text-on-surface line-clamp-2 leading-snug">
                                    Selesaikan Flow Checkout V2
                                </h3>
                            </div>
                            <div class="mt-4 flex items-center justify-between">
                                <div class="flex -space-x-1.5">
                                    <div class="size-6 rounded-md border-2 border-surface-1 bg-surface-3 flex items-center justify-center font-mono text-[9px] text-on-surface font-semibold overflow-hidden">
                                        <span class="bg-primary/20 size-full flex items-center justify-center text-primary">AL</span>
                                    </div>
                                    <div class="size-6 rounded-md border-2 border-surface-1 bg-surface-3 flex items-center justify-center font-mono text-[9px] text-on-surface-variant font-semibold overflow-hidden">
                                        <span class="bg-status-active/20 size-full flex items-center justify-center text-status-active">UX</span>
                                    </div>
                                </div>
                                <span class="text-[11px] text-on-surface-variant font-mono">Due 14:00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Prio 2 Card -->
                    <div class="bg-surface-1 border-2 border-border-subtle rounded-md p-4 hover:border-border-strong transition-colors group cursor-pointer relative overflow-hidden flex flex-col h-full min-h-[140px]">
                        <div class="absolute top-0 left-0 w-1 h-full bg-status-planning group-hover:w-2 transition-all"></div>
                        <div class="pl-2 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="mono-label text-on-surface-variant uppercase tracking-wider bg-surface-3 px-2 py-0.5 rounded-md text-[10px] font-semibold">
                                        Prio 2
                                    </span>
                                    <span class="material-symbols-outlined text-on-surface-variant text-sm group-hover:text-brand-accent transition-colors">
                                        open_in_new
                                    </span>
                                </div>
                                <h3 class="text-xs font-semibold text-on-surface line-clamp-2 leading-snug">
                                    Review PR Integrasi Payment Gateway
                                </h3>
                            </div>
                            <div class="mt-4 flex items-center justify-between">
                                <div class="flex -space-x-1.5">
                                    <div class="size-6 rounded-md border-2 border-surface-1 bg-surface-3 flex items-center justify-center font-mono text-[9px] text-on-surface-variant font-semibold">
                                        JW
                                    </div>
                                </div>
                                <span class="text-[11px] text-on-surface-variant font-mono">Due 16:00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Empty Focus Slot -->
                    <button
                        type="button"
                        class="bg-surface-1 border-2 border-border-subtle border-dashed rounded-md p-4 flex flex-col items-center justify-center text-center hover:border-brand-accent hover:bg-surface-2 transition-colors cursor-pointer min-h-[140px] gap-1.5 group"
                    >
                        <span class="material-symbols-outlined text-on-surface-variant text-2xl group-hover:text-brand-accent transition-colors">
                            add_circle
                        </span>
                        <span class="text-xs font-semibold text-on-surface-variant group-hover:text-on-surface">
                            Slot Fokus Kosong
                        </span>
                        <span class="text-[11px] text-text-muted">
                            Klik untuk mengisi
                        </span>
                    </button>
                </div>
            </section>

            <!-- Bottom 2-Grid (Sedang Dikerjakan & Terlambat) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 flex-1">
                <!-- Sedang Dikerjakan -->
                <section class="flex flex-col gap-3 bg-surface-container-lowest border-2 border-border-subtle rounded-md p-4">
                    <h3 class="text-xs font-semibold text-on-surface border-b-2 border-border-subtle pb-2 flex justify-between items-center">
                        <span>Sedang Dikerjakan</span>
                        <span class="bg-primary-container text-on-primary-container font-mono text-[10px] font-semibold px-2 py-0.5 rounded-md">
                            2
                        </span>
                    </h3>
                    <div class="flex flex-col gap-2">
                        <!-- Task Item 1 -->
                        <div class="flex items-start gap-3 p-2.5 hover:bg-surface-3 rounded-md transition-colors cursor-pointer group">
                            <div class="mt-0.5 text-status-active shrink-0">
                                <span class="material-symbols-outlined text-[18px]">sync</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold text-on-surface truncate">
                                    Migrasi Database Prod ke Cluster Baru
                                </p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[11px] text-on-surface-variant font-medium">DevOps</span>
                                    <span class="size-1 bg-border-strong rounded-full"></span>
                                    <span class="text-[11px] text-on-surface-variant font-mono">Progress: 45%</span>
                                </div>
                                <div class="h-1 w-full bg-surface-3 rounded-full mt-2 overflow-hidden">
                                    <div class="h-full bg-status-active w-[45%] rounded-full"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Task Item 2 -->
                        <div class="flex items-start gap-3 p-2.5 hover:bg-surface-3 rounded-md transition-colors cursor-pointer group">
                            <div class="mt-0.5 text-status-active shrink-0">
                                <span class="material-symbols-outlined text-[18px]">sync</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold text-on-surface truncate">
                                    Dokumentasi API Auth v3
                                </p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[11px] text-on-surface-variant font-medium">Backend</span>
                                    <span class="size-1 bg-border-strong rounded-full"></span>
                                    <span class="text-[11px] text-on-surface-variant font-mono">Progress: 80%</span>
                                </div>
                                <div class="h-1 w-full bg-surface-3 rounded-full mt-2 overflow-hidden">
                                    <div class="h-full bg-status-active w-[80%] rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Terlambat Card -->
                <section class="flex flex-col gap-3 bg-surface-container-lowest border-2 border-status-critical/30 rounded-md p-4 relative overflow-hidden">
                    <div class="absolute top-0 right-0 size-20 bg-status-critical/10 blur-xl rounded-full pointer-events-none"></div>
                    <h3 class="text-xs font-semibold text-on-surface border-b-2 border-border-subtle pb-2 flex justify-between items-center relative z-10">
                        <span>Terlambat</span>
                        <span class="bg-status-critical text-white font-mono text-[10px] font-semibold px-2 py-0.5 rounded-md">
                            1
                        </span>
                    </h3>
                    <div class="flex flex-col gap-2 relative z-10">
                        <div class="flex items-start gap-3 p-2.5 bg-surface-2 border-l-2 border-status-critical rounded-md cursor-pointer hover:bg-surface-3 transition-colors">
                            <div class="mt-0.5 text-status-critical shrink-0">
                                <span class="material-symbols-outlined text-[18px]">warning</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold text-status-critical truncate">
                                    Fix Bug #402: Memory Leak Dashboard
                                </p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[11px] text-on-surface-variant line-through font-mono">Kemarin, 17:00</span>
                                    <span class="text-[10px] text-status-critical bg-status-critical/10 px-1.5 py-0.5 rounded-md font-mono font-medium">
                                        Overdue 14h
                                    </span>
                                </div>
                            </div>
                            <button type="button" class="text-on-surface-variant hover:text-on-surface p-1 rounded-md transition-colors" title="Opsi">
                                <span class="material-symbols-outlined text-sm">more_vert</span>
                            </button>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <!-- Right Section: Milestone Terdekat -->
        <div class="flex flex-col gap-6">
            <section class="bg-surface-2 border-2 border-border-subtle rounded-md p-5 h-full flex flex-col">
                <h2 class="text-base font-semibold text-on-surface flex items-center gap-2 mb-4">
                    <span class="material-symbols-outlined text-status-paused text-[20px]">flag</span>
                    <span>Milestone Terdekat</span>
                </h2>

                <!-- Timeline List -->
                <div class="flex-1 flex flex-col gap-1">
                    <!-- Milestone 1: Selesai -->
                    <div class="relative pl-6 border-l-2 border-border-subtle pb-5">
                        <div class="absolute -left-[11px] top-0 size-5 bg-surface-1 border-2 border-status-completed rounded-full flex items-center justify-center">
                            <div class="size-2 bg-status-completed rounded-full"></div>
                        </div>
                        <div class="mono-label text-status-completed text-[11px] font-semibold mb-0.5">
                            SELESAI (H-2)
                        </div>
                        <div class="text-xs font-semibold text-on-surface">
                            Freeze Code Base v2.4
                        </div>
                        <div class="text-[11px] text-on-surface-variant mt-1 leading-normal">
                            Seluruh fitur utama telah di-merge ke main branch.
                        </div>
                    </div>

                    <!-- Milestone 2: Besok (Active) -->
                    <div class="relative pl-6 border-l-2 border-brand-accent pb-5">
                        <div class="absolute -left-[11px] top-0 size-5 bg-brand-accent border-2 border-surface-1 rounded-full flex items-center justify-center animate-pulse"></div>
                        <div class="mono-label text-brand-accent text-[11px] font-semibold mb-0.5">
                            BESOK (25 Okt)
                        </div>
                        <div class="text-xs font-semibold text-on-surface">
                            UAT Internal Session
                        </div>
                        <div class="text-[11px] text-on-surface-variant mt-1 leading-normal">
                            Sesi testing dengan tim QA dan Product Manager di staging environment.
                        </div>
                        <div class="mt-2.5 flex gap-2">
                            <span class="text-[10px] text-on-surface-variant bg-surface-3 px-2 py-0.5 border-2 border-border-subtle rounded-md font-mono">
                                14:00 - 16:00 WIB
                            </span>
                        </div>
                    </div>

                    <!-- Milestone 3: Jumat (Upcoming) -->
                    <div class="relative pl-6 border-l-2 border-transparent pb-2">
                        <div class="absolute -left-[11px] top-0 size-5 bg-surface-1 border-2 border-border-strong rounded-full flex items-center justify-center"></div>
                        <div class="mono-label text-on-surface-variant text-[11px] font-semibold mb-0.5">
                            Jumat (26 Okt)
                        </div>
                        <div class="text-xs font-semibold text-on-surface-variant">
                            Production Deployment
                        </div>
                        <div class="text-[11px] text-on-surface-variant mt-1 leading-normal">
                            Jendela maintenance terjadwal.
                        </div>
                    </div>
                </div>

                <!-- Milestone Footer -->
                <div class="mt-auto pt-4 border-t-2 border-border-subtle flex justify-between items-center">
                    <span class="text-[11px] text-on-surface-variant font-medium">Project: Internal Redesign</span>
                    <a href="/projects" class="mono-label text-brand-accent hover:underline text-[11px] font-semibold">
                        LIHAT TIMELINE →
                    </a>
                </div>
            </section>
        </div>
    </div>
</div>
