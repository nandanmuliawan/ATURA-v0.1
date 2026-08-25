<?php

namespace App\Modules\Workspace\Application\Actions;

use App\Modules\Activity\Application\Actions\RecordAuditLog;
use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Enums\InvitationStatus;
use App\Modules\Workspace\Domain\Models\WorkspaceInvitation;
use App\Modules\Workspace\Domain\Notifications\WorkspaceInvitationNotification;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class RespondToInvitation
{
    public function __construct(
        private readonly RecordAuditLog $recordAuditLog,
    ) {}

    /**
     * Terima undangan: jadi anggota workspace.
     *
     * @throws AuthorizationException Bila email pengguna tidak cocok atau undangan tidak pending.
     */
    public function accept(User $user, WorkspaceInvitation $invitation, ?string $ipAddress = null): void
    {
        $this->ensureRespondable($user, $invitation);

        DB::transaction(function () use ($user, $invitation, $ipAddress): void {
            $invitation->forceFill([
                'status' => InvitationStatus::Accepted->value,
                'responded_at' => now(),
            ])->save();

            $invitation->workspace->members()->create([
                'user_id' => $user->getKey(),
                'role' => $invitation->role->value,
            ]);

            $this->recordAuditLog->execute(
                $user,
                (int) $invitation->workspace_id,
                'workspace.invitation_accepted',
                WorkspaceInvitation::class,
                (int) $invitation->getKey(),
                ['email' => $invitation->email, 'role' => $invitation->role->value],
                $ipAddress,
            );
        });
    }

    /**
     * Tolak undangan.
     *
     * @throws AuthorizationException Bila email tidak cocok atau undangan tidak pending.
     */
    public function reject(User $user, WorkspaceInvitation $invitation, ?string $ipAddress = null): void
    {
        $this->ensureRespondable($user, $invitation);

        $invitation->forceFill([
            'status' => InvitationStatus::Rejected->value,
            'responded_at' => now(),
        ])->save();

        $this->recordAuditLog->execute(
            $user,
            (int) $invitation->workspace_id,
            'workspace.invitation_rejected',
            WorkspaceInvitation::class,
            (int) $invitation->getKey(),
            ['email' => $invitation->email],
            $ipAddress,
        );
    }

    /**
     * Batalkan undangan (dari dalam workspace).
     */
    public function cancel(User $actor, WorkspaceInvitation $invitation, ?string $ipAddress = null): void
    {
        if (! $invitation->isPending()) {
            throw new AuthorizationException('Undangan ini sudah ditindaklanjuti.');
        }

        $invitation->forceFill([
            'status' => InvitationStatus::Cancelled->value,
            'responded_at' => now(),
        ])->save();

        $this->recordAuditLog->execute(
            $actor,
            (int) $invitation->workspace_id,
            'workspace.invitation_cancelled',
            WorkspaceInvitation::class,
            (int) $invitation->getKey(),
            ['email' => $invitation->email],
            $ipAddress,
        );
    }

    /**
     * Kirim ulang email undangan pending.
     */
    public function resend(User $actor, WorkspaceInvitation $invitation, ?string $ipAddress = null): void
    {
        if (! $invitation->isPending()) {
            throw new AuthorizationException('Hanya undangan pending yang dapat dikirim ulang.');
        }

        $invitation->forceFill(['sent_at' => now()])->save();
        $invitation->notify(new WorkspaceInvitationNotification($invitation));

        $this->recordAuditLog->execute(
            $actor,
            (int) $invitation->workspace_id,
            'workspace.invitation_resent',
            WorkspaceInvitation::class,
            (int) $invitation->getKey(),
            ['email' => $invitation->email],
            $ipAddress,
        );
    }

    private function ensureRespondable(User $user, WorkspaceInvitation $invitation): void
    {
        if (! $invitation->isPending()) {
            throw new AuthorizationException('Undangan ini sudah ditindaklanjuti.');
        }

        if (mb_strtolower($invitation->email) !== mb_strtolower($user->email)) {
            throw new AuthorizationException(
                'Undangan ini ditujukan untuk alamat email lain. Masuk dengan email yang diundang.',
            );
        }
    }
}
