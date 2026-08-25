<?php

namespace Tests\Feature\Identity;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Identity\Domain\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_baru_bisa_mendaftar_dan_otomatis_login(): void
    {
        Mail::fake();

        $response = $this->from('/register')->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('verification.notice'));
        $this->assertDatabaseHas('users', ['email' => 'budi@example.com']);
        $this->assertAuthenticatedAs(User::query()->where('email', 'budi@example.com')->first());
    }

    public function test_email_verifikasi_dikirim_setelah_registrasi(): void
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $user = User::query()->where('email', 'budi@example.com')->first();

        Notification::assertSentTo($user, VerifyEmailNotification::class);
    }

    public function test_registrasi_dengan_email_duplikat_gagal(): void
    {
        User::factory()->create(['email' => 'budi@example.com']);

        $response = $this->post('/register', [
            'name' => 'Duplikat',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_registrasi_tanpa_konfirmasi_kata_sandi_gagal(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi2@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'beda',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }
}
