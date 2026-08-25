<?php

namespace Tests\Feature\Workspace;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Models\Workspace;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_bisa_membuat_workspace_personal(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAsWithAuthSession($user)->post('/onboarding', [
            'choice' => 'personal',
        ]);

        $response->assertRedirect(route('home'));

        $workspace = Workspace::query()->where('owner_id', $user->getKey())->first();
        $this->assertNotNull($workspace);
        $this->assertSame('personal', $workspace->type);
        $this->assertSame(1, $workspace->members()->count());
        $this->assertDatabaseHas('workspace_members', [
            'workspace_id' => $workspace->getKey(),
            'user_id' => $user->getKey(),
            'role' => 'owner',
        ]);
    }

    public function test_pengguna_bisa_membuat_workspace_tim(): void
    {
        $user = User::factory()->create();

        $this->actingAsWithAuthSession($user)->post('/onboarding', [
            'choice' => 'team',
            'name' => 'Tim Coretax',
        ]);

        $workspace = Workspace::query()->where('owner_id', $user->getKey())->first();
        $this->assertNotNull($workspace);
        $this->assertSame('team', $workspace->type);
        $this->assertSame('Tim Coretax', $workspace->name);
    }

    public function test_workspace_tim_wajib_memiliki_nama(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAsWithAuthSession($user)->post('/onboarding', [
            'choice' => 'team',
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertSame(0, Workspace::query()->count());
    }

    public function test_audit_log_tercatat_saat_membuat_workspace(): void
    {
        $user = User::factory()->create();

        $this->actingAsWithAuthSession($user)->post('/onboarding', [
            'choice' => 'personal',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->getKey(),
            'action' => 'workspace.created',
        ]);
    }
}
