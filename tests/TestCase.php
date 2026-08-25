<?php

namespace Tests;

use App\Modules\Identity\Domain\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Menjalankan request sebagai pengguna dengan sesi auth aktif
     * yang sah menurut middleware EnsureAuthSessionIsActive.
     */
    protected function actingAsWithAuthSession(User $user, string $secret = 'test-secret'): static
    {
        $user->authSessions()->create([
            'secret_hash' => hash('sha256', $secret),
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Testing/1.0',
            'login_at' => now(),
            'last_active_at' => now(),
        ]);

        return $this->actingAs($user)->withSession(['auth_session_secret' => $secret]);
    }
}
