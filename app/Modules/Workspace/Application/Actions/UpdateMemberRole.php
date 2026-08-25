<?php

namespace App\Modules\Workspace\Application\Actions;

use App\Modules\Activity\Application\Actions\RecordAuditLog;
use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Enums\WorkspaceRole;
use App\Modules\Workspace\Domain\Models\WorkspaceMember;
use Illuminate\Auth\Access\AuthorizationException;

class UpdateMemberRole
{
    public function __construct(
        private readonly RecordAuditLog $recordAuditLog,
    ) {}

    /**
     * Ubah role seorang anggota.
     *
     * @throws AuthorizationException Bila mencoba mengubah role owner.
     * @throws \InvalidArgumentException Bila role tidak valid.
     */
    public function execute(User $actor, WorkspaceMember $member, string $role, ?string $ipAddress = null): WorkspaceMember
    {
        if ($member->isOwner()) {
            throw new AuthorizationException(
                'Role owner tidak dapat diubah. Gunakan transfer kepemilikan.',
            );
        }

        $newRole = WorkspaceRole::tryFrom($role);

        if ($newRole === null || $newRole === WorkspaceRole::Owner) {
            throw new \InvalidArgumentException('Role tidak valid.');
        }

        $oldRole = $member->role;
        $member->forceFill(['role' => $newRole->value])->save();

        $this->recordAuditLog->execute(
            $actor,
            (int) $member->workspace_id,
            'workspace.member.role_changed',
            WorkspaceMember::class,
            (int) $member->getKey(),
            ['user_id' => $member->user_id, 'from' => $oldRole->value, 'to' => $newRole->value],
            $ipAddress,
        );

        return $member;
    }
}
