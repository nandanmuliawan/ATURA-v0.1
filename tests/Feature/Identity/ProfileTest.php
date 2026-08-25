<?php

namespace Tests\Feature\Identity;

use App\Modules\Identity\Domain\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profil_bisa_diperbarui(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAsWithAuthSession($user)->patch('/profile', [
            'name' => 'Nama Baru',
            'locale' => 'id',
            'timezone' => 'Asia/Makassar',
        ]);

        $fresh = $user->fresh();
        $this->assertSame('Nama Baru', $fresh->name);
        $this->assertSame('Asia/Makassar', $fresh->timezone);
    }

    public function test_avatar_bisa_diunggah(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAsWithAuthSession($user)->patch('/profile', [
            'name' => $user->name,
            'locale' => 'id',
            'timezone' => 'Asia/Jakarta',
            'avatar' => UploadedFile::fake()->image('avatar.png'),
        ]);

        $this->assertNotNull($user->fresh()->avatar_path);
        Storage::disk('public')->assertExists($user->fresh()->avatar_path);
    }

    public function test_akun_bisa_dinonaktifkan(): void
    {
        $user = User::factory()->create();

        $this->actingAsWithAuthSession($user);

        $response = $this->delete('/account', ['password' => 'password']);

        $response->assertRedirect(route('login'));
        $this->assertNotNull($user->fresh()->deactivated_at);
        $this->assertGuest();
    }

    public function test_nonaktifkan_akun_menuntut_kata_sandi_benar(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAsWithAuthSession($user)->delete('/account', ['password' => 'salah']);

        $response->assertSessionHasErrors('password');
        $this->assertNull($user->fresh()->deactivated_at);
    }
}
