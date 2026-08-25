<?php

namespace App\Modules\Workspace\Application\Actions;

use App\Modules\Activity\Application\Actions\RecordAuditLog;
use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Enums\WorkspaceRole;
use App\Modules\Workspace\Domain\Models\Workspace;
use App\Modules\Workspace\Domain\Models\WorkspaceMember;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class TransferOwnership
{
    public function __construct(
        private readonly RecordAuditLog $recordAuditLog,
    ) {}

    /**
     * Transfer kepemilikan workspace ke anggota lain.
     *
     * @throws AuthorizationException Bila target bukan anggota workspace ini.
     */
    public function execute(User $actor, Workspace $workspace, WorkspaceMember $targetMember, ?string $ipAddress = null): void
    {
        if ((int) $targetMember->workspace_id !== (int) $workspace->getKey()) {
            throw new AuthorizationException('Anggota bukan bagian dari workspace ini.');
        }

        if ((int) $targetMember->user_id === (int) $workspace->owner_id) {
            return; // Sudah owner, tidak ada yang perlu dilakukan.
        }

        DB::transaction(function () use ($actor, $workspace, $targetMember, $ipAddress): void {
            $previousOwnerId = (int) $workspace->owner_id;

            // Owner lama turun menjadi Admin.
            $workspace->membershipOf(User::query()->findOrFail($previousOwnerId))
                ?->forceFill(['role' => WorkspaceRole::Admin->value])->save();

            $workspace->forceFill(['owner_id' => $targetMember->user_id])->save();
            $targetMember->forceFill(['role' => WorkspaceRole::Owner->value])->save();

            $this->recordAuditLog->execute(
                $actor,
                (int) $workspace->getKey(),
                'workspace.ownership_transferred',
                Workspace::class,
                (int) $workspace->getKey(),
                ['from' => $previousOwnerId, 'to' => (int) $targetMember->user_id],
                $ipAddress,
            );
        });
    }
}
