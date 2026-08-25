<?php

namespace Tests\Feature\Workspace;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Enums\InvitationStatus;
use App\Modules\Workspace\Domain\Models\Workspace;
use App\Modules\Workspace\Domain\Models\WorkspaceInvitation;
use App\Modules\Workspace\Domain\Notifications\WorkspaceInvitationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class InvitationTest extends TestCase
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

    public function test_owner_bisa_mengundang_anggota_baru(): void
    {
        Notification::fake();

        $response = $this->actingAsWithAuthSession($this->owner)->post('/settings/members/invite', [
            'email' => 'baru@example.com',
            'role' => 'member',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('workspace_invitations', [
            'workspace_id' => $this->workspace->getKey(),
            'email' => 'baru@example.com',
            'role' => 'member',
            'status' => 'pending',
        ]);
    }

    public function test_email_undangan_dikirim(): void
    {
        Notification::fake();

        $this->actingAsWithAuthSession($this->owner)->post('/settings/members/invite', [
            'email' => 'baru@example.com',
            'role' => 'viewer',
        ]);

        $invitation = WorkspaceInvitation::query()->where('email', 'baru@example.com')->first();
        Notification::assertSentTo($invitation, WorkspaceInvitationNotification::class);
    }

    public function test_tidak_bisa_mengundang_anggota_eksisting(): void
    {
        $existing = User::factory()->create(['email' => 'ada@example.com']);
        $this->workspace->members()->create(['user_id' => $existing->getKey(), 'role' => 'member']);

        $response = $this->actingAsWithAuthSession($this->owner)->post('/settings/members/invite', [
            'email' => 'ada@example.com',
            'role' => 'member',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_anggota_biasa_tidak_bisa_mengundang(): void
    {
        $member = User::factory()->create();
        $this->workspace->members()->create(['user_id' => $member->getKey(), 'role' => 'member']);

        $response = $this->actingAsWithAuthSession($member)->post('/settings/members/invite', [
            'email' => 'baru@example.com',
            'role' => 'member',
        ]);

        $response->assertForbidden();
    }

    public function test_penerima_bisa_menerima_undangan(): void
    {
        Notification::fake();

        $invitee = User::factory()->create(['email' => 'invitee@example.com']);

        $this->actingAsWithAuthSession($this->owner)->post('/settings/members/invite', [
            'email' => 'invitee@example.com',
            'role' => 'member',
        ]);

        $invitation = WorkspaceInvitation::query()->where('email', 'invitee@example.com')->first();

        $response = $this->actingAsWithAuthSession($invitee)->post("/invitations/{$invitation->token}/accept");

        $response->assertRedirect(route('home'));
        $this->assertDatabaseHas('workspace_members', [
            'workspace_id' => $this->workspace->getKey(),
            'user_id' => $invitee->getKey(),
            'role' => 'member',
        ]);
        $this->assertSame(
            InvitationStatus::Accepted->value,
            $invitation->fresh()->status->value,
        );
    }

    public function test_undangan_dengan_email_berbeda_ditolak(): void
    {
        $this->actingAsWithAuthSession($this->owner)->post('/settings/members/invite', [
            'email' => 'target@example.com',
            'role' => 'member',
        ]);

        $invitation = WorkspaceInvitation::query()->where('email', 'target@example.com')->first();

        $wrongUser = User::factory()->create(['email' => 'lain@example.com']);

        $response = $this->actingAsWithAuthSession($wrongUser)->post("/invitations/{$invitation->token}/accept");

        $response->assertRedirect();
        $this->assertDatabaseMissing('workspace_members', [
            'workspace_id' => $this->workspace->getKey(),
            'user_id' => $wrongUser->getKey(),
        ]);
    }

    public function test_penerima_bisa_menolak_undangan(): void
    {
        $invitee = User::factory()->create(['email' => 'invitee@example.com']);

        $this->actingAsWithAuthSession($this->owner)->post('/settings/members/invite', [
            'email' => 'invitee@example.com',
            'role' => 'viewer',
        ]);

        $invitation = WorkspaceInvitation::query()->where('email', 'invitee@example.com')->first();

        $this->actingAsWithAuthSession($invitee)->post("/invitations/{$invitation->token}/reject");

        $this->assertSame(InvitationStatus::Rejected->value, $invitation->fresh()->status->value);
        $this->assertDatabaseMissing('workspace_members', [
            'workspace_id' => $this->workspace->getKey(),
            'user_id' => $invitee->getKey(),
        ]);
    }

    public function test_owner_bisa_membatalkan_undangan(): void
    {
        $this->actingAsWithAuthSession($this->owner)->post('/settings/members/invite', [
            'email' => 'target@example.com',
            'role' => 'member',
        ]);

        $invitation = WorkspaceInvitation::query()->where('email', 'target@example.com')->first();

        $this->actingAsWithAuthSession($this->owner)->post("/settings/invitations/{$invitation->getKey()}/cancel");

        $this->assertSame(InvitationStatus::Cancelled->value, $invitation->fresh()->status->value);
    }

    public function test_undangan_ganda_pending_ditolak(): void
    {
        $this->actingAsWithAuthSession($this->owner)->post('/settings/members/invite', [
            'email' => 'target@example.com',
            'role' => 'member',
        ]);

        $response = $this->actingAsWithAuthSession($this->owner)->post('/settings/members/invite', [
            'email' => 'target@example.com',
            'role' => 'viewer',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
