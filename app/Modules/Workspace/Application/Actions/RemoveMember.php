<?php

namespace App\Modules\Workspace\Application\Actions;

use App\Modules\Activity\Application\Actions\RecordAuditLog;
use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Models\Workspace;
use App\Modules\Workspace\Domain\Models\WorkspaceMember;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class RemoveMember
{
    public function __construct(
        private readonly RecordAuditLog $recordAuditLog,
    ) {}

    /**
     * Keluarkan anggota dari workspace.
     *
     * @throws AuthorizationException Bila mencoba mengeluarkan owner terakhir/owner lain.
     */
    public function execute(User $actor, Workspace $workspace, WorkspaceMember $member, ?string $ipAddress = null): void
    {
        if ($member->workspace_id !== $workspace->getKey()) {
            throw new AuthorizationException('Anggota bukan bagian dari workspace ini.');
        }

        if ($member->isOwner()) {
            throw new AuthorizationException(
                'Owner tidak dapat dikeluarkan. Transfer kepemilikan terlebih dahulu.',
            );
        }

        DB::transaction(function () use ($actor, $workspace, $member, $ipAddress): void {
            $removedUserId = (int) $member->user_id;
            $removedRole = $member->role->value;

            $member->delete();

            $this->recordAuditLog->execute(
                $actor,
                (int) $workspace->getKey(),
                'workspace.member.removed',
                WorkspaceMember::class,
                $removedUserId,
                ['user_id' => $removedUserId, 'role' => $removedRole],
                $ipAddress,
            );
        });
    }
}
