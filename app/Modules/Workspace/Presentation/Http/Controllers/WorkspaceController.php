<?php

namespace App\Modules\Workspace\Presentation\Http\Controllers;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Application\Actions\RenameWorkspace;
use App\Modules\Workspace\Application\Actions\SwitchWorkspace;
use App\Modules\Workspace\Application\CurrentWorkspaceManager;
use App\Modules\Workspace\Domain\Models\Workspace;
use App\Modules\Workspace\Presentation\Http\Requests\SwitchWorkspaceRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WorkspaceController
{
    use AuthorizesRequests;

    public function switch(SwitchWorkspaceRequest $request, SwitchWorkspace $action): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        /** @var Workspace|null $workspace */
        $workspace = Workspace::query()->find((int) $request->input('workspace_id'));

        if ($workspace === null) {
            abort(404, 'Workspace tidak ditemukan.');
        }

        $this->authorize('view', $workspace);

        $action->execute($user, $workspace, $request);

        return back();
    }

    public function update(Request $request, CurrentWorkspaceManager $manager, RenameWorkspace $action): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $workspace = $manager->resolve($request, $user);

        if ($workspace === null) {
            abort(404, 'Workspace aktif tidak ditemukan.');
        }

        $this->authorize('update', $workspace);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $action->execute($user, $workspace, $validated['name']);

        return back()->with('status', 'workspace-renamed');
    }
}
