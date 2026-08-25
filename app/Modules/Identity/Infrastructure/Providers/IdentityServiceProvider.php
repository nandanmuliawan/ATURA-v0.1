<?php

namespace App\Modules\Identity\Infrastructure\Providers;

use App\Modules\Identity\Infrastructure\Mail\BrevoTransport;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Mail\MailManager;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class IdentityServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->registerBrevoMailer();
        $this->registerRateLimiters();
        $this->registerGates();
    }

    /**
     * Transport mail "brevo" via HTTP API v3.
     */
    private function registerBrevoMailer(): void
    {
        Mail::extend('brevo', function (): BrevoTransport {
            /** @var MailManager $manager */
            $manager = $this->app['mail.manager'];

            $key = (string) config('services.brevo.key');

            if ($key === '') {
                throw new \RuntimeException('BREVO_KEY belum dikonfigurasi.');
            }

            return new BrevoTransport($key);
        });
    }

    private function registerRateLimiters(): void
    {
        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(5)->by($this->throttleKey($request));
        });

        RateLimiter::for('verification', function (Request $request) {
            $user = $request->user();

            return Limit::perMinute(4)->by($user?->getKey() ?: $request->ip());
        });
    }

    private function throttleKey(Request $request): string
    {
        return mb_strtolower((string) $request->input('email')).'|'.$request->ip();
    }

    private function registerGates(): void
    {
        // Pengguna dinonaktifkan tidak dapat melakukan apa pun.
        Gate::before(function ($user) {
            if ($user->isDeactivated()) {
                return false;
            }

            return null;
        });
    }
}
