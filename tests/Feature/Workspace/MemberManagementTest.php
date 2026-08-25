<?php

namespace Tests\Feature\Workspace;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Models\Workspace;
use App\Modules\Workspace\Domain\Models\WorkspaceMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private Workspace $workspace;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create();
        $this->workspace = Workspace::factory()->team($this->owner)->create();
    }

    private function addMember(string $role = 'member'): User
    {
        $user = User::factory()->create();
        $this->workspace->members()->create(['user_id' => $user->getKey(), 'role' => $role]);

        return $user;
    }

    public function test_admin_bisa_mengubah_role_anggota(): void
    {
        $admin = $this->addMember('admin');
        $member = $this->addMember('member');

        $memberRow = WorkspaceMember::query()
            ->where('workspace_id', $this->workspace->getKey())
            ->where('user_id', $member->getKey())
            ->first();

        $response = $this->actingAsWithAuthSession($admin)->patch("/settings/members/{$memberRow->getKey()}", [
            'role' => 'viewer',
        ]);

        $response->assertRedirect();
        $this->assertSame('viewer', $memberRow->fresh()->role->value);
    }

    public function test_role_owner_tidak_bisa_diubah(): void
    {
        $admin = $this->addMember('admin');

        $ownerRow = WorkspaceMember::query()
            ->where('workspace_id', $this->workspace->getKey())
            ->where('user_id', $this->owner->getKey())
            ->first();

        $response = $this->actingAsWithAuthSession($admin)->patch("/settings/members/{$ownerRow->getKey()}", [
            'role' => 'member',
        ]);

        $response->assertForbidden();
        $this->assertSame('owner', $ownerRow->fresh()->role->value);
    }

    public function test_admin_bisa_mengeluarkan_anggota(): void
    {
        $admin = $this->addMember('admin');
        $member = $this->addMember('member');

        $memberRow = WorkspaceMember::query()
            ->where('workspace_id', $this->workspace->getKey())
            ->where('user_id', $member->getKey())
            ->first();

        $response = $this->actingAsWithAuthSession($admin)->delete("/settings/members/{$memberRow->getKey()}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('workspace_members', ['id' => $memberRow->getKey()]);
    }

    public function test_owner_tidak_bisa_dikeluarkan(): void
    {
        $admin = $this->addMember('admin');

        $ownerRow = WorkspaceMember::query()
            ->where('workspace_id', $this->workspace->getKey())
            ->where('user_id', $this->owner->getKey())
            ->first();

        $response = $this->actingAsWithAuthSession($admin)->delete("/settings/members/{$ownerRow->getKey()}");

        $response->assertForbidden();
        $this->assertDatabaseHas('workspace_members', ['id' => $ownerRow->getKey()]);
    }

    public function test_transfer_ownership_ke_anggota_lain(): void
    {
        $member = $this->addMember('member');

        $memberRow = WorkspaceMember::query()
            ->where('workspace_id', $this->workspace->getKey())
            ->where('user_id', $member->getKey())
            ->first();

        $response = $this->actingAsWithAuthSession($this->owner)
            ->from('/settings/workspace')
            ->post('/settings/workspace/transfer-ownership', ['member_id' => $memberRow->getKey()]);

        $response->assertRedirect();

        $this->workspace->refresh();
        $this->assertSame($member->getKey(), $this->workspace->owner_id);
        $this->assertSame('owner', $memberRow->fresh()->role->value);

        // Owner lama menjadi Admin.
        $oldOwnerRow = WorkspaceMember::query()
            ->where('workspace_id', $this->workspace->getKey())
            ->where('user_id', $this->owner->getKey())
            ->first();
        $this->assertSame('admin', $oldOwnerRow->role->value);
    }

    public function test_anggota_workspace_personal_melihat_halaman_dengan_catatan_personal(): void
    {
        // Workspace personal tidak punya fitur anggota — halaman menampilkan catatan.
        $owner = User::factory()->create();
        Workspace::factory()->personal($owner)->create();

        $response = $this->actingAsWithAuthSession($owner)->get('/settings/members');

        $response->assertOk()->assertInertia(
            fn ($page) => $page->component('Settings/Members')->where('workspaceType', 'personal'),
        );
    }
}
