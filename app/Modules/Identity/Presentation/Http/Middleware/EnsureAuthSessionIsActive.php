<?php

namespace App\Modules\Identity\Presentation\Http\Middleware;

use App\Modules\Identity\Domain\Models\AuthSession;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Memastikan sesi login masih tercatat aktif di identity_auth_sessions.
 * Bila dicabut dari perangkat lain atau akun dinonaktifkan, pengguna
 * dikeluarkan otomatis.
 */
class EnsureAuthSessionIsActive
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();
        $secret = (string) $request->session()->get('auth_session_secret', '');

        if ($user === null || $secret === '') {
            Auth::guard('web')->logout();

            return redirect()->route('login');
        }

        /** @var Collection<int, AuthSession> $activeSessions */
        $activeSessions = $user->authSessions()
            ->whereNull('revoked_at')
            ->get();

        /** @var AuthSession|null $authSession */
        $authSession = $activeSessions
            ->first(fn (AuthSession $session): bool => $session->matchesSecret($secret));

        if ($authSession === null || $user->isDeactivated()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => __('Sesi Anda telah berakhir. Silakan masuk kembali.')]);
        }

        $authSession->forceFill(['last_active_at' => now()])->saveQuietly();

        return $next($request);
    }
}
