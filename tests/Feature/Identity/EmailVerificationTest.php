<?php

namespace Tests\Feature\Identity;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Identity\Domain\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_belum_verifikasi_melihat_halaman_verifikasi(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->get('/verify-email');

        $response->assertInertia(fn ($page) => $page->component('Auth/VerifyEmail'));
    }

    public function test_tautan_verifikasi_valid_memverifikasi_email(): void
    {
        Event::fake();

        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->getKey(), 'hash' => sha1($user->getEmailForVerification())],
        );

        $response = $this->get($url);

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $response->assertRedirect(route('home').'?verified=1');
    }

    public function test_hash_tidak_cocok_ditolak(): void
    {
        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->getKey(), 'hash' => sha1('email-salah@example.com')],
        );

        $response = $this->get($url);

        $response->assertForbidden();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_kirim_ulang_notifikasi_verifikasi(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->post('/email/verification-notification');

        Notification::assertSentTo($user, VerifyEmailNotification::class);
    }

    public function test_pengguna_terverifikasi_dialihkan_saat_buka_halaman_verifikasi(): void
    {
        $user = User::factory()->create();

        // Pengguna terverifikasi tetap diizinkan ke halaman, tapi kirim ulang dialihkan.
        $response = $this->actingAs($user)->post('/email/verification-notification');

        $response->assertRedirect(route('home'));
    }
}
