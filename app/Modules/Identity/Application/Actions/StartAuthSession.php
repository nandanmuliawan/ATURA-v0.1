<?php

namespace App\Modules\Identity\Application\Actions;

use App\Modules\Identity\Domain\Models\AuthSession;
use App\Modules\Identity\Domain\Models\User;
use Illuminate\Http\Request;

class StartAuthSession
{
    /**
     * Catat sesi login baru dan simpan secret-nya pada session aktif.
     */
    public function execute(Request $request, User $user): AuthSession
    {
        $secret = bin2hex(random_bytes(32));

        /** @var AuthSession $authSession */
        $authSession = $user->authSessions()->create([
            'secret_hash' => hash('sha256', $secret),
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'login_at' => now(),
            'last_active_at' => now(),
        ]);

        $request->session()->put('auth_session_secret', $secret);

        return $authSession;
    }
}
