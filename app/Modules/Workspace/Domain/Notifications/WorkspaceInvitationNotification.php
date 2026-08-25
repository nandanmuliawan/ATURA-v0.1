<?php

namespace App\Modules\Workspace\Domain\Notifications;

use App\Modules\Workspace\Domain\Models\WorkspaceInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class WorkspaceInvitationNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly WorkspaceInvitation $invitation,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $acceptUrl = URL::temporarySignedRoute(
            'invitations.show',
            now()->addDays(7),
            ['token' => $this->invitation->token],
        );

        return (new MailMessage)
            ->subject("Anda diundang ke workspace {$this->invitation->workspace->name}")
            ->greeting('Halo!')
            ->line("{$this->invitation->inviter->name} mengundang Anda sebagai "
                ."{$this->invitation->role->label()} pada workspace "
                ."\"{$this->invitation->workspace->name}\" di ATURA.")
            ->line('Undangan berlaku selama 7 hari.')
            ->action('Lihat Undangan', $acceptUrl)
            ->line('Jika Anda tidak merasa diundang, abaikan email ini.');
    }
}
