<?php

namespace App\Modules\Workspace\Application\Actions;

use App\Modules\Activity\Application\Actions\RecordAuditLog;
use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Enums\WorkspaceRole;
use App\Modules\Workspace\Domain\Enums\WorkspaceType;
use App\Modules\Workspace\Domain\Models\Workspace;
use Illuminate\Support\Facades\DB;

class CreateWorkspace
{
    public function __construct(
        private readonly RecordAuditLog $recordAuditLog,
    ) {}

    /**
     * Buat workspace baru beserta membership owner.
     *
     * @throws \InvalidArgumentException Bila tipe tidak valid.
     */
    public function execute(User $user, string $name, string $type, ?string $ipAddress = null): Workspace
    {
        $workspaceType = WorkspaceType::tryFrom($type);

        if ($workspaceType === null) {
            throw new \InvalidArgumentException("Tipe workspace tidak valid: {$type}");
        }

        return DB::transaction(function () use ($user, $name, $workspaceType, $ipAddress): Workspace {
            /** @var Workspace $workspace */
            $workspace = Workspace::query()->create([
                'name' => $name,
                'type' => $workspaceType->value,
                'owner_id' => $user->getKey(),
            ]);

            $workspace->members()->create([
                'user_id' => $user->getKey(),
                'role' => WorkspaceRole::Owner->value,
                'last_selected_at' => now(),
            ]);

            $this->recordAuditLog->execute(
                $user,
                $workspace->getKey(),
                'workspace.created',
                Workspace::class,
                (int) $workspace->getKey(),
                ['name' => $name, 'type' => $workspaceType->value],
                $ipAddress,
            );

            return $workspace;
        });
    }
}
