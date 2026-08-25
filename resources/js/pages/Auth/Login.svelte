<script lang="ts">
    import { page, useForm } from '@inertiajs/svelte';

    const form = useForm({
        email: '',
        password: '',
        remember: false,
    });

    let showPassword = $state(false);

    function togglePassword(): void {
        showPassword = !showPassword;
    }
</script>

<svelte:head>
    <title>Masuk — ATURA</title>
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
            <div class="mb-8 flex flex-col items-center text-center">
                <div class="mb-4">
                    <img src="/images/logo.png" alt="ATURA" class="h-9 object-contain drop-shadow" />
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-text-primary">Welcome Back</h1>
                <p class="mt-1 text-sm text-text-muted">Sign in to your ATURA workspace</p>
            </div>

            <!-- Flash status if any -->
            {#if page.props.flash?.status}
                <div class="mb-6 rounded-md border border-status-completed/40 bg-status-completed/10 px-4 py-2.5 text-xs text-status-completed">
                    {page.props.flash.status}
                </div>
            {/if}

            <!-- Login Form -->
            <form
                class="flex flex-col gap-5"
                onsubmit={(e) => {
                    e.preventDefault();
                    form.post('/login');
                }}
            >
                <!-- Email Input -->
                <div class="flex flex-col gap-1.5">
                    <label class="mono-label text-text-muted" for="email">Email Address</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-text-muted">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <input
                            id="email"
                            type="email"
                            required
                            autocomplete="username"
                            placeholder="name@company.com"
                            bind:value={form.email}
                            aria-invalid={form.errors.email ? 'true' : undefined}
                            class="h-11 w-full rounded-md border-2 bg-surface-3 pl-10 pr-3 text-sm text-text-primary placeholder:text-text-muted transition-colors {form.errors.email
                                ? 'border-status-critical focus:border-status-critical'
                                : 'border-subtle focus:border-brand focus:outline-none'}"
                        />
                    </div>
                    {#if form.errors.email}
                        <p class="mt-1 text-xs text-status-critical">{form.errors.email}</p>
                    {/if}
                </div>

                <!-- Password Input -->
                <div class="flex flex-col gap-1.5">
                    <div class="flex items-center justify-between">
                        <label class="mono-label text-text-muted" for="password">Password</label>
                        <a href="/forgot-password" class="text-xs font-medium text-brand-accent hover:underline">
                            Forgot Password?
                        </a>
                    </div>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-text-muted">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        <input
                            id="password"
                            type={showPassword ? 'text' : 'password'}
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            bind:value={form.password}
                            aria-invalid={form.errors.password ? 'true' : undefined}
                            class="h-11 w-full rounded-md border-2 bg-surface-3 pl-10 pr-10 text-sm text-text-primary placeholder:text-text-muted transition-colors {form.errors.password
                                ? 'border-status-critical focus:border-status-critical'
                                : 'border-subtle focus:border-brand focus:outline-none'}"
                        />
                        <button
                            type="button"
                            onclick={togglePassword}
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-text-muted hover:text-text-primary focus:outline-none"
                            aria-label={showPassword ? 'Hide password' : 'Show password'}
                        >
                            {#if showPassword}
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            {:else}
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                </svg>
                            {/if}
                        </button>
                    </div>
                    {#if form.errors.password}
                        <p class="mt-1 text-xs text-status-critical">{form.errors.password}</p>
                    {/if}
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    disabled={form.processing}
                    class="mt-2 flex h-11 w-full items-center justify-center gap-2 rounded-md bg-brand font-semibold text-white shadow transition-all hover:brightness-125 disabled:pointer-events-none disabled:opacity-50"
                >
                    <span>{form.processing ? 'Signing In...' : 'Sign In'}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>

            <!-- Divider -->
            <div class="my-6 flex items-center gap-3">
                <div class="h-px flex-1 bg-subtle"></div>
                <span class="mono-label text-text-muted">OR</span>
                <div class="h-px flex-1 bg-subtle"></div>
            </div>

            <!-- Google SSO Button -->
            <div>
                <button
                    type="button"
                    class="flex h-11 w-full items-center justify-center gap-3 rounded-md border-2 border-subtle bg-surface-3 text-sm font-semibold text-text-primary transition-colors hover:border-strong hover:bg-surface-1"
                >
                    <svg class="size-4" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
                    </svg>
                    <span>Continue with Google</span>
                </button>
            </div>

            <!-- Footer / Sign up link -->
            <div class="mt-6 text-center text-xs text-text-muted">
                Don't have an account?
                <a href="/register" class="ml-1 font-semibold text-brand-accent hover:underline">Sign up now</a>
            </div>
        </div>

        <!-- Micro Status Footer -->
        <div class="mt-6 flex items-center justify-center gap-2 text-xs text-text-muted opacity-80">
            <span class="relative flex size-2">
                <span class="absolute inline-flex size-full animate-ping rounded-full bg-status-completed opacity-75"></span>
                <span class="relative inline-flex size-2 rounded-full bg-status-completed"></span>
            </span>
            <span class="mono-label lowercase">All systems operational</span>
        </div>
    </div>
</div>
