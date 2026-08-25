<?php

namespace App\Modules\Workspace\Application\Queries;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Enums\WorkspaceRole;
use App\Modules\Workspace\Domain\Models\Workspace;

/**
 * Menghitung capability pengguna pada sebuah workspace.
 * Nilai ini hanya untuk UI — Policy/Gate tetap menjadi pemeriksaan akhir server.
 */
class GetWorkspaceCapabilities
{
    /**
     * @return array<string, bool>
     */
    public function execute(User $user, Workspace $workspace): array
    {
        if ($workspace->isPersonal()) {
            return [
                'canInviteMembers' => false,
                'canManageMembers' => false,
                'canManageRoles' => false,
                'canCreateProjects' => true,
                'canUpdateProject' => true,
                'canAssignOthers' => false, // Personal: hanya diri sendiri
                'canComment' => true,
                'canMentionMembers' => false,
                'canViewActivity' => true,
                'canViewAuditLog' => false,
            ];
        }

        $membership = $workspace->membershipOf($user);

        if ($membership === null) {
            return array_fill_keys([
                'canInviteMembers', 'canManageMembers', 'canManageRoles', 'canCreateProjects',
                'canUpdateProject', 'canAssignOthers', 'canComment', 'canMentionMembers',
                'canViewActivity', 'canViewAuditLog',
            ], false);
        }

        $role = $membership->role;

        if (in_array($role, [WorkspaceRole::Owner, WorkspaceRole::Admin], true)) {
            return [
                'canInviteMembers' => true,
                'canManageMembers' => true,
                'canManageRoles' => true,
                'canCreateProjects' => true,
                'canUpdateProject' => true,
                'canAssignOthers' => true,
                'canComment' => true,
                'canMentionMembers' => true,
                'canViewActivity' => true,
                'canViewAuditLog' => true,
            ];
        }

        if ($role === WorkspaceRole::Member) {
            return [
                'canInviteMembers' => false,
                'canManageMembers' => false,
                'canManageRoles' => false,
                'canCreateProjects' => true,
                'canUpdateProject' => true,
                'canAssignOthers' => true,
                'canComment' => true,
                'canMentionMembers' => true,
                'canViewActivity' => true,
                'canViewAuditLog' => false,
            ];
        }

        // Viewer: hanya baca.
        return [
            'canInviteMembers' => false,
            'canManageMembers' => false,
            'canManageRoles' => false,
            'canCreateProjects' => false,
            'canUpdateProject' => false,
            'canAssignOthers' => false,
            'canComment' => false,
            'canMentionMembers' => false,
            'canViewActivity' => true,
            'canViewAuditLog' => false,
        ];
    }
}
