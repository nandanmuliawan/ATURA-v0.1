<?php

namespace App\Modules\Workspace\Presentation\Http\Controllers;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Application\Actions\InviteMember;
use App\Modules\Workspace\Application\Actions\RemoveMember;
use App\Modules\Workspace\Application\Actions\RespondToInvitation;
use App\Modules\Workspace\Application\Actions\UpdateMemberRole;
use App\Modules\Workspace\Application\CurrentWorkspaceManager;
use App\Modules\Workspace\Application\Queries\GetWorkspaceCapabilities;
use App\Modules\Workspace\Domain\Enums\InvitationStatus;
use App\Modules\Workspace\Domain\Models\WorkspaceInvitation;
use App\Modules\Workspace\Domain\Models\WorkspaceMember;
use App\Modules\Workspace\Presentation\Http\Requests\InviteMemberRequest;
use App\Modules\Workspace\Presentation\Http\Requests\UpdateMemberRoleRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class WorkspaceMemberController
{
    use AuthorizesRequests;

    public function index(Request $request, CurrentWorkspaceManager $manager, GetWorkspaceCapabilities $capabilities)
    {
        /** @var User $user */
        $user = $request->user();

        $workspace = $manager->resolve($request, $user);

        if ($workspace === null) {
            return redirect()->route('onboarding.index');
        }

        $this->authorize('view', $workspace);

        $members = $workspace->members()->with('user')->orderBy('id')->get()->map(
            fn (WorkspaceMember $member): array => [
                'id' => $member->getKey(),
                'user_id' => $member->user_id,
                'name' => $member->user->name,
                'email' => $member->user->email,
                'role' => $member->role->value,
                'is_owner' => $member->isOwner(),
            ],
        );

        $invitations = $workspace->invitations()
            ->where('status', InvitationStatus::Pending->value)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (WorkspaceInvitation $invitation): array => [
                'id' => $invitation->getKey(),
                'email' => $invitation->email,
                'role' => $invitation->role->value,
                'sent_at' => optional($invitation->sent_at)->toIso8601String(),
            ]);

        return Inertia::render('Settings/Members', [
            'members' => $members,
            'invitations' => $invitations,
            'capabilities' => $capabilities->execute($user, $workspace),
            'workspaceType' => $workspace->type,
            'currentUserId' => $user->getKey(),
        ]);
    }

    public function invite(InviteMemberRequest $request, CurrentWorkspaceManager $manager, InviteMember $action): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $workspace = $manager->resolve($request, $user);

        if ($workspace === null) {
            abort(404, 'Workspace aktif tidak ditemukan.');
        }

        $this->authorize('manageMembers', $workspace);

        $action->execute($user, $workspace, (string) $request->input('email'), (string) $request->input('role'), $request->ip());

        return back()->with('status', 'invitation-sent');
    }

    public function updateRole(UpdateMemberRoleRequest $request, CurrentWorkspaceManager $manager, UpdateMemberRole $action, int $member): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $workspace = $manager->resolve($request, $user);

        if ($workspace === null) {
            abort(404, 'Workspace aktif tidak ditemukan.');
        }

        /** @var WorkspaceMember|null $workspaceMember */
        $workspaceMember = WorkspaceMember::query()->find($member);

        if ($workspaceMember === null || (int) $workspaceMember->workspace_id !== (int) $workspace->getKey()) {
            abort(404, 'Anggota tidak ditemukan.');
        }

        $this->authorize('updateMember', [$workspace, $workspaceMember]);

        try {
            $action->execute($user, $workspaceMember, (string) $request->input('role'), $request->ip());
        } catch (AuthorizationException $e) {
            return back()->withErrors(['role' => $e->getMessage()]);
        }

        return back()->with('status', 'member-role-updated');
    }

    public function remove(Request $request, CurrentWorkspaceManager $manager, RemoveMember $action, int $member): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $workspace = $manager->resolve($request, $user);

        if ($workspace === null) {
            abort(404, 'Workspace aktif tidak ditemukan.');
        }

        /** @var WorkspaceMember|null $workspaceMember */
        $workspaceMember = WorkspaceMember::query()->find($member);

        if ($workspaceMember === null || (int) $workspaceMember->workspace_id !== (int) $workspace->getKey()) {
            abort(404, 'Anggota tidak ditemukan.');
        }

        $this->authorize('removeMember', [$workspace, $workspaceMember]);

        $action->execute($user, $workspace, $workspaceMember, $request->ip());

        return back()->with('status', 'member-removed');
    }

    /**
     * Halaman detail undangan via tautan email.
     */
    public function showInvitation(Request $request, string $token, RespondToInvitation $respond)
    {
        /** @var WorkspaceInvitation|null $invitation */
        $invitation = WorkspaceInvitation::query()
            ->where('token', $token)
            ->with('workspace', 'inviter')
            ->first();

        if ($invitation === null || ! $invitation->isPending()) {
            return redirect()->route('home')
                ->withErrors(['invitation' => __('Undangan tidak ditemukan atau sudah tidak berlaku.')]);
        }

        /** @var User|null $user */
        $user = $request->user();

        if ($user === null) {
            // Simpan token agar setelah login/register langsung diarahkan kembali.
            $request->session()->put('pending_invitation_token', $token);

            return redirect()->route('login')->with('status', 'invitation-pending-login');
        }

        return Inertia::render('Invitations/Show', [
            'invitation' => [
                'workspace_name' => $invitation->workspace->name,
                'workspace_type' => $invitation->workspace->type,
                'inviter_name' => $invitation->inviter->name,
                'role' => $invitation->role->value,
                'email' => $invitation->email,
                'matches_current_user' => mb_strtolower($invitation->email) === mb_strtolower($user->email),
            ],
            'token' => $token,
        ]);
    }

    public function acceptInvitation(Request $request, string $token, RespondToInvitation $respond): RedirectResponse
    {
        $invitation = $this->findPendingInvitation($token);

        /** @var User $user */
        $user = $request->user();

        try {
            $respond->accept($user, $invitation, $request->ip());
        } catch (AuthorizationException $e) {
            return back()->withErrors(['invitation' => $e->getMessage()]);
        }

        $request->session()->forget('pending_invitation_token');

        return redirect()->route('home')->with('status', 'invitation-accepted');
    }

    public function rejectInvitation(Request $request, string $token, RespondToInvitation $respond): RedirectResponse
    {
        $invitation = $this->findPendingInvitation($token);

        /** @var User $user */
        $user = $request->user();

        try {
            $respond->reject($user, $invitation, $request->ip());
        } catch (AuthorizationException $e) {
            return back()->withErrors(['invitation' => $e->getMessage()]);
        }

        $request->session()->forget('pending_invitation_token');

        return redirect()->route('home')->with('status', 'invitation-rejected');
    }

    public function cancelInvitation(Request $request, CurrentWorkspaceManager $manager, RespondToInvitation $respond, int $invitation): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $workspace = $manager->resolve($request, $user);

        if ($workspace === null) {
            abort(404, 'Workspace aktif tidak ditemukan.');
        }

        $this->authorize('manageMembers', $workspace);

        /** @var WorkspaceInvitation|null $workspaceInvitation */
        $workspaceInvitation = WorkspaceInvitation::query()->find($invitation);

        if ($workspaceInvitation === null || (int) $workspaceInvitation->workspace_id !== (int) $workspace->getKey()) {
            abort(404, 'Undangan tidak ditemukan.');
        }

        $respond->cancel($user, $workspaceInvitation, $request->ip());

        return back()->with('status', 'invitation-cancelled');
    }

    public function resendInvitation(Request $request, CurrentWorkspaceManager $manager, RespondToInvitation $respond, int $invitation): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $workspace = $manager->resolve($request, $user);

        if ($workspace === null) {
            abort(404, 'Workspace aktif tidak ditemukan.');
        }

        $this->authorize('manageMembers', $workspace);

        /** @var WorkspaceInvitation|null $workspaceInvitation */
        $workspaceInvitation = WorkspaceInvitation::query()->find($invitation);

        if ($workspaceInvitation === null || (int) $workspaceInvitation->workspace_id !== (int) $workspace->getKey()) {
            abort(404, 'Undangan tidak ditemukan.');
        }

        $respond->resend($user, $workspaceInvitation, $request->ip());

        return back()->with('status', 'invitation-resent');
    }

    private function findPendingInvitation(string $token): WorkspaceInvitation
    {
        /** @var WorkspaceInvitation|null $invitation */
        $invitation = WorkspaceInvitation::query()->where('token', $token)->first();

        if ($invitation === null) {
            abort(404, 'Undangan tidak ditemukan.');
        }

        return $invitation;
    }
}
