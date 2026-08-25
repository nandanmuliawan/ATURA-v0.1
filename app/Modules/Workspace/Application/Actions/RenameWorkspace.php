<?php

namespace App\Modules\Workspace\Application\Actions;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Models\Workspace;

class RenameWorkspace
{
    public function execute(User $actor, Workspace $workspace, string $name): Workspace
    {
        $workspace->forceFill(['name' => $name])->save();

        return $workspace;
    }
}
