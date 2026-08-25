<?php

namespace App\Modules\Workspace\Presentation\Http\Controllers;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Application\Actions\ConvertWorkspace;
use App\Modules\Workspace\Application\Actions\TransferOwnership;
use App\Modules\Workspace\Application\CurrentWorkspaceManager;
use App\Modules\Workspace\Domain\Models\WorkspaceMember;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WorkspaceSettingsController
{
    use AuthorizesRequests;

    public function index(Request $request, CurrentWorkspaceManager $manager)
    {
        /** @var User $user */
        $user = $request->user();

        $workspace = $manager->resolve($request, $user);

        if ($workspace === null) {
            return redirect()->route('onboarding.index');
        }

        $this->authorize('view', $workspace);

        $members = $workspace->members()->with('user')->get()->map(
            fn (WorkspaceMember $member): array => [
                'id' => $member->getKey(),
                'user_id' => $member->user_id,
                'name' => $member->user->name,
                'email' => $member->user->email,
                'role' => $member->role->value,
                'is_owner' => $member->isOwner(),
                'joined_at' => optional($member->created_at)->toIso8601String(),
            ],
        );

        return inertia('Settings/Workspace', [
            'workspace' => [
                'id' => $workspace->getKey(),
                'name' => $workspace->name,
                'type' => $workspace->type,
                'owner_id' => $workspace->owner_id,
            ],
            'members' => $members,
        ]);
    }

    public function convert(Request $request, CurrentWorkspaceManager $manager, ConvertWorkspace $action): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $workspace = $manager->resolve($request, $user);

        if ($workspace === null) {
            abort(404, 'Workspace aktif tidak ditemukan.');
        }

        $this->authorize('convert', $workspace);

        try {
            $action->execute($user, $workspace, $request->ip());
        } catch (AuthorizationException $e) {
            return back()->withErrors(['convert' => $e->getMessage()]);
        }

        return back()->with('status', 'workspace-converted');
    }

    public function transferOwnership(Request $request, CurrentWorkspaceManager $manager, TransferOwnership $action): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $workspace = $manager->resolve($request, $user);

        if ($workspace === null) {
            abort(404, 'Workspace aktif tidak ditemukan.');
        }

        $this->authorize('transferOwnership', $workspace);

        $validated = $request->validate([
            'member_id' => ['required', 'integer'],
        ]);

        /** @var WorkspaceMember|null $member */
        $member = WorkspaceMember::query()->find($validated['member_id']);

        if ($member === null) {
            return back()->withErrors(['member_id' => __('Anggota tidak ditemukan.')]);
        }

        try {
            $action->execute($user, $workspace, $member, $request->ip());
        } catch (AuthorizationException $e) {
            return back()->withErrors(['member_id' => $e->getMessage()]);
        }

        return back()->with('status', 'ownership-transferred');
    }
}
