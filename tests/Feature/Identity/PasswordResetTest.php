<?php

namespace Tests\Feature\Identity;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Identity\Domain\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_permintaan_reset_mengirim_notifikasi(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $response = $this->post('/forgot-password', ['email' => $user->email]);

        $response->assertSessionHasNoErrors();
        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    public function test_email_tidak_terdaftar_tetap_mendapat_pesan_sama(): void
    {
        Notification::fake();

        $response = $this->post('/forgot-password', ['email' => 'tidak-ada@example.com']);

        $response->assertSessionHasNoErrors();
        Notification::assertNothingSent();
    }

    public function test_reset_dengan_token_valid_berhasil(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $response = $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'sandi-baru-123',
            'password_confirmation' => 'sandi-baru-123',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertTrue(DB::table('password_reset_tokens')->where('email', $user->email)->exists() === false
            || ! Password::tokenExists($user, $token));

        // Kata sandi lama tidak lagi valid.
        $this->assertFalse(app('hash')->check('password', $user->fresh()->password));
        $this->assertTrue(app('hash')->check('sandi-baru-123', $user->fresh()->password));
    }

    public function test_ganti_kata_sandi_memerlukan_sandi_lama(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAsWithAuthSession($user)->from('/settings/profile')->put('/password', [
            'current_password' => 'bukan-sandi',
            'password' => 'sandi-baru-123',
            'password_confirmation' => 'sandi-baru-123',
        ]);

        $response->assertSessionHasErrors('current_password');
        $this->assertTrue(app('hash')->check('password', $user->fresh()->password));
    }

    public function test_ganti_kata_sandi_berhasil(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAsWithAuthSession($user)->put('/password', [
            'current_password' => 'password',
            'password' => 'sandi-baru-123',
            'password_confirmation' => 'sandi-baru-123',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertTrue(app('hash')->check('sandi-baru-123', $user->fresh()->password));
    }
}
