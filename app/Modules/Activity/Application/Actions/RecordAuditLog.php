<?php

namespace App\Modules\Activity\Application\Actions;

use App\Modules\Activity\Domain\Models\AuditLog;
use App\Modules\Identity\Domain\Models\User;

class RecordAuditLog
{
    /**
     * Catat tindakan administratif/keamanan ke audit log.
     *
     * @param  array<string, mixed>|null  $properties
     */
    public function execute(
        ?User $user,
        ?int $workspaceId,
        string $action,
        ?string $subjectType = null,
        ?int $subjectId = null,
        ?array $properties = null,
        ?string $ipAddress = null,
    ): AuditLog {
        return AuditLog::query()->create([
            'user_id' => $user?->getKey(),
            'workspace_id' => $workspaceId,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'properties' => $properties,
            'ip_address' => $ipAddress,
        ]);
    }
}
