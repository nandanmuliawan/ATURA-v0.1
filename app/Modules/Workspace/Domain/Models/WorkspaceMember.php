<?php

namespace App\Modules\Workspace\Domain\Models;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Enums\WorkspaceRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['workspace_id', 'user_id', 'role', 'last_selected_at'])]
class WorkspaceMember extends Model
{
    protected function casts(): array
    {
        return [
            'role' => WorkspaceRole::class,
            'last_selected_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Workspace, $this> */
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isOwner(): bool
    {
        return $this->role === WorkspaceRole::Owner;
    }

    public function hasAdminAccess(): bool
    {
        return in_array($this->role, [WorkspaceRole::Owner, WorkspaceRole::Admin], true);
    }
}
