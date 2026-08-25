<?php

namespace Tests\Feature\Workspace;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Models\Workspace;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConvertWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_personal_bisa_dikonversi_ke_tim(): void
    {
        $owner = User::factory()->create();
        $workspace = Workspace::factory()->personal($owner)->create();

        $response = $this->actingAsWithAuthSession($owner)->post('/settings/workspace/convert');

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $this->assertSame('team', $workspace->fresh()->type);

        // Data proyek/membership tetap ada.
        $this->assertSame(1, $workspace->members()->count());
    }

    public function test_tim_bisa_dikonversi_ke_personal_bila_satu_anggota(): void
    {
        $owner = User::factory()->create();
        $workspace = Workspace::factory()->team($owner)->create();

        $response = $this->actingAsWithAuthSession($owner)->post('/settings/workspace/convert');

        $response->assertRedirect();
        $this->assertSame('personal', $workspace->fresh()->type);
    }

    public function test_tim_dengan_anggota_lain_tidak_bisa_dikonversi(): void
    {
        $owner = User::factory()->create();
        $workspace = Workspace::factory()->team($owner)->create();
        $member = User::factory()->create();
        $workspace->members()->create(['user_id' => $member->getKey(), 'role' => 'member']);

        $response = $this->actingAsWithAuthSession($owner)->post('/settings/workspace/convert');

        $response->assertSessionHasErrors('convert');
        $this->assertSame('team', $workspace->fresh()->type);
    }

    public function test_tim_dengan_undangan_pending_tidak_bisa_dikonversi(): void
    {
        $owner = User::factory()->create();
        $workspace = Workspace::factory()->team($owner)->create();
        $workspace->invitations()->create([
            'email' => 'pending@example.com',
            'role' => 'member',
            'token' => 'token-abc',
            'status' => 'pending',
            'invited_by' => $owner->getKey(),
            'sent_at' => now(),
        ]);

        $response = $this->actingAsWithAuthSession($owner)->post('/settings/workspace/convert');

        $response->assertSessionHasErrors('convert');
        $this->assertSame('team', $workspace->fresh()->type);
    }

    public function test_bukan_owner_tidak_bisa_konversi(): void
    {
        $owner = User::factory()->create();
        $workspace = Workspace::factory()->team($owner)->create();
        $admin = User::factory()->create();
        $workspace->members()->create(['user_id' => $admin->getKey(), 'role' => 'admin']);

        $response = $this->actingAsWithAuthSession($admin)->post('/settings/workspace/convert');

        $response->assertForbidden();
        $this->assertSame('team', $workspace->fresh()->type);
    }
}
