<script lang="ts">
    import { useForm } from '@inertiajs/svelte';

    const form = useForm({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
    });

    let acceptedTerms = $state(false);
</script>

<svelte:head>
    <title>Daftar Akun Baru — ATURA</title>
</svelte:head>

<div class="relative flex min-h-screen w-full flex-col items-center justify-center overflow-hidden bg-bg p-4 sm:p-6">
    <!-- Ambient background glows -->
    <div class="pointer-events-none absolute inset-0 -z-10 opacity-20">
        <div class="absolute -top-12 -right-12 size-96 rounded-full bg-brand/30 blur-[100px]"></div>
        <div class="absolute -bottom-12 -left-12 size-96 rounded-full bg-brand-accent/20 blur-[100px]"></div>
    </div>

    <div class="relative z-10 w-full max-w-[460px]">
        <!-- Card Container -->
        <div class="relative overflow-hidden rounded-xl border border-subtle bg-surface-2 p-6 sm:p-8 shadow-2xl">
            <!-- Top Accent Bar -->
            <div class="absolute top-0 left-0 h-1 w-full bg-brand"></div>

            <!-- Header Section -->
            <div class="mb-6 flex flex-col items-center text-center">
                <div class="mb-4">
                    <img src="/images/logo.png" alt="ATURA" class="h-9 object-contain drop-shadow" />
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-text-primary">Buat Akun Baru</h1>
                <p class="mt-1 text-sm text-text-muted">Mulai atur alur kerja Anda dengan presisi</p>
            </div>

            <!-- Register Form -->
            <form
                class="flex flex-col gap-4"
                onsubmit={(e) => {
                    e.preventDefault();
                    form.post('/register');
                }}
            >
                <div>
                    <label class="mono-label mb-1.5 block text-text-muted" for="name">Nama Lengkap</label>
                    <input
                        id="name"
                        type="text"
                        required
                        autocomplete="name"
                        placeholder="John Doe"
                        bind:value={form.name}
                        aria-invalid={form.errors.name ? 'true' : undefined}
                        class="h-10 w-full rounded-md border-2 bg-surface-3 px-3 text-sm text-text-primary placeholder:text-text-muted transition-colors {form.errors.name
                            ? 'border-status-critical focus:border-status-critical'
                            : 'border-subtle focus:border-brand focus:outline-none'}"
                    />
                    {#if form.errors.name}
                        <p class="mt-1 text-xs text-status-critical">{form.errors.name}</p>
                    {/if}
                </div>

                <div>
                    <label class="mono-label mb-1.5 block text-text-muted" for="email">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        required
                        autocomplete="username"
                        placeholder="nama@perusahaan.com"
                        bind:value={form.email}
                        aria-invalid={form.errors.email ? 'true' : undefined}
                        class="h-10 w-full rounded-md border-2 bg-surface-3 px-3 text-sm text-text-primary placeholder:text-text-muted transition-colors {form.errors.email
                            ? 'border-status-critical focus:border-status-critical'
                            : 'border-subtle focus:border-brand focus:outline-none'}"
                    />
                    {#if form.errors.email}
                        <p class="mt-1 text-xs text-status-critical">{form.errors.email}</p>
                    {/if}
                </div>

                <div>
                    <label class="mono-label mb-1.5 block text-text-muted" for="password">Kata Sandi</label>
                    <input
                        id="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                        bind:value={form.password}
                        aria-invalid={form.errors.password ? 'true' : undefined}
                        class="h-10 w-full rounded-md border-2 bg-surface-3 px-3 text-sm text-text-primary placeholder:text-text-muted transition-colors {form.errors.password
                            ? 'border-status-critical focus:border-status-critical'
                            : 'border-subtle focus:border-brand focus:outline-none'}"
                    />
                    {#if form.errors.password}
                        <p class="mt-1 text-xs text-status-critical">{form.errors.password}</p>
                    {:else}
                        <p class="mt-1 text-[11px] text-text-muted">Minimal 8 karakter, kombinasi huruf dan angka.</p>
                    {/if}
                </div>

                <div>
                    <label class="mono-label mb-1.5 block text-text-muted" for="password_confirmation">Ulangi Kata Sandi</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                        bind:value={form.password_confirmation}
                        class="h-10 w-full rounded-md border-2 border-subtle bg-surface-3 px-3 text-sm text-text-primary placeholder:text-text-muted focus:border-brand focus:outline-none"
                    />
                </div>

                <label class="flex min-h-6 cursor-pointer items-start gap-2 text-xs text-text-secondary">
                    <input
                        type="checkbox"
                        bind:checked={acceptedTerms}
                        class="mt-0.5 size-4 rounded appearance-none border-2 border-strong bg-surface-3 checked:border-brand checked:bg-brand"
                    />
                    <span>Saya setuju dengan ketentuan penggunaan dan privasi ATURA.</span>
                </label>

                <button
                    type="submit"
                    disabled={form.processing || !acceptedTerms}
                    class="mt-2 flex h-11 w-full items-center justify-center gap-2 rounded-md bg-brand font-semibold text-white shadow transition-all hover:brightness-125 disabled:pointer-events-none disabled:opacity-50"
                >
                    <span>{form.processing ? 'Memproses...' : 'Daftar Sekarang'}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>

            <!-- Footer -->
            <div class="mt-6 text-center text-xs text-text-muted">
                Sudah punya akun?
                <a href="/login" class="ml-1 font-semibold text-brand-accent hover:underline">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>
