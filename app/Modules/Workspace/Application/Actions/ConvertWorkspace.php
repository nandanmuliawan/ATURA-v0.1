<?php

namespace App\Modules\Workspace\Application\Actions;

use App\Modules\Activity\Application\Actions\RecordAuditLog;
use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Enums\WorkspaceType;
use App\Modules\Workspace\Domain\Models\Workspace;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class ConvertWorkspace
{
    public function __construct(
        private readonly RecordAuditLog $recordAuditLog,
    ) {}

    /**
     * Konversi tipe workspace (Personal <-> Tim).
     *
     * Personal -> Tim: selalu diizinkan (hanya owner).
     * Tim -> Personal: harus tersisa satu anggota aktif dan tanpa undangan pending.
     *
     * @throws AuthorizationException Bila prasyarat konversi tidak terpenuhi.
     */
    public function execute(User $actor, Workspace $workspace, ?string $ipAddress = null): Workspace
    {
        $targetType = $workspace->isPersonal() ? WorkspaceType::Team : WorkspaceType::Personal;

        if ($targetType === WorkspaceType::Personal) {
            $activeMembers = $workspace->members()->count();

            if ($activeMembers > 1) {
                throw new AuthorizationException(
                    'Workspace Tim masih memiliki anggota lain. Keluarkan anggota terlebih dahulu sebelum konversi ke Personal.',
                );
            }

            if ($workspace->invitations()->where('status', 'pending')->exists()) {
                throw new AuthorizationException(
                    'Masih ada undangan yang menunggu. Batalkan undangan sebelum konversi ke Personal.',
                );
            }
        }

        return DB::transaction(function () use ($actor, $workspace, $targetType, $ipAddress): Workspace {
            $from = $workspace->type;

            $workspace->forceFill(['type' => $targetType->value])->save();

            $this->recordAuditLog->execute(
                $actor,
                (int) $workspace->getKey(),
                'workspace.converted',
                Workspace::class,
                (int) $workspace->getKey(),
                ['from' => $from, 'to' => $targetType->value],
                $ipAddress,
            );

            return $workspace;
        });
    }
}
