<?php

namespace App\Modules\Workspace\Domain\Models;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Enums\InvitationStatus;
use App\Modules\Workspace\Domain\Enums\WorkspaceRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

#[Fillable(['workspace_id', 'email', 'role', 'token', 'status', 'invited_by', 'sent_at', 'responded_at'])]
class WorkspaceInvitation extends Model
{
    use Notifiable;

    protected function casts(): array
    {
        return [
            'role' => WorkspaceRole::class,
            'status' => InvitationStatus::class,
            'sent_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Workspace, $this> */
    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    /** @return BelongsTo<User, $this> */
    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    public function isPending(): bool
    {
        return $this->status === InvitationStatus::Pending;
    }
}
