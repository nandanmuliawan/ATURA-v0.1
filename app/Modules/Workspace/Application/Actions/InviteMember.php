<?php

namespace App\Modules\Workspace\Application\Actions;

use App\Modules\Activity\Application\Actions\RecordAuditLog;
use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Enums\InvitationStatus;
use App\Modules\Workspace\Domain\Enums\WorkspaceRole;
use App\Modules\Workspace\Domain\Models\Workspace;
use App\Modules\Workspace\Domain\Models\WorkspaceInvitation;
use App\Modules\Workspace\Domain\Notifications\WorkspaceInvitationNotification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InviteMember
{
    public function __construct(
        private readonly RecordAuditLog $recordAuditLog,
    ) {}

    /**
     * Undang email baru ke workspace Tim.
     *
     * @throws AuthorizationException Bila workspace bukan Tim.
     * @throws ValidationException Bila email sudah jadi anggota / undangan pending.
     */
    public function execute(User $actor, Workspace $workspace, string $email, string $role, ?string $ipAddress = null): WorkspaceInvitation
    {
        if (! $workspace->isTeam()) {
            throw new AuthorizationException('Undangan hanya tersedia untuk workspace Tim.');
        }

        $invitationRole = WorkspaceRole::tryFrom($role);

        if ($invitationRole === null || ! in_array($invitationRole, WorkspaceRole::assignable(), true)) {
            throw ValidationException::withMessages([
                'role' => __('Role undangan tidak valid.'),
            ]);
        }

        $normalizedEmail = mb_strtolower(trim($email));

        if ($workspace->members()->whereHas('user', fn ($q) => $q->where('email', $normalizedEmail))->exists()) {
            throw ValidationException::withMessages([
                'email' => __('Email tersebut sudah menjadi anggota workspace ini.'),
            ]);
        }

        if ($workspace->invitations()->where('email', $normalizedEmail)->where('status', InvitationStatus::Pending->value)->exists()) {
            throw ValidationException::withMessages([
                'email' => __('Undangan untuk email ini masih menunggu respons.'),
            ]);
        }

        return DB::transaction(function () use ($actor, $workspace, $normalizedEmail, $invitationRole, $ipAddress): WorkspaceInvitation {
            /** @var WorkspaceInvitation $invitation */
            $invitation = $workspace->invitations()->create([
                'email' => $normalizedEmail,
                'role' => $invitationRole->value,
                'token' => Str::random(64),
                'status' => InvitationStatus::Pending->value,
                'invited_by' => $actor->getKey(),
                'sent_at' => now(),
            ]);

            $invitation->notify(new WorkspaceInvitationNotification($invitation));

            $this->recordAuditLog->execute(
                $actor,
                (int) $workspace->getKey(),
                'workspace.invitation_sent',
                WorkspaceInvitation::class,
                (int) $invitation->getKey(),
                ['email' => $normalizedEmail, 'role' => $invitationRole->value],
                $ipAddress,
            );

            return $invitation;
        });
    }
}
