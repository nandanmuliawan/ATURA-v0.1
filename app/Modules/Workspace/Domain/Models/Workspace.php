<?php

namespace App\Modules\Workspace\Domain\Models;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Enums\WorkspaceType;
use Database\Factories\WorkspaceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'type', 'owner_id'])]
class Workspace extends Model
{
    /** @use HasFactory<WorkspaceFactory> */
    use HasFactory;

    protected static function newFactory(): WorkspaceFactory
    {
        return WorkspaceFactory::new();
    }

    /** @return BelongsTo<User, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /** @return HasMany<WorkspaceMember, $this> */
    public function members(): HasMany
    {
        return $this->hasMany(WorkspaceMember::class);
    }

    /** @return HasMany<WorkspaceInvitation, $this> */
    public function invitations(): HasMany
    {
        return $this->hasMany(WorkspaceInvitation::class);
    }

    public function isPersonal(): bool
    {
        return $this->type === WorkspaceType::Personal->value;
    }

    public function isTeam(): bool
    {
        return $this->type === WorkspaceType::Team->value;
    }

    /**
     * Ambil membership seorang pengguna pada workspace ini.
     */
    public function membershipOf(User $user): ?WorkspaceMember
    {
        /** @var WorkspaceMember|null $member */
        $member = $this->members()->where('user_id', $user->getKey())->first();

        return $member;
    }
}
