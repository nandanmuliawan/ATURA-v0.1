<?php

namespace App\Modules\Workspace\Application\Actions;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Models\Workspace;
use App\Modules\Workspace\Domain\Models\WorkspaceMember;
use Illuminate\Http\Request;

class SwitchWorkspace
{
    /**
     * Simpan workspace terakhir yang dipilih pengguna pada sesi aktif
     * dan tandai membership-nya.
     */
    public function execute(User $user, Workspace $workspace, Request $request): void
    {
        /** @var WorkspaceMember|null $membership */
        $membership = $workspace->membershipOf($user);

        if ($membership === null) {
            abort(403, 'Anda bukan anggota workspace ini.');
        }

        $membership->forceFill(['last_selected_at' => now()])->save();

        $request->session()->put('current_workspace_id', $workspace->getKey());
    }
}
