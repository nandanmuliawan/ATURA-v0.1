<?php

namespace Tests\Feature\Identity;

use App\Modules\Identity\Domain\Models\AuthSession;
use App\Modules\Identity\Domain\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthSessionTest extends TestCase
{
    use RefreshDatabase;

    private function loginWithSession(User $user, string $secret): void
    {
        $this->actingAs($user)->withSession(['auth_session_secret' => $secret]);

        $user->authSessions()->create([
            'secret_hash' => hash('sha256', $secret),
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Testing/1.0',
            'login_at' => now(),
            'last_active_at' => now(),
        ]);
    }

    public function test_daftar_sesi_menampilkan_sesi_saat_ini(): void
    {
        $user = User::factory()->create();

        $this->loginWithSession($user, 'secret-perangkat-a');
        $this->loginWithSession($user, 'secret-perangkat-b');

        $response = $this->get('/settings/sessions');

        $response->assertInertia(function ($page) {
            $page->component('Profile/Edit')
                ->has('sessions', 2);
        });
    }

    public function test_cabut_sesi_lain_menandai_revoked(): void
    {
        $user = User::factory()->create();

        $this->loginWithSession($user, 'secret-perangkat-a');
        $this->loginWithSession($user, 'secret-perangkat-b');

        $target = AuthSession::query()
            ->whereNull('revoked_at')
            ->where('secret_hash', '!=', hash('sha256', 'secret-perangkat-a'))
            ->firstOrFail();

        $response = $this->delete("/settings/sessions/{$target->getKey()}");

        $response->assertRedirect();
        $this->assertNotNull($target->fresh()->revoked_at);
    }

    public function test_cabut_semua_sesi_lain_sekaligus(): void
    {
        $user = User::factory()->create();

        $this->loginWithSession($user, 'secret-perangkat-a');
        $this->loginWithSession($user, 'secret-perangkat-b');
        $this->loginWithSession($user, 'secret-perangkat-c');

        // Jadikan perangkat-a sebagai sesi saat ini.
        $this->withSession(['auth_session_secret' => 'secret-perangkat-a']);

        $currentHash = hash('sha256', 'secret-perangkat-a');

        $response = $this->delete('/settings/sessions-others');

        $remaining = AuthSession::query()
            ->whereNull('revoked_at')
            ->where('secret_hash', '=', $currentHash)
            ->count();

        $revokedCount = AuthSession::query()->whereNotNull('revoked_at')->count();

        $response->assertRedirect();
        $this->assertSame(1, $remaining);
        $this->assertSame(2, $revokedCount);
    }

    public function test_sesi_dicabut_mengeluarkan_pengguna_dari_perangkat_tersebut(): void
    {
        $user = User::factory()->create();

        // Perangkat A aktif dengan secret-nya sendiri...
        $this->loginWithSession($user, 'secret-perangkat-a');
        $sessionA = AuthSession::query()->latest('id')->firstOrFail();

        // ...lalu dicabut langsung (misal dari perangkat lain).
        $sessionA->forceFill(['revoked_at' => now()])->save();

        // Middleware harus mengeluarkan pengguna dan mengarahkan ke login.
        $this->withSession(['auth_session_secret' => 'secret-perangkat-a']);

        $response = $this->followingRedirects()->actingAs($user)->get('/settings/sessions');

        $this->assertGuest();
        $response->assertOk(); // Halaman login ter-render setelah redirect.
    }

    public function test_tanpa_secret_sesi_dikeluarkan(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->followingRedirects()->get('/settings/sessions');

        $this->assertGuest();
        $response->assertOk();
    }
}
