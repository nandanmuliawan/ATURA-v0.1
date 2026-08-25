<script lang="ts">
    import { router, useForm } from '@inertiajs/svelte';

    type Choice = 'personal' | 'team';

    let selected = $state<Choice>('personal');

    const form = useForm({
        choice: 'personal',
        name: '',
    });

    function selectOption(choice: Choice): void {
        selected = choice;
        form.choice = choice;
    }

    function submit(): void {
        form.choice = selected;
        form.post('/onboarding');
    }

    function logout(): void {
        router.post('/logout');
    }
</script>

<svelte:head>
    <title>Pilih Workspace — ATURA</title>
</svelte:head>

<div class="flex min-h-screen flex-col bg-bg text-text-primary">
    <!-- Top Header (Focused View) -->
    <header class="flex h-16 items-center justify-between border-b border-subtle bg-surface-0 px-6 sm:px-10">
        <button
            type="button"
            onclick={logout}
            class="flex items-center gap-2 text-sm font-medium text-text-muted transition-colors hover:text-text-primary focus:outline-none"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali</span>
        </button>

        <div class="flex items-center gap-3">
            <img src="/images/logo.png" alt="ATURA" class="h-6 object-contain drop-shadow" />
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex flex-1 flex-col items-center justify-center p-6 sm:p-12">
        <div class="flex w-full max-w-4xl flex-col gap-8">
            <!-- Welcome Header -->
            <div class="text-center sm:text-left">
                <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Pilih Workspace Anda</h1>
                <p class="mt-1 text-sm text-text-secondary sm:text-base">
                    Pilih cara terbaik untuk mulai bekerja dengan ATURA. Pengaturan ini dapat diubah nanti.
                </p>
            </div>

            <!-- Form Wrapper -->
            <form onsubmit={(e) => { e.preventDefault(); submit(); }} class="flex flex-col gap-8">
                <!-- Workspace Selection Cards -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Personal Workspace Option -->
                    <button
                        type="button"
                        onclick={() => selectOption('personal')}
                        aria-pressed={selected === 'personal'}
                        class="group flex flex-col rounded-xl border-2 p-5 text-left transition-all duration-200 cursor-pointer {selected === 'personal'
                            ? 'border-brand bg-surface-2 ring-1 ring-brand shadow-lg shadow-brand/10'
                            : 'border-subtle bg-surface-1 hover:border-strong hover:bg-surface-2'}"
                    >
                        <div class="mb-4 h-44 w-full overflow-hidden rounded-lg border border-subtle bg-surface-3 transition-colors group-hover:border-strong">
                            <img
                                src="/images/illustrations/personal.png"
                                alt="Personal Workspace Illustration"
                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                            />
                        </div>
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-bold text-white sm:text-lg">Personal Workspace</h3>
                            {#if selected === 'personal'}
                                <span class="flex size-5 items-center justify-center rounded-full bg-brand text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-3" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            {/if}
                        </div>
                        <p class="mt-1 text-xs sm:text-sm text-text-secondary">
                            Bekerja Sendiri. Fokus pada tugas pribadi dan navigasi yang disederhanakan.
                        </p>
                    </button>

                    <!-- Team Workspace Option -->
                    <button
                        type="button"
                        onclick={() => selectOption('team')}
                        aria-pressed={selected === 'team'}
                        class="group flex flex-col rounded-xl border-2 p-5 text-left transition-all duration-200 cursor-pointer {selected === 'team'
                            ? 'border-brand bg-surface-2 ring-1 ring-brand shadow-lg shadow-brand/10'
                            : 'border-subtle bg-surface-1 hover:border-strong hover:bg-surface-2'}"
                    >
                        <div class="mb-4 h-44 w-full overflow-hidden rounded-lg border border-subtle bg-surface-3 transition-colors group-hover:border-strong">
                            <img
                                src="/images/illustrations/team.png"
                                alt="Team Workspace Illustration"
                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                            />
                        </div>
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-bold text-white sm:text-lg">Team Workspace</h3>
                            {#if selected === 'team'}
                                <span class="flex size-5 items-center justify-center rounded-full bg-brand text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-3" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            {/if}
                        </div>
                        <p class="mt-1 text-xs sm:text-sm text-text-secondary">
                            Bekerja dengan Tim. Kolaborasi real-time, manajemen peran, dan delegasi tugas.
                        </p>
                    </button>
                </div>

                <!-- Dynamic Team Workspace Input Field -->
                {#if selected === 'team'}
                    <div class="rounded-xl border border-brand/40 bg-surface-1 p-6 transition-all animate-fadeIn">
                        <div class="mb-4 flex items-center gap-3">
                            <div class="flex size-8 items-center justify-center rounded bg-brand/20 text-brand-accent">
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-white">Detail Team Workspace</h4>
                                <p class="text-xs text-text-muted">Masukkan nama tim atau organisasi kerja Anda.</p>
                            </div>
                        </div>

                        <div>
                            <label class="mono-label mb-2 block text-text-muted" for="team-name">
                                NAMA WORKSPACE TIM <span class="text-status-critical">*</span>
                            </label>
                            <input
                                id="team-name"
                                type="text"
                                required
                                placeholder="Contoh: Tim Pemasaran Kreatif"
                                bind:value={form.name}
                                aria-invalid={form.errors.name ? 'true' : undefined}
                                class="h-11 w-full rounded-md border-2 bg-surface-2 px-3.5 text-sm text-text-primary placeholder:text-text-muted transition-colors {form.errors.name
                                    ? 'border-status-critical focus:border-status-critical'
                                    : 'border-strong focus:border-brand focus:outline-none'}"
                            />
                            {#if form.errors.name}
                                <p class="mt-1.5 text-xs text-status-critical">{form.errors.name}</p>
                            {/if}
                        </div>
                    </div>
                {/if}

                <!-- Footer Action -->
                <div class="flex flex-col items-center justify-between gap-4 border-t border-subtle pt-6 sm:flex-row">
                    <p class="text-xs text-text-muted sm:text-sm">
                        Butuh bantuan?
                        <button type="button" class="font-medium text-brand-accent hover:underline focus:outline-none">Pelajari lebih lanjut tentang Workspace</button>
                    </p>
                    <button
                        type="submit"
                        disabled={form.processing || (selected === 'team' && form.name.trim() === '')}
                        class="flex h-11 w-full items-center justify-center gap-2 rounded-md bg-brand px-8 font-semibold text-white shadow-lg shadow-brand/20 transition-all hover:brightness-125 disabled:pointer-events-none disabled:opacity-50 sm:w-auto"
                    >
                        <span>{form.processing ? 'Memproses...' : 'Buat Workspace'}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn {
        animation: fadeIn 0.25s ease-out forwards;
    }
</style>
