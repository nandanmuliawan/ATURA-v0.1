<?php

namespace Tests\Feature\Workspace;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Application\CurrentWorkspaceManager;
use App\Modules\Workspace\Application\Queries\GetWorkspaceCapabilities;
use App\Modules\Workspace\Domain\Models\Workspace;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkspaceIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_tidak_bisa_switch_ke_workspace_bukan_anggota(): void
    {
        $user = User::factory()->create();
        $foreign = Workspace::factory()->team()->create();

        $response = $this->actingAsWithAuthSession($user)->post('/workspaces/switch', [
            'workspace_id' => $foreign->getKey(),
        ]);

        $response->assertForbidden();

        // Session tidak berubah ke workspace asing.
        $this->assertNotSame(
            $foreign->getKey(),
            session(CurrentWorkspaceManager::SESSION_KEY),
        );
    }

    public function test_data_workspace_asing_tidak_muncul_di_daftar(): void
    {
        $user = User::factory()->create();
        $mine = Workspace::factory()->team($user)->create();
        $foreign = Workspace::factory()->team()->create();

        $manager = app(CurrentWorkspaceManager::class);

        $ids = collect($manager->accessibleFor($user))->pluck('id');

        $this->assertTrue($ids->contains($mine->getKey()));
        $this->assertFalse($ids->contains($foreign->getKey()));
    }

    public function test_capability_viewer_hanya_baca(): void
    {
        $owner = User::factory()->create();
        $workspace = Workspace::factory()->team($owner)->create();
        $viewer = User::factory()->create();
        $workspace->members()->create(['user_id' => $viewer->getKey(), 'role' => 'viewer']);

        $capabilities = app(GetWorkspaceCapabilities::class)->execute($viewer, $workspace);

        $this->assertFalse($capabilities['canComment']);
        $this->assertFalse($capabilities['canCreateProjects']);
        $this->assertFalse($capabilities['canInviteMembers']);
        $this->assertTrue($capabilities['canViewActivity']);
    }

    public function test_capability_member_tim(): void
    {
        $owner = User::factory()->create();
        $workspace = Workspace::factory()->team($owner)->create();
        $member = User::factory()->create();
        $workspace->members()->create(['user_id' => $member->getKey(), 'role' => 'member']);

        $capabilities = app(GetWorkspaceCapabilities::class)->execute($member, $workspace);

        $this->assertTrue($capabilities['canComment']);
        $this->assertTrue($capabilities['canCreateProjects']);
        $this->assertTrue($capabilities['canMentionMembers']);
        $this->assertFalse($capabilities['canInviteMembers']);
        $this->assertFalse($capabilities['canViewAuditLog']);
    }

    public function test_capability_personal_tanpa_fitur_tim(): void
    {
        $owner = User::factory()->create();
        $workspace = Workspace::factory()->personal($owner)->create();

        $capabilities = app(GetWorkspaceCapabilities::class)->execute($owner, $workspace);

        $this->assertTrue($capabilities['canCreateProjects']);
        $this->assertFalse($capabilities['canInviteMembers']);
        $this->assertFalse($capabilities['canMentionMembers']);
        $this->assertFalse($capabilities['canViewAuditLog']);
    }
}
