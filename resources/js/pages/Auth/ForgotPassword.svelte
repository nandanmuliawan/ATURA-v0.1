<script lang="ts">
    import { page, useForm } from '@inertiajs/svelte';

    const form = useForm({
        email: '',
    });
</script>

<svelte:head>
    <title>Lupa Kata Sandi — ATURA</title>
</svelte:head>

<div class="relative flex min-h-screen w-full flex-col items-center justify-center overflow-hidden bg-bg p-4 sm:p-6">
    <!-- Ambient background glows -->
    <div class="pointer-events-none absolute inset-0 -z-10 opacity-20">
        <div class="absolute -top-12 -right-12 size-96 rounded-full bg-brand/30 blur-[100px]"></div>
        <div class="absolute -bottom-12 -left-12 size-96 rounded-full bg-brand-accent/20 blur-[100px]"></div>
    </div>

    <div class="relative z-10 w-full max-w-[420px]">
        <!-- Card Container -->
        <div class="relative overflow-hidden rounded-xl border border-subtle bg-surface-2 p-6 sm:p-8 shadow-2xl">
            <!-- Top Accent Bar -->
            <div class="absolute top-0 left-0 h-1 w-full bg-brand"></div>

            <!-- Header Section -->
            <div class="mb-6 flex flex-col items-center text-center">
                <div class="mb-4">
                    <img src="/images/logo.png" alt="ATURA" class="h-9 object-contain drop-shadow" />
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-text-primary">Lupa Kata Sandi</h1>
                <p class="mt-1 text-sm text-text-muted">Masukkan email untuk mendapatkan tautan pemulihan</p>
            </div>

            {#if page.props.flash?.status === 'reset-link-sent'}
                <div class="mb-5 rounded-md border border-status-completed/40 bg-status-completed/10 px-4 py-2.5 text-xs text-status-completed">
                    Tautan atur ulang kata sandi telah dikirimkan ke email Anda.
                </div>
            {/if}

            <form
                class="flex flex-col gap-5"
                onsubmit={(e) => {
                    e.preventDefault();
                    form.post('/forgot-password');
                }}
            >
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
                        class="h-11 w-full rounded-md border-2 bg-surface-3 px-3 text-sm text-text-primary placeholder:text-text-muted transition-colors {form.errors.email
                            ? 'border-status-critical focus:border-status-critical'
                            : 'border-subtle focus:border-brand focus:outline-none'}"
                    />
                    {#if form.errors.email}
                        <p class="mt-1 text-xs text-status-critical">{form.errors.email}</p>
                    {/if}
                </div>

                <button
                    type="submit"
                    disabled={form.processing}
                    class="mt-1 flex h-11 w-full items-center justify-center gap-2 rounded-md bg-brand font-semibold text-white shadow transition-all hover:brightness-125 disabled:pointer-events-none disabled:opacity-50"
                >
                    <span>{form.processing ? 'Mengirim...' : 'Kirim Tautan Atur Ulang'}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>

            <!-- Footer -->
            <div class="mt-6 text-center text-xs text-text-muted">
                Kembali ke
                <a href="/login" class="ml-1 font-semibold text-brand-accent hover:underline">Halaman Masuk</a>
            </div>
        </div>
    </div>
</div>
