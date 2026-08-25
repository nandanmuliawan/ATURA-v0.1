<?php

namespace App\Modules\Identity\Application\Actions;

use App\Modules\Identity\Domain\Models\User;

class DeactivateAccount
{
    /**
     * Nonaktifkan akun pengguna (soft deactivation, data dipertahankan).
     */
    public function execute(User $user): void
    {
        $user->forceFill(['deactivated_at' => now()])->save();

        $user->authSessions()
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);
    }
}
