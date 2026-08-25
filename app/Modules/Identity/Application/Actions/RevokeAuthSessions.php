<?php

namespace App\Modules\Identity\Application\Actions;

use App\Modules\Identity\Domain\Models\AuthSession;
use App\Modules\Identity\Domain\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Collection;

class RevokeAuthSessions
{
    /**
     * Cabut satu sesi spesifik milik pengguna.
     *
     * @throws AuthorizationException Bila sesi bukan milik pengguna.
     */
    public function executeOne(User $user, int $authSessionId): void
    {
        /** @var AuthSession|null $session */
        $session = AuthSession::query()->find($authSessionId);

        if ($session === null || (int) $session->user_id !== (int) $user->getKey()) {
            throw new AuthorizationException('Sesi tidak ditemukan.');
        }

        $this->revoke([$session]);
    }

    /**
     * Cabut semua sesi lain selain sesi saat ini.
     *
     * @return int Jumlah sesi yang dicabut.
     */
    public function executeOthers(User $user, string $currentSecret): int
    {
        /** @var Collection<int, AuthSession> $sessions */
        $sessions = $user->authSessions()
            ->whereNull('revoked_at')
            ->get();

        $revocable = $sessions
            ->filter(fn (AuthSession $session): bool => ! $session->matchesSecret($currentSecret))
            ->values();

        $this->revoke($revocable->all());

        return $revocable->count();
    }

    /**
     * @param  list<AuthSession>  $sessions
     */
    private function revoke(array $sessions): void
    {
        foreach ($sessions as $session) {
            $session->forceFill(['revoked_at' => now()])->save();
        }
    }
}
