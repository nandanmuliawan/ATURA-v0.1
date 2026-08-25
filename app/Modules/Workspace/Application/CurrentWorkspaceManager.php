<?php

namespace App\Modules\Workspace\Application;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Models\Workspace;
use App\Modules\Workspace\Domain\Models\WorkspaceMember;
use Illuminate\Http\Request;

/**
 * Mengelola workspace aktif pada sesi: resolusi, pemilihan, dan daftar
 * workspace yang boleh diakses pengguna.
 */
class CurrentWorkspaceManager
{
    public const SESSION_KEY = 'current_workspace_id';

    /**
     * Workspace aktif untuk pengguna pada request ini.
     * Urutan resolusi: session -> membership terakhir dipilih -> null.
     */
    public function resolve(Request $request, ?User $user): ?Workspace
    {
        if ($user === null) {
            return null;
        }

        $sessionId = $request->session()->get(self::SESSION_KEY);

        if ($sessionId !== null) {
            $workspace = $this->findAccessible($user, (int) $sessionId);

            if ($workspace !== null) {
                return $workspace;
            }
        }

        /** @var WorkspaceMember|null $latest */
        $latest = WorkspaceMember::query()
            ->where('user_id', $user->getKey())
            ->whereNotNull('last_selected_at')
            ->orderByDesc('last_selected_at')
            ->first();

        if ($latest !== null) {
            $request->session()->put(self::SESSION_KEY, $latest->workspace_id);

            return $latest->workspace;
        }

        /** @var WorkspaceMember|null $fallback */
        $fallback = WorkspaceMember::query()
            ->where('user_id', $user->getKey())
            ->orderBy('id')
            ->first();

        if ($fallback !== null) {
            $request->session()->put(self::SESSION_KEY, $fallback->workspace_id);

            return $fallback->workspace;
        }

        return null;
    }

    /**
     * Semua workspace yang bisa diakses pengguna, terbaru dipilih di atas.
     *
     * @return list<Workspace>
     */
    public function accessibleFor(User $user): array
    {
        return Workspace::query()
            ->whereHas('members', fn ($q) => $q->where('user_id', $user->getKey()))
            ->get()
            ->sortByDesc(fn (Workspace $workspace): ?string => $workspace
                ->membershipOf($user)?->last_selected_at?->toDateTimeString())
            ->values()
            ->all();
    }

    private function findAccessible(User $user, int $workspaceId): ?Workspace
    {
        /** @var Workspace|null $workspace */
        $workspace = Workspace::query()
            ->whereHas('members', fn ($q) => $q->where('user_id', $user->getKey()))
            ->find($workspaceId);

        return $workspace;
    }
}
