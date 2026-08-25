<?php

namespace App\Modules\Workspace\Domain\Policies;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Enums\WorkspaceRole;
use App\Modules\Workspace\Domain\Models\Workspace;
use App\Modules\Workspace\Domain\Models\WorkspaceMember;

class WorkspacePolicy
{
    public function view(User $user, Workspace $workspace): bool
    {
        return $workspace->membershipOf($user) !== null;
    }

    /**
     * Ubah nama workspace: Owner/Admin.
     */
    public function update(User $user, Workspace $workspace): bool
    {
        return $this->hasRole($user, $workspace, [WorkspaceRole::Owner, WorkspaceRole::Admin]);
    }

    /**
     * Konversi tipe workspace: hanya Owner.
     */
    public function convert(User $user, Workspace $workspace): bool
    {
        return $this->hasRole($user, $workspace, [WorkspaceRole::Owner]);
    }

    /**
     * Kelola anggota & undangan: Owner/Admin.
     */
    public function manageMembers(User $user, Workspace $workspace): bool
    {
        return $this->hasRole($user, $workspace, [WorkspaceRole::Owner, WorkspaceRole::Admin]);
    }

    /**
     * Transfer kepemilikan: hanya Owner.
     */
    public function transferOwnership(User $user, Workspace $workspace): bool
    {
        return $this->hasRole($user, $workspace, [WorkspaceRole::Owner]);
    }

    /**
     * Ubah role anggota: Owner/Admin, dan tidak boleh menargetkan owner.
     */
    public function updateMember(User $user, Workspace $workspace, WorkspaceMember $member): bool
    {
        if (! $this->manageMembers($user, $workspace)) {
            return false;
        }

        return ! $member->isOwner();
    }

    /**
     * Keluarkan anggota: Owner/Admin, tidak boleh menargetkan owner.
     */
    public function removeMember(User $user, Workspace $workspace, WorkspaceMember $member): bool
    {
        return $this->updateMember($user, $workspace, $member);
    }

    /**
     * @param  list<WorkspaceRole>  $roles
     */
    private function hasRole(User $user, Workspace $workspace, array $roles): bool
    {
        $membership = $workspace->membershipOf($user);

        return $membership !== null && in_array($membership->role, $roles, true);
    }
}
