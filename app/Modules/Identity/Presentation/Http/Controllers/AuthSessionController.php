<?php

namespace App\Modules\Identity\Presentation\Http\Controllers;

use App\Modules\Identity\Application\Actions\RevokeAuthSessions;
use App\Modules\Identity\Domain\Models\AuthSession;
use App\Modules\Identity\Domain\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuthSessionController
{
    /**
     * Daftar sesi aktif milik pengguna saat ini.
     */
    public function index(Request $request)
    {
        $currentSecret = (string) $request->session()->get('auth_session_secret', '');

        /** @var User $user */
        $user = $request->user();

        /** @var EloquentCollection<int, AuthSession> $authSessions */
        $authSessions = $user->authSessions()
            ->whereNull('revoked_at')
            ->orderByDesc('login_at')
            ->get();

        $sessions = $authSessions->map(fn (AuthSession $session): array => [
            'id' => $session->getKey(),
            'ip_address' => $session->ip_address,
            'user_agent' => $session->user_agent,
            'is_current' => $currentSecret !== '' && $session->matchesSecret($currentSecret),
            'login_at' => optional($session->login_at)->toIso8601String(),
            'last_active_at' => optional($session->last_active_at)->toIso8601String(),
        ]);

        return Inertia::render('Profile/Edit', [
            'sessions' => $sessions,
        ]);
    }

    /**
     * Cabut satu sesi lain.
     */
    public function destroy(Request $request, RevokeAuthSessions $revoke): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $revoke->executeOne($user, (int) $request->route('authSession'));

        return back()->with('status', 'session-revoked');
    }

    /**
     * Cabut semua sesi lain selain sesi saat ini.
     */
    public function destroyOthers(Request $request, RevokeAuthSessions $revoke): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $secret = (string) $request->session()->get('auth_session_secret', '');

        $count = $revoke->executeOthers($user, $secret);

        return back()->with('status', 'sessions-revoked:'.$count);
    }
}
